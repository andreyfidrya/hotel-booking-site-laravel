<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use App\Models\House;
use App\Models\User;
use App\Services\BookingPriceCalculator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Booking\Save as SaveRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        // dd($request->all());
        
        $houses = House::all();
        
        $statuses = [
        'неоплаченный',
        'оплачен',
        'отменен',
        ];

        $query = Booking::with('house');
        
        if ($request->filled('booking_house')) {
            $query->where('house_id', $request->booking_house);
        }

        if ($request->filled('booking_status')) {
            $query->where('status', $request->booking_status);
        }

        if ($request->filled('booking_status')) {
            $query->where('status', $request->booking_status);
        }
        
        if ($request->filled('arrival_date') && $request->filled('departure_date')) {

            $arrivalDate = Carbon::createFromFormat('m/d/Y', $request->arrival_date)->format('Y-m-d');

            $departureDate = Carbon::createFromFormat('m/d/Y', $request->departure_date)->format('Y-m-d');

            $query->where('arrival_date', '<', $departureDate)
                ->where('departure_date', '>', $arrivalDate);

        }

        $bookings = $query->latest()->paginate(10);
        
        return view('admin.bookings.index', compact('bookings', 'houses', 'statuses'));
    }

    public function create(?House $house = null)
    {
        $houses = House::all();

        $bookedDates = [];
        
        if($house)
        {
            $bookings = Booking::where('house_id', $house->id)
            ->where('departure_date', '>=', today())
            ->where('status', '!=', 'отменен')
            ->get(['arrival_date', 'departure_date']);            

            foreach ($bookings as $booking) {
                $date = Carbon::parse($booking->arrival_date);
                $departure = Carbon::parse($booking->departure_date);

                while ($date->lt($departure)) {
                    $bookedDates[] = $date->format('Y-m-d');

                    $date->addDay();
                }
            }
        }
        
        return view('admin.bookings.create', [
            'houses' => $houses,
            'selectedHouse' => $house,
            'bookedDates' => $bookedDates,
        ]);
    }

    public function calculatePrice(Request $request,BookingPriceCalculator $calculator)
    {
        try {
        $house = House::with('housetype')->findOrFail($request->house_id);

        $result = $calculator->calculate(
            $house,
            $request->arrival_date,
            $request->departure_date,
            $request->adults,
            $request->children,
            $request->boolean('pets')
        );

        return response()->json($result);

        } catch (\InvalidArgumentException $e) {

        return response()->json([
            'error' => $e->getMessage()
        ], 422);

        }
    }

    public function store(
        SaveRequest $request,
        BookingPriceCalculator $calculator
    )
    {
        $validated = $request->validated();        

        $house = House::with('housetype')->findOrFail($validated['house_id']);
        
        $result = $calculator->calculate(
            $house,
            $validated['arrival_date'],
            $validated['departure_date'],
            $validated['adults'],
            $validated['children'],
            $request->boolean('pets')
        );
        
        $exists = Booking::where('house_id', $validated['house_id'])
        ->where('arrival_date', '<', $validated['departure_date'])
        ->where('departure_date', '>', $validated['arrival_date'])
        ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'wrong_date' => 'Цей будинок вже заброньован на ці дати.'
                ])
                ->withInput();
        }

        $user_email = $validated['email'];         

        $user = User::where('email', $user_email)->first();        

        if ($user) {
            $userId = $user->id;
        }else{
            $userId = null;
        }

        $booking = Booking::create([
            'house_id' => $validated['house_id'],
            'user_id' => $userId,
            'arrival_date' => $validated['arrival_date'],
            'departure_date' => $validated['departure_date'],
            'adults' => $validated['adults'],
            'children' => $validated['children'],
            'pets' => $request->boolean('pets'),

            'coupon_id' => null,

            'amount' => $result['total_price'],

            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],

            'status' => 'неоплаченный',
        ]);

        return redirect()->route('admin.bookings.index');
    }

    public function show($id)
    {
        $booking = Booking::findOrFail($id);         

        return view('admin.bookings.show', compact('booking'));
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id); 
        
        $statuses = [ 'неоплаченный', 'оплачен'];

        return view('admin.bookings.edit', compact('booking', 'statuses'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->only(['full_name','phone', 'email', 'status']);

        $booking->update($data);

        return redirect()
        ->route('admin.bookings.index')
        ->with('success', 'Бронирование успешно обновлено');
    }

    public function updateStatus($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->status = 'отменен';
        $booking->save();

        return redirect()->route('admin.bookings.index'); 
    }

    public function destroy(string $id)
    {
        //
    }

    public function search(Request $request){

        $houses = House::all();    

        $search = $request->input('search');

        $bookings = Booking::query()
            ->where('full_name', 'LIKE', "%{$search}%")
            ->orWhere('phone', 'LIKE', "%{$search}%")
            ->orWhere('email', 'LIKE', "%{$search}%")
            ->get();        
        
        return view('admin.bookings.search', compact('bookings', 'houses'));        
    }

    public function autocomplete(Request $request)
    {
        $data = Sample::select("title as value", "id")
                    ->where('title', 'LIKE', '%'. $request->get('search'). '%')
                    ->get();
        return response()->json($data);
    }
}
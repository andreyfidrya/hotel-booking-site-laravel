<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class SearchController extends Controller
{
    public function autocomplete(Request $request)
    {
        $search = $request->get('search');
        
        $data = Booking::select("full_name as value", "id")
                    ->where('full_name', 'LIKE', '%'. $request->get('search'). '%')
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->get();
                    
        return response()->json($data);
    }

    public function saunaBookings(Request $request)
    {
        $search = $request->get('search');

        if (mb_strlen(trim($search)) < 2) {
            return response()->json([]);
        }

        $bookings = Booking::with('house:id,name')
            ->where('status', 'оплачен')
            ->whereDate('departure_date', '>=', today())
            ->where(function ($query) use ($search) {
                $query->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->latest()
            ->limit(10)
            ->get();

        $data = $bookings->map(function ($booking) {
            return [
                'id' => $booking->id,
                'label' => $booking->full_name
                    . ' — ' . $booking->house->name
                    . ' — ' . $booking->arrival_date->format('d.m.Y')
                    . ' – ' . $booking->departure_date->format('d.m.Y'),
                'value' => $booking->full_name,
                'arrival_date' => $booking->arrival_date,
                'departure_date' => $booking->departure_date,
            ];
        });

        return response()->json($data);
    }
}

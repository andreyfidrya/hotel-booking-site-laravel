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
}

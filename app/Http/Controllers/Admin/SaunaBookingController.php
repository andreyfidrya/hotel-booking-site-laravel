<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Saunabooking\Save as SaveRequest;
use Illuminate\Http\Request;

class SaunaBookingController extends Controller
{
    public function index()
    {
        return view('admin.sauna-bookings.index');
    }

    public function create()
    {
        return view('admin.sauna-bookings.create');
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}

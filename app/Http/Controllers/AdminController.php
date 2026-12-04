<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController
{
    public function index()
    {
        $bookings = Booking::with(['user', 'room'])->latest()->paginate(10);

        return view('admin.index', compact('bookings'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate(['status' => ['required', Rule::in(Booking::STATUSES)]]);
        $booking->status = $data['status'];
        $booking->save();

        return back()->with('success', 'Статус заявки обновлён.');
    }
}

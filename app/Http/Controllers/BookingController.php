<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with('room')->latest()->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('bookings.create', ['rooms' => Room::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:now'],
            'payment_method' => ['required', Rule::in(Booking::PAYMENTS)],
        ]);

        $request->user()->bookings()->create($data);

        return redirect()->route('bookings.index')->with('success', 'Заявка отправлена администратору.');
    }

    public function review(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id && $booking->status === Booking::COMPLETED, 403);

        $data = $request->validate(['review' => ['required', 'string', 'max:2000']]);
        $booking->review = $data['review'];
        $booking->save();

        return back()->with('success', 'Отзыв сохранён.');
    }
}

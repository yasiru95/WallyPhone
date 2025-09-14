<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Http\Requests\StoreBookingRequest;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::with('room')->latest('start_at')->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rooms = Room::orderBy('name')->get();
        return view('bookings.create', compact('rooms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $request)
    {
        $data = $request->validated();

        // Application-level overlap check (in addition to DB triggers)
        $overlapExists = Booking::where('room_id', $data['room_id'])
            ->where(function($q) use ($data) {
                $q->where('start_at', '<', $data['end_at'])
                  ->where('end_at', '>', $data['start_at']);
            })
            ->exists();

        if ($overlapExists) {
            return back()->withErrors(['start_at' => 'This booking overlaps with an existing booking.'])->withInput();
        }

        Booking::create($data);
        return redirect()->route('bookings.index')->with('status', 'Booking created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('status', 'Booking deleted');
    }
}

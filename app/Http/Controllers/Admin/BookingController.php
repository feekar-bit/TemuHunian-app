<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingSurvey;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = BookingSurvey::with(['housingProject', 'houseType'])
            ->latest()
            ->paginate(10);

        return view('admin.booking.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = BookingSurvey::with(['housingProject', 'houseType'])
            ->findOrFail($id);

        return view('admin.booking.show', compact('booking'));
    }

    public function updateStatus($id, $status)
    {
        $booking = BookingSurvey::findOrFail($id);
        $booking->status = $status;
        $booking->save();

        return back()->with('success', 'Status berhasil diupdate');
    }
}
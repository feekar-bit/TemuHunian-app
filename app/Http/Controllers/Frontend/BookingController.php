<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BookingSurvey;
use App\Models\HouseType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create($houseTypeId)
    {
        $houseType = HouseType::with('housing')->findOrFail($houseTypeId);

        return view('frontend.booking.create', compact('houseType'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'visitor_name' => 'required|min:3',
            'visitor_phone' => 'required|regex:/^08[0-9]{8,13}$/',
            'schedule_date' => 'required|date|after_or_equal:today',
            'schedule_time' => 'required'
        ]);

        $bookingCode = 'TH-' . strtoupper(Str::random(6));

        BookingSurvey::create([
            'booking_code' => $bookingCode,
            'housing_project_id' => $request->housing_project_id,
            'house_type_id' => $request->house_type_id,
            'visitor_name' => $request->visitor_name,
            'visitor_phone' => $request->visitor_phone,
            'visitor_email' => $request->visitor_email,
            'schedule_date' => $request->schedule_date,
            'schedule_time' => $request->schedule_time,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        return redirect()->route('booking.success', $bookingCode);
    }

    public function success($code)
    {
        $booking = BookingSurvey::where('booking_code', $code)->firstOrFail();
        return view('frontend.booking.success', compact('booking'));
    }

    public function checkForm()
    {
        return view('frontend.booking.check');
    }

    public function check(Request $request)
    {
        $request->validate([
            'booking_code' => 'required'
        ]);

        $booking = BookingSurvey::where('booking_code', $request->booking_code)->first();

        if (!$booking) {
            return back()->with('error', 'Kode booking tidak ditemukan');
        }

        return view('frontend.booking.result', compact('booking'));
    }
}
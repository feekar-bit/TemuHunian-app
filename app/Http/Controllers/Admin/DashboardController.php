<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HousingProject;
use App\Models\HouseType;
use App\Models\BookingSurvey;

class DashboardController extends Controller
{
    public function index()
    {
        $totalHousing = HousingProject::count();
        $totalHouseTypes = HouseType::count();
        $totalBooking = BookingSurvey::count();
        $pendingBooking = BookingSurvey::where('status','pending')->count();

        return view('admin.dashboard',compact(
            'totalHousing',
            'totalHouseTypes',
            'totalBooking',
            'pendingBooking'
        ));
    }
}           

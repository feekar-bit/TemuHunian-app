<?php

use Illuminate\Support\Facades\Route;
use App\Models\HousingProject;
use App\Models\HouseType;
use App\Models\BookingSchedule;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HousingController;
use App\Http\Controllers\Admin\HouseTypeController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Models\Project;

/*
|--------------------------------------------------------------------------
| FRONTEND
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $projects = HousingProject::latest()->get();
    return view('frontend.home', compact('projects'));
});

Route::get('/perumahan', function () {
    $projects = HousingProject::latest()->paginate(9);
    return view('frontend.perumahan.index', compact('projects'));
})->name('perumahan.index');

Route::get('/perumahan/{id}', function ($id) {
    $project = HousingProject::with('houseTypes')->findOrFail($id);
    return view('frontend.perumahan.show', compact('project'));
})->name('perumahan.show');

Route::get('/contact', function () {
    return view('frontend.contact.contact');
})->name('contact');

Route::post('/contact/send', function (Request $request) {
    return back()->with('success', 'Pesan berhasil dikirim.');
})->name('contact.send');


/*
|--------------------------------------------------------------------------
| BOOKING (CLOSURE)
|--------------------------------------------------------------------------
*/

// Route::get('/booking/{type}', function (HouseType $type) {
//     return view('frontend.booking.create', compact('type'));
// })->name('booking.create.closure');

// Route::post('/booking', function (Request $request) {

//     $request->validate([
//         'house_type_id' => 'required',
//         'visitor_name' => 'required',
//         'visitor_phone' => 'required',
//         'schedule_date' => 'required|date',
//         'schedule_time' => 'required'
//     ]);

//     $booking = BookingSchedule::create([
//         'booking_code' => 'BK-' . strtoupper(Str::random(6)),
//         'housing_project_id' => $request->housing_project_id,
//         'house_type_id' => $request->house_type_id,
//         'visitor_name' => $request->visitor_name,
//         'visitor_phone' => $request->visitor_phone,
//         'visitor_email' => $request->visitor_email,
//         'schedule_date' => $request->schedule_date,
//         'schedule_time' => $request->schedule_time,
//         'notes' => $request->notes,
//         'status' => 'pending'
//     ]);

//     return redirect()->route('booking.success', $booking->booking_code);
// })->name('booking.store.closure');

// Route::get('/booking-success/{code}', function ($code) {
//     $booking = BookingSchedule::where('booking_code', $code)->firstOrFail();
//     return view('frontend.booking.success', compact('booking'));
// })->name('booking.success.closure');


/*
|--------------------------------------------------------------------------
| BOOKING (CONTROLLER)
|--------------------------------------------------------------------------
*/

Route::get('/booking/{houseTypeId}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking-success/{code}', [BookingController::class, 'success'])->name('booking.success');

Route::get('/check-booking', [BookingController::class, 'checkForm'])->name('booking.check.form');
Route::post('/check-booking', [BookingController::class, 'check'])->name('booking.check');


/*
|--------------------------------------------------------------------------
| AUTH ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login',[AuthController::class,'loginForm']);
Route::post('/admin/login',[AuthController::class,'login']);
Route::get('/admin/logout',[AuthController::class,'logout']);


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['admin'])->prefix('admin')->group(function(){

    // Dashboard
    Route::get('/dashboard',[DashboardController::class,'index']);

    // Housing
    Route::get('/housing',[HousingController::class,'index']);
    Route::get('/housing/create',[HousingController::class,'create']);
    Route::post('/housing/store',[HousingController::class,'store']);
    Route::get('/housing/edit/{id}',[HousingController::class,'edit']);
    Route::post('/housing/update/{id}',[HousingController::class,'update']);
    Route::get('/housing/delete/{id}',[HousingController::class,'destroy']);

    // House Types (FIXED)
    Route::get('/house-types',[HouseTypeController::class,'index']);
    Route::get('/house-types/create',[HouseTypeController::class,'create']);
    Route::post('/house-types/store',[HouseTypeController::class,'store']);
    Route::get('/house-types/edit/{id}',[HouseTypeController::class,'edit']);
    Route::post('/house-types/update/{id}',[HouseTypeController::class,'update']);
    Route::get('/house-types/delete/{id}',[HouseTypeController::class,'destroy']);

    // FRONTEND
    // Route::get('/booking/{id}', [BookingController::class, 'create']);
    // Route::post('/booking/store', [BookingController::class, 'store']);
    // Route::get('/booking/{houseTypeId}', [BookingController::class, 'create'])
    // ->name('booking.create');

});

Route::middleware(['admin'])->prefix('admin')->group(function(){

    Route::get('/booking', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
    Route::get('/booking/{id}', [AdminBookingController::class, 'show'])->name('admin.bookings.show');

    Route::get('/booking/{id}/status/{status}', [AdminBookingController::class, 'updateStatus']);
});
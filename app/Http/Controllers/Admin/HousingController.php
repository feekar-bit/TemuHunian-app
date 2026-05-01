<?php

namespace App\Http\Controllers\Admin;

use App\Models\HousingProject;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HousingController extends Controller
{
    public function index()
    {
        $housings = HousingProject::latest()->get();
        return view('admin.housing.index', compact('housings'));
    }

    public function create()
    {
        return view('admin.housing.create');
    }

    public function store(Request $request)
    {
        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('housing', 'public');
        }

        $request->validate([
            'price_start' => 'required|numeric',
            'price_end' => 'required|numeric',
        ]);

        HousingProject::create([
            'name' => $request->name,
            'address' => $request->address,
            'district' => $request->district,
            'city' => $request->city,
            'province' => $request->province,
            'description' => $request->description,
            'price_start' => $request->price_start,
            'price_end' => $request->price_end,
            'developer' => $request->developer,
            'status' => $request->status,
            'image' => $image,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect('/admin/housing');
    }

    public function edit($id)
    {
        $housing = HousingProject::findOrFail($id);
        return view('admin.housing.edit', compact('housing'));
    }

    public function update(Request $request, $id)
    {
        $housing = HousingProject::findOrFail($id);

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('housing', 'public');
            $housing->image = $image;
        }

        $housing->update([
            'name' => $request->name,
            'address' => $request->address,
            'district' => $request->district,
            'city' => $request->city,
            'province' => $request->province,
            'description' => $request->description,
            'price_start' => $request->price_start,
            'price_end' => $request->price_end,
            'developer' => $request->developer,
            'status' => $request->status,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect('/admin/housing');
    }

    public function destroy($id)
    {
        HousingProject::destroy($id);
        return back();
    }
}


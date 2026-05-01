<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HouseType;
use App\Models\HousingProject;
use Illuminate\Http\Request;

class HouseTypeController extends Controller
{
    public function index()
    {
        $types = HouseType::with('housing')->latest()->get();
        return view('admin.house_types.index', compact('types'));
    }

    public function create()
    {
        $housings = HousingProject::all();
        return view('admin.house_types.create', compact('housings'));
    }

    public function store(Request $request)
    {
        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('house_types', 'public');
        }

        HouseType::create([
            'housing_project_id' => $request->housing_project_id,
            'name' => $request->name,
            'price' => $request->price,
            'bedroom' => $request->bedroom,
            'bathroom' => $request->bathroom,
            'building_area' => $request->building_area,
            'land_area' => $request->land_area,
            'description' => $request->description,
            'image' => $image,
        ]);

        return redirect('/admin/house-types');
    }

    public function edit($id)
    {
        $type = HouseType::findOrFail($id);
        $housings = HousingProject::all();

        return view('admin.house_types.edit', compact('type', 'housings'));
    }

    public function update(Request $request, $id)
    {
        $type = HouseType::findOrFail($id);

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('house_types', 'public');
            $type->image = $image;
        }

        $type->update([
            'housing_project_id' => $request->housing_project_id,
            'name' => $request->name,
            'price' => $request->price,
            'bedroom' => $request->bedroom,
            'bathroom' => $request->bathroom,
            'building_area' => $request->building_area,
            'land_area' => $request->land_area,
            'description' => $request->description,
        ]);

        return redirect('/admin/house-types');
    }

    public function destroy($id)
    {
        HouseType::destroy($id);
        return back();
    }
}

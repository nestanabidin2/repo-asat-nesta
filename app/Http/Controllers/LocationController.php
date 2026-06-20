<?php

namespace App\Http\Controllers;

use App\Models\locations;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('locations.index',
        ['title' => 'Locations',
        'datas' => locations::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('locations.create',
        ['title' => 'Location']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
        'location_name' => 'required',
        'max_motorcycle' => 'required',
        'max_car' => 'required',
        'max_other' => 'required',
       ]);

       $data = $request->only([
        'location_name','max_motorcycle','max_car','max_other'
       ]);
       locations::create($data);
       return redirect()->route('locations.index')->with('success','location created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('locations.show', [
            'title' => 'Location',
            'data' => locations::findOrFail($id)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

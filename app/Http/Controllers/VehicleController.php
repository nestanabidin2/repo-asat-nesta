<?php

namespace App\Http\Controllers;
use App\Models\vehicle_types;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          return view('vehicle.index',
        ['title' => 'Vehicle',
        'datas' => vehicle_types::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('vehicle.create',
        ['title' => 'Vehicle']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data = $request->only([
         'jenis','perjam_pertama','perjam_berikutnya','max_perhari'
       ]);
       vehicle_types::create($data);
       return redirect()->route('vehicle.index')->with('success','vehicle created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         return view('vehicle.show', [
            'title' => 'Vehicle',
            'data' => vehicle_types::findOrFail($id)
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

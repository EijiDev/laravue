<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Residents;

class ResidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Residents::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Residents::create($request->only([
            'last_name',
            'first_name',
            'middle_name',
            'suffix', 
            'date_of_birth',
            'age',
            'gender',
        ]));

        return response()->json(['message' => 'Successfully Created']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Residents::findOrFail($id);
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
        $resident = Residents::findOrFail($id);

        $resident->update($request->only([
            'last_name',
            'first_name',
            'middle_name',
            'suffix',
            'date_of_birth',
            'age',
            'gender',
        ]));

        return response()->json(['message' => 'Successfully Updated']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $resident = Residents::findOrFail($id);
        $resident->delete();

        return response()->json(['message' => 'Successfully Deleted']);
    }
}

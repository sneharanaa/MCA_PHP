<?php

namespace App\Http\Controllers;

use App\Models\equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipment = equipment::all();
        return view('index' , compact('equipment'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'eqname' => 'required',
            'eqtype' => 'required',
            'availableunits' => 'required',
            'condition' => 'required'
        ]);

        equipment::create($request->all());
        return redirect('index')->with('success' , "euipment inserted");
    }

    /**
     * Display the specified resource.
     */
    public function show(equipment $equipment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $equipment = equipment::findOrFail($id);
        return view('edit' , compact('equipment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $equipment = equipment::findOrFail($id);
    
        // equipment::create([
        //     'eqname' => 'required',
        //     'eqtype' => 'required',
        //     'availableunits' => 'required',
        //     'condition' => 'required'
        // ]);

        // $equipment->eqname = $request->eqname;
        // $equipment->eqtype = $request->required;
        // $equipment->availableunits = $request->required;
        // $equipment->condition = $request->required;

        $equipment->update($request->all());

        // $equipment->save();
        return redirect('/index')->with('success' , 'Equipment updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $equipment = equipment::findOrFail($id);
        $equipment->delete();
        return redirect('index')->with('success' , 'data deleted');
    }
}

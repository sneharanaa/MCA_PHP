<?php

namespace App\Http\Controllers;

use App\Models\booking;
use App\Models\equipment;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $booking = booking::all();
        return view('booking' , compact('booking'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $equipment = equipment::all();
        // return view('booking', compact('equipment'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $equipment = equipment::where(
            'eqname' , $request->eqname
        )->first();

        booking::create($request->all());
        // $equipment->availableunits -= $request->noofunits;
        // $equipment->save();
        return redirect('/booking')->with('success' , 'Booking added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $booking = booking::findOrFail($id);
        $equipment = equipment::all();
        return view('editbook' , compact('booking' , 'equipment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $booking = booking::findOrFail($id);
        $booking->update($request->all());
        return redirect('/booking')->with('success' , 'booking updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $booking = booking::findOrFail($id);
        $booking->delete();
        return redirect('/booking')->with('success' , 'booking deleted');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\emischedule;
use App\Models\loan;
use Illuminate\Http\Request;

class EmischeduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $loan = loan::find($id);
       //monthly emi
        $amount = $loan->loanamt;
        $rate = $loan->interestrate / (12 * 100);
        $n = $loan->tenure;
        //emi calculation
        if($rate == 0 ){
            $emi = $amount / $n;
        }else{
            $emi = ($amount * $rate * pow(1 + $rate , $n)) / (pow(1 + $rate , $n) - 1);
        }
        $balance = $amount;
        for($i=1;$i<=$n;$i++){
            $interest = $balance * $rate;
            $principal = $emi - $interest;
            $balance = $balance - $interest;

            emischedule::create([
                'loanid' => $loan->id,
                'month' => $i,
                'interest_component' => $interest,
                'principal_component' => $principal,
                'remaining_principal' => max(0 , $balance),
            ]);
        }
        $schedule = emischedule::where('loan_id' , $loan->id)->get();
        return view('emischedule', compact('schedule'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(emischedule $emischedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(emischedule $emischedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, emischedule $emischedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(emischedule $emischedule)
    {
        //
    }
}

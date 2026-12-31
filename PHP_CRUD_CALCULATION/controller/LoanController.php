<?php

namespace App\Http\Controllers;

use App\Models\loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $loan = loan::all();
        return view('index' , compact('loan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("loan");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //monthly emi
        $amount = $request->loanamt;
        $rate = $request->interestrate / (12 * 100);
        $n = $request->tenure;
        //processing fees
        $fee = $amount * ($request->processingfee / 100);
        //emi calculation
        if($rate == 0 ){
            $emi = $amount / $n;
        }else{
            $emi = ($amount * $rate * pow(1 + $rate , $n)) / (pow(1 + $rate , $n) - 1);
        }

        $loan = loan::create([
        'cname' => $request->cname ,
        'loanamt' => $amount,
        'interestrate' => $request->interestrate,
        'tenure' => $n,
        'processingfee' => $fee,
        'loanstartdate' => $request->loanstartdate,
        ]);

        //pella only simple karje aa 2 line pachi calculation valu
        // loan::create([$request->all()]);
        //return redirect("/index")->with('success' , "loan added");
        return redirect("/emis".$loan->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(loan $loan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(loan $loan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, loan $loan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(loan $loan)
    {
        //
    }
}

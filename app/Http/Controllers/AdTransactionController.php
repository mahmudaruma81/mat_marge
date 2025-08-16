<?php

namespace App\Http\Controllers;

use App\Models\AdTransaction;
use Illuminate\Http\Request;

class AdTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('ad_transactions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ad_id' => 'required|exists:ads,id',
            'type' => 'required|in:credit,debit',
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
        ]);

        $adTransaction = AdTransaction::create($validated);

        return response()->json(['message' => 'Transaction created', 'data' => $adTransaction], 201);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdTransaction $adTransaction)
    {
        $adTransaction->delete();

        flash(translate('Data has been deleted successfully'))->success();
        return redirect()->route('ad-recharge-transaction.index');
    }
}

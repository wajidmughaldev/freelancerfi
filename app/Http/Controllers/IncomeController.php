<?php

namespace App\Http\Controllers;

use App\Models\Incomes;
use Illuminate\Http\Request;

class IncomeController extends Controller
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
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
        $income_data = $request->validate([
            'income_amount' => 'required|numeric|min:1',
            'income_title' => 'required|string|max:255',
            'income_date' => 'required|date',
            'income_source' => 'required|string|max:255',
            'income_notes' => 'nullable|string|max:500',
        ]);
        
        $income_data['user_id'] = auth()->id();
       $income = Incomes::create($income_data);
        if ($income) {
            return redirect()->route('new-income.index')
                ->with('success', 'Income logged successfully.');
        }

        return redirect()->route('new-income.index')
            ->with('error', 'An error occurred while logging income. Please try again.');

}


    /**
     * Display the specified resource.
     */
    public function show(Incomes $incomes)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Incomes $incomes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Incomes $incomes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Incomes $incomes)
    {
        //
    }
}

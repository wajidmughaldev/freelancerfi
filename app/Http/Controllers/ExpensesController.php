<?php

namespace App\Http\Controllers;

use App\Models\expenses;
use Illuminate\Http\Request;

class ExpensesController extends Controller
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
        //
        $expense_data = $request->validate([
            'expense_title' => 'required|string|max:255',
            'expense_amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'expense_category' => 'required|string|max:255',
            'expense_notes' => 'nullable|string|max:500',
        ]);
        $expense_data['user_id'] = auth()->id();
        if(Expenses::create($expense_data)){
            return redirect()->route('log-expenses.index')
            ->with('success', 'Expense logged successfully.');
        }
        return redirect()->route('log-expenses.index')
            ->with('error', 'An error occurred while logging expense. Please try again.');

    }

    /**
     * Display the specified resource.
     */
    public function show(expenses $expenses)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(expenses $expenses)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, expenses $expenses)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(expenses $expenses)
    {
        //
    }
}

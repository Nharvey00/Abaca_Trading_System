<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Employee;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('employee')->get();
        return view('expense.index', compact('expenses'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('expense.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id'  => 'required|exists:employees,employee_id',
            'expense_type' => 'required|in:Transport,Processing,Labor,Other',
            'amount'       => 'required|numeric|min:0',
            'date'         => 'required|date',
            'notes'        => 'nullable|string',
        ]);

        Expense::create($request->all());
        return redirect()->route('expense.index')
                         ->with('success', 'Expense recorded successfully.');
    }

    public function edit(Expense $expense)
    {
        $employees = Employee::all();
        return view('expense.edit', compact('expense', 'employees'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'employee_id'  => 'required|exists:employees,employee_id',
            'expense_type' => 'required|in:Transport,Processing,Labor,Other',
            'amount'       => 'required|numeric|min:0',
            'date'         => 'required|date',
            'notes'        => 'nullable|string',
        ]);

        $expense->update($request->all());
        return redirect()->route('expense.index')
                         ->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expense.index')
                         ->with('success', 'Expense deleted successfully.');
    }
}
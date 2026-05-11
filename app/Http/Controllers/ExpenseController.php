<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{

    public function index()
    {
        $expenses = Expense::where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalExpenses = $expenses->sum('amount');

        $totalIncome = 0;

        // Transform expenses to match frontend transactions
        $transactions = $expenses->map(function ($expense) {

            return (object) [

                'title' => $expense->name,
                'type' => 'expense',
                'amount' => $expense->amount,
                'created_at' => $expense->created_at,

            ];
        });

        return view('expenses', [
            'expenses' => $expenses,
            'transactions' => $transactions,
            'totalExpenses' => $totalExpenses,
            'totalIncome' => $totalIncome,
        ]);
    }

    public function create()
    {
        return view('expenses');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        Expense::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'amount' => $request->amount,
            'category' => $request->category,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense created successfully.');
    }


    public function show(Expense $expense)
    {
        // Security check
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        // Security check
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        $expense->update([
            'name' => $request->name,
            'amount' => $request->amount,
            'category' => $request->category,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense updated successfully.');
    }


    public function destroy(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }
}
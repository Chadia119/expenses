<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{

    public function index()
    {
        $incomes = Income::where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalIncome = $incomes->sum('amount');

        return view('income', [
            'incomes' => $incomes,
            'totalIncome' => $totalIncome,
        ]);
    }


    public function create()
    {
        return view('income');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'source' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        Income::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'amount' => $request->amount,
            'source' => $request->source,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('incomes.index')
            ->with('success', 'Income created successfully.');
    }

    public function show(Income $income)
    {
        // Security check
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }

        return view('income', compact('income'));
    }

    public function edit(Income $income)
    {
        // Security check
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }

        return view('incomes', compact('income'));
    }

    public function update(Request $request, Income $income)
    {
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'source' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        $income->update([
            'name' => $request->name,
            'amount' => $request->amount,
            'source' => $request->source,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('incomes')
            ->with('success', 'Income updated successfully.');
    }

    public function destroy(Income $income)
    {
        // Security check
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }

        $income->delete();

        return redirect()
            ->route('income')
            ->with('success', 'Income deleted successfully.');
    }
}
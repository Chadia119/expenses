<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;

use App\Models\Expense;
use App\Models\Income;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/register', [UserController::class, 'register'])
    ->name('register');

Route::post('/register', [UserController::class, 'store'])
    ->name('register.store');

Route::get('/login', [UserController::class, 'login'])
    ->name('login');

Route::post('/login', [UserController::class, 'authenticate'])
    ->name('login.authenticate');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    // Expenses
    $expenses = Expense::where('user_id', Auth::id())
        ->latest()
        ->get();

    // Incomes
    $incomes = Income::where('user_id', Auth::id())
        ->latest()
        ->get();

    // Totals
    $totalExpenses = $expenses->sum('amount');
    $totalIncome = $incomes->sum('amount');

    // Merge transactions
    $transactions = collect();

    /*
    |--------------------------------------------------------------------------
    | EXPENSES
    |--------------------------------------------------------------------------
    */

    foreach ($expenses as $expense) {

        $transactions->push((object) [

            'title' => $expense->name,
            'type' => 'expense',
            'amount' => $expense->amount,
            'created_at' => $expense->created_at,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | INCOMES
    |--------------------------------------------------------------------------
    */

    foreach ($incomes as $income) {

        $transactions->push((object) [

            'title' => $income->name,
            'type' => 'income',
            'amount' => $income->amount,
            'created_at' => $income->created_at,

        ]);
    }

    // Sort newest first
    $transactions = $transactions->sortByDesc('created_at');

    return view('dashboard', [

        'transactions' => $transactions,
        'totalExpenses' => $totalExpenses,
        'totalIncome' => $totalIncome,

    ]);

})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| EXPENSE ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/expenses', [ExpenseController::class, 'index'])
        ->name('expenses.index');

    Route::get('/expenses/create', [ExpenseController::class, 'create'])
        ->name('expenses.create');

    Route::post('/expenses/store', [ExpenseController::class, 'store'])
        ->name('expenses.store');

    Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])
        ->name('expenses.show');

    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])
        ->name('expenses.edit');

    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])
        ->name('expenses.update');

    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
        ->name('expenses.destroy');

});

/*
|--------------------------------------------------------------------------
| INCOME ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/incomes', [IncomeController::class, 'index'])
        ->name('incomes.index');

    Route::get('/incomes/create', [IncomeController::class, 'create'])
        ->name('incomes.create');

    Route::post('/incomes/store', [IncomeController::class, 'store'])
        ->name('incomes.store');

    Route::get('/incomes/{income}', [IncomeController::class, 'show'])
        ->name('incomes.show');

    Route::get('/incomes/{income}/edit', [IncomeController::class, 'edit'])
        ->name('incomes.edit');

    Route::put('/incomes/{income}', [IncomeController::class, 'update'])
        ->name('incomes.update');

    Route::delete('/incomes/{income}', [IncomeController::class, 'destroy'])
        ->name('incomes.destroy');

});
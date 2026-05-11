{{-- resources/views/dashboard.blade.php --}}

@php

    $balance = $totalIncome - $totalExpenses;

    $savings = $balance > 0 ? $balance : 0;

@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[#eef3fb] min-h-screen">

<div class="flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex flex-col w-72 min-h-screen bg-white border-r border-gray-100 p-8">

        <div>

            <h1 class="text-3xl font-extrabold text-[#2d2b70]">
                iBudget
            </h1>

            <p class="text-gray-400 text-sm mt-2">
                Finance Dashboard
            </p>

        </div>

        <!-- NAVIGATION -->
        <nav class="mt-14 space-y-3">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 bg-[#eef3fb] text-[#4e5eff] px-5 py-4 rounded-2xl font-semibold">

                Dashboard

            </a>

            <!-- ADD EXPENSE -->
            <a href="{{ route('expenses.create') }}"
               class="flex items-center justify-between gap-3 text-gray-600 hover:bg-[#eef3fb] px-5 py-4 rounded-2xl transition">

                <span>
                    Add Expense
                </span>

                <span class="bg-red-100 text-red-500 text-xs px-3 py-1 rounded-full">
                    Expense
                </span>

            </a>

            <!-- ADD INCOME -->
            <a href="{{ route('incomes.create') }}"
               class="flex items-center justify-between gap-3 text-gray-600 hover:bg-[#eef3fb] px-5 py-4 rounded-2xl transition">

                <span>
                    Add Income
                </span>

                <span class="bg-green-100 text-green-500 text-xs px-3 py-1 rounded-full">
                    Income
                </span>

            </a>

        </nav>

        <!-- CARD -->
        <div class="mt-auto">

            <div class="bg-gradient-to-r from-[#6d7cff] to-[#4e5eff] rounded-3xl p-6 text-white">

                <h3 class="font-bold text-lg">
                    Smart Saving
                </h3>

                <p class="text-sm text-white/80 mt-2 leading-6">
                    Track your finances every day.
                </p>

            </div>

        </div>

    </aside>

    <!-- MAIN -->
    <main class="flex-1 p-6 lg:p-10">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-6">

                {{ session('success') }}

            </div>

        @endif

        <!-- TOP -->
        <div class="flex items-center justify-between flex-wrap gap-4">

            <div>

                <h2 class="text-4xl font-extrabold text-[#2d2b70]">
                    Dashboard
                </h2>

                <p class="text-gray-400 mt-2">
                    Welcome back {{ auth()->user()->name }} 👋
                </p>

            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-4">

                <!-- QUICK BUTTONS -->
                <div class="hidden md:flex gap-3">

                    <a href="{{ route('expenses.create') }}"
                       class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-2xl font-semibold transition">

                        + Expense

                    </a>

                    <a href="{{ route('incomes.create') }}"
                       class="bg-green-500 hover:bg-green-600 text-white px-5 py-3 rounded-2xl font-semibold transition">

                        + Income

                    </a>

                </div>

                <!-- USER -->
                <div class="w-14 h-14 rounded-2xl bg-[#6d7cff] text-white flex items-center justify-center font-bold">

                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}

                </div>

            </div>

        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mt-10">

            <!-- BALANCE -->
            <div class="bg-white rounded-3xl p-6 shadow-sm">

                <p class="text-gray-400 text-sm">
                    Total Balance
                </p>

                <h3 class="text-4xl font-extrabold text-[#2d2b70] mt-4">
                    RWF {{ number_format($balance) }}
                </h3>

            </div>

            <!-- INCOME -->
            <div class="bg-white rounded-3xl p-6 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-gray-400 text-sm">
                        Total Income
                    </p>

                    <a href="{{ route('incomes.create') }}"
                       class="text-green-500 text-sm font-semibold">

                        Add

                    </a>

                </div>

                <h3 class="text-4xl font-extrabold text-green-500 mt-4">
                    RWF {{ number_format($totalIncome) }}
                </h3>

            </div>

            <!-- EXPENSE -->
            <div class="bg-white rounded-3xl p-6 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-gray-400 text-sm">
                        Total Expenses
                    </p>

                    <a href="{{ route('expenses.create') }}"
                       class="text-red-500 text-sm font-semibold">

                        Add

                    </a>

                </div>

                <h3 class="text-4xl font-extrabold text-red-500 mt-4">
                    RWF {{ number_format($totalExpenses) }}
                </h3>

            </div>

            <!-- SAVINGS -->
            <div class="bg-white rounded-3xl p-6 shadow-sm">

                <p class="text-gray-400 text-sm">
                    Savings
                </p>

                <h3 class="text-4xl font-extrabold text-[#2d2b70] mt-4">
                    RWF {{ number_format($savings) }}
                </h3>

            </div>

        </div>

        <!-- TRANSACTIONS -->
        <div class="bg-white rounded-3xl p-8 shadow-sm mt-8">

            <div class="flex items-center justify-between flex-wrap gap-4">

                <div>

                    <h3 class="text-2xl font-bold text-[#2d2b70]">
                        Recent Transactions
                    </h3>

                    <p class="text-gray-400 mt-1">
                        Latest income and expenses
                    </p>

                </div>

                <!-- ACTIONS -->
                <div class="flex gap-3">

                    <a href="{{ route('expenses.create') }}"
                       class="bg-red-100 text-red-500 px-5 py-3 rounded-2xl font-semibold hover:bg-red-200 transition">

                        Add Expense

                    </a>

                    <a href="{{ route('incomes.create') }}"
                       class="bg-green-100 text-green-500 px-5 py-3 rounded-2xl font-semibold hover:bg-green-200 transition">

                        Add Income

                    </a>

                </div>

            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto mt-8">

                <table class="w-full">

                    <thead>

                        <tr class="text-left border-b border-gray-100">

                            <th class="pb-4 text-gray-400 font-medium">
                                Title
                            </th>

                            <th class="pb-4 text-gray-400 font-medium">
                                Type
                            </th>

                            <th class="pb-4 text-gray-400 font-medium">
                                Amount
                            </th>

                            <th class="pb-4 text-gray-400 font-medium">
                                Date
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transactions as $transaction)

                            <tr class="border-b border-gray-50 hover:bg-[#f8faff] transition">

                                <!-- TITLE -->
                                <td class="py-5 font-semibold text-[#2d2b70]">

                                    {{ $transaction->title }}

                                </td>

                                <!-- TYPE -->
                                <td class="py-5">

                                    @if($transaction->type === 'income')

                                        <span class="bg-green-100 text-green-600 px-4 py-2 rounded-full text-sm font-semibold">

                                            Income

                                        </span>

                                    @else

                                        <span class="bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-semibold">

                                            Expense

                                        </span>

                                    @endif

                                </td>

                                <!-- AMOUNT -->
                                <td class="py-5 font-bold">

                                    @if($transaction->type === 'income')

                                        <span class="text-green-500">

                                            + RWF {{ number_format($transaction->amount) }}

                                        </span>

                                    @else

                                        <span class="text-red-500">

                                            - RWF {{ number_format($transaction->amount) }}

                                        </span>

                                    @endif

                                </td>

                                <!-- DATE -->
                                <td class="py-5 text-gray-500">

                                    {{ $transaction->created_at->format('d M Y') }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4"
                                    class="py-12 text-center text-gray-400">

                                    No transactions found

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>
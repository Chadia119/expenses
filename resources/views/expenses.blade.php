<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Expense</title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-[#eef3fb] min-h-screen flex items-center justify-center p-6">

<div class="w-full max-w-3xl bg-white rounded-[35px] shadow-sm p-8 md:p-12">

    <!-- HEADER -->
    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-4xl font-extrabold text-[#2d2b70]">
                Add Expense
            </h1>

            <p class="text-gray-400 mt-2">
                Track your spending easily
            </p>

        </div>

        <a href="{{ route('dashboard') }}"
           class="bg-[#eef3fb] text-[#4e5eff] px-5 py-3 rounded-2xl font-semibold hover:bg-[#dde6fb] transition">

            Dashboard

        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

        <div class="mt-6 bg-green-100 text-green-700 px-5 py-4 rounded-2xl">
            {{ session('success') }}
        </div>

    @endif

    <!-- FORM -->
    <form action="{{ route('expenses.store') }}"
          method="POST"
          class="mt-10 space-y-6">

        @csrf

        <!-- NAME -->
        <div>

            <label class="block text-sm font-semibold text-gray-600 mb-3">
                Expense Name
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Example: Transport"
                class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#6d7cff]"
            >

            @error('name')
                <p class="text-red-500 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- AMOUNT -->
        <div>

            <label class="block text-sm font-semibold text-gray-600 mb-3">
                Amount (RWF)
            </label>

            <input
                type="number"
                step="0.01"
                name="amount"
                value="{{ old('amount') }}"
                placeholder="0"
                class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#6d7cff]"
            >

            @error('amount')
                <p class="text-red-500 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- CATEGORY -->
        <div>

            <label class="block text-sm font-semibold text-gray-600 mb-3">
                Category
            </label>

            <select
                name="category"
                class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#6d7cff]"
            >

                <option value="">Choose category</option>

                <option value="Food">Food</option>
                <option value="Transport">Transport</option>
                <option value="Shopping">Shopping</option>
                <option value="Bills">Bills</option>
                <option value="Health">Health</option>
                <option value="Education">Education</option>
                <option value="Other">Other</option>

            </select>

            @error('category')
                <p class="text-red-500 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- DESCRIPTION -->
        <div>

            <label class="block text-sm font-semibold text-gray-600 mb-3">
                Description
            </label>

            <textarea
                name="description"
                rows="5"
                placeholder="Optional..."
                class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#6d7cff]"
            >{{ old('description') }}</textarea>

        </div>

        <!-- BUTTONS -->
        <div class="flex flex-col md:flex-row gap-4 pt-4">

            <button
                type="submit"
                class="flex-1 bg-gradient-to-r from-[#6d7cff] to-[#4e5eff] text-white py-4 rounded-2xl font-semibold hover:opacity-90 transition">

                Save Expense

            </button>

            <a href="{{ route('dashboard') }}"
               class="flex-1 text-center bg-[#eef3fb] text-[#4e5eff] py-4 rounded-2xl font-semibold hover:bg-[#dde6fb] transition">

                Cancel

            </a>

        </div>

    </form>

</div>

</body>
</html>
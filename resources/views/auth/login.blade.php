<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Login</title>

</head>

<body class="bg-[#eef3fb] min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-5xl bg-[#f7f9fc] rounded-[35px] overflow-hidden shadow-lg grid md:grid-cols-2">

        <!-- LEFT -->
        <div class="bg-gradient-to-br from-[#6d7cff] to-[#4e5eff] text-white p-10 md:p-14 flex flex-col justify-center relative overflow-hidden">

            <div class="absolute -top-20 -left-20 w-60 h-60 bg-white/10 rounded-full"></div>
            <div class="absolute bottom-0 right-0 w-40 h-40 bg-white/10 rounded-full"></div>

            <div class="relative z-10">

                <h1 class="text-5xl font-extrabold leading-tight">
                    Welcome Back
                </h1>

                <p class="mt-6 text-white/80 leading-7">
                    Login to continue managing your savings and finances.
                </p>

                <a href="{{ route('register') }}"
                   class="inline-block mt-10 border border-white/40 px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-[#4e5eff] transition">
                    Create Account
                </a>

            </div>

        </div>

        <!-- RIGHT -->
        <div class="p-8 md:p-14 flex items-center">

            <div class="w-full">

                <h2 class="text-4xl font-extrabold text-[#2d2b70]">
                    Sign In
                </h2>

                <p class="text-gray-400 mt-3">
                    Enter your account credentials.
                </p>

                <form action="{{ route('login.authenticate') }}" method="POST" class="mt-10 space-y-6">

                    @csrf

                    <!-- Email -->
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-600">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#6d7cff]"
                        >

                        @error('email')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- Password -->
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-600">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Enter password"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#6d7cff]"
                        >

                        @error('password')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-[#6d7cff] to-[#4e5eff] hover:opacity-90 transition text-white py-4 rounded-2xl font-semibold shadow-lg">

                        SIGN IN

                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>
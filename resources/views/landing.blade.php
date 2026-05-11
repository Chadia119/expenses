<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Landing Page</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#eef3fb] min-h-screen flex items-center justify-center p-4 md:p-8">

  <!-- Main Card -->
  <div class="w-full max-w-6xl bg-[#f7f9fc] rounded-[35px] overflow-hidden shadow-sm">

    <!-- Navbar -->
    <nav class="flex items-center justify-between px-6 md:px-14 py-6 bg-white">

      <!-- Logo -->
      <h1 class="text-2xl font-extrabold text-[#2d2b70] tracking-wide">
        iBudget
      </h1>

      <!-- Buttons -->
      <div class="flex items-center gap-4">
        <a href="/login" class="text-sm text-[#2d2b70] font-medium">
          Sign in
        </a>

        <a href="/login" class="bg-[#e5e8ff] text-[#5c6cff] px-6 py-3 rounded-full text-sm font-semibold hover:bg-[#d8dcff] transition">
          Sign up
        </a>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="grid grid-cols-1 md:grid-cols-2 items-center px-8 md:px-16 py-16 md:py-24 gap-12">

      <!-- Left Content -->
      <div>

        <h2 class="text-4xl -mt-5 md:text-6xl leading-tight font-extrabold text-[#2d2b70]">
          Save money,<br />
          without thinking<br />
          about it.
        </h2>

        <p class="z-10 mt-8 text-gray-400 leading-7 max-w-md">
          iBudget analyzes your spending and automatically saves
          the perfect amount every day, so you don't have to think
          about it.
        </p>

        <a href="/register" class="inline-block mt-10 bg-[#4e5eff] text-white px-8 py-3 rounded-full font-semibold hover:bg-[#6d7cff] transition">
          SIGN UP NOW
        </a>

      </div>

      <!-- Right Illustration -->
      <div class="flex justify-center">

        <div class="relative w-full max-w-md">

          <!-- Coins -->
          <div class="absolute top-0 left-12 w-12 h-12 bg-yellow-300 rounded-full flex items-center justify-center text-yellow-700 font-bold shadow">
            £
          </div>

          <div class="absolute top-10 right-6 w-8 h-8 bg-yellow-300 rounded-full flex items-center justify-center text-yellow-700 text-sm font-bold shadow">
            $
          </div>

          <!-- Phone -->
          <div class="relative mx-auto w-56 h-[420px] bg-[#3d3a90] rounded-[35px] p-4 shadow-2xl">

            <!-- Screen -->
            <div class="bg-white rounded-[25px] h-full p-5 flex flex-col gap-6">

              <!-- Top Chart -->
              <div class="bg-[#f5f7ff] rounded-2xl p-4 h-40">
                <div class="flex items-end gap-3 h-full">

                  <!-- Pie -->
                  <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-pink-400 via-yellow-300 to-green-400">
                  </div>

                  <!-- Bars -->
                  <div class="flex-1 flex items-end gap-2 h-full">
                    <div class="w-5 h-14 bg-[#4fd1c5] rounded"></div>
                    <div class="w-5 h-24 bg-[#6d7cff] rounded"></div>
                    <div class="w-5 h-10 bg-pink-400 rounded"></div>
                  </div>

                </div>
              </div>

              <!-- Bottom Chart -->
              <div class="bg-[#f5f7ff] rounded-2xl p-4 flex-1 flex items-end justify-between">

                <div class="w-6 h-16 bg-[#4fd1c5] rounded"></div>
                <div class="w-6 h-24 bg-[#4fd1c5] rounded"></div>
                <div class="w-6 h-32 bg-[#4fd1c5] rounded"></div>
                <div class="w-6 h-20 bg-[#4fd1c5] rounded"></div>

              </div>

            </div>

          </div>

          <!-- Left Character -->
          <div class="absolute bottom-0 left-0 hidden md:block">

            <div class="flex flex-col items-center">
              <div class="w-10 h-10 bg-[#2d2b70] rounded-full"></div>
              <div class="w-16 h-28 bg-[#ffd6b5] rounded-t-full mt-1"></div>
            </div>

          </div>

          <!-- Right Character -->
          <div class="absolute bottom-0 right-0 hidden md:block">

            <div class="flex flex-col items-center">
              <div class="w-10 h-10 bg-[#ffb36b] rounded-full"></div>
              <div class="w-16 h-32 bg-[#36d399] rounded-t-full mt-1"></div>
            </div>

          </div>

        </div>

      </div>

    </section>

  </div>

</body>
</html>
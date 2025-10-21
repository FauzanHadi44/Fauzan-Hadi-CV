<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <title>Admin Login</title>
</head>
<body>
    <div class="min-h-screen bg-cover bg-center flex items-center justify-center p-4"
        style="background-image: url('https://images.unsplash.com/photo-1524985069026-dd778a71c7b4?auto=format&fit=crop&w=1470&q=80');">

        <div class="max-w-md w-full bg-white/10 backdrop-blur-lg rounded-xl shadow-xl p-8 border border-white/20">
            <h2 class="text-3xl font-extrabold text-white mb-6 text-center tracking-wide">Hello Admin</h2>

            <form method="POST" action="{{ route('login.proses') }}" class="space-y-5">
                @csrf

                @if (session('error'))
                    <div class="bg-red-500 text-white p-3 rounded-lg text-center font-semibold">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session('success'))
                    <div class="bg-green-500 text-white p-3 rounded-lg text-center font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <div>
                    <input type="email"
                        class="w-full px-4 py-3 bg-white/20 text-white border border-white/30 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none placeholder-white/70"
                        placeholder="Email" name="email"
                        required autofocus />
                    @error('email')
                        <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <input type="password"
                        class="w-full px-4 py-3 bg-white/20 text-white border border-white/30 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none placeholder-white/70"
                        placeholder="Password" name="password"
                        required autocomplete="current-password" />
                    @error('password')
                        <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500">
                    <label for="remember" class="ml-2 block text-sm text-white">Ingat saya</label>
                </div>

                <button
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg transition-all"
                    type="submit">
                    Login
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-white">
                Semangat, percaya proses
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
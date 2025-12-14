<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-100 via-pink-200 to-pink-300 p-6">
        <div class="flex flex-col md:flex-row bg-white rounded-3xl shadow-xl overflow-hidden max-w-5xl w-full">

            {{-- Bagian kiri - Ilustrasi toko kosmetik --}}
            <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-pink-400 to-pink-600 text-white flex-col items-center justify-center p-10 space-y-6">
                <img src="https://cdn-icons-png.flaticon.com/512/3159/3159600.png" alt="Kosmetik Icon" class="w-28 h-28 animate-bounce">
                <h2 class="text-3xl font-bold tracking-wide">System Kosmetik</h2>
                <p class="text-pink-100 text-center text-base leading-relaxed">
                    Kelola stok kosmetik dan vendor dengan mudah 💖✨
                </p>
            </div>

            {{-- Bagian kanan - Form login --}}
            <div class="w-full md:w-1/2 p-10 bg-white">
                <h2 class="text-2xl font-bold text-pink-700 text-center mb-2">Selamat Datang 💕</h2>
                <p class="text-center text-pink-600 mb-6 font-medium text-sm">Login untuk mengelola data toko kosmetikmu</p>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Username --}}
                    <div>
                        <label for="username" class="block font-semibold text-pink-700 mb-1">Username</label>
                        <input id="username" type="text" name="username" required autofocus
                            class="w-full border border-pink-300 focus:border-pink-500 focus:ring-pink-500 rounded-lg mt-1 p-3 shadow-sm focus:outline-none transition duration-200 bg-pink-50 text-pink-900">
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block font-semibold text-pink-700 mb-1">Password</label>
                        <input id="password" type="password" name="password" required
                            class="w-full border border-pink-300 focus:border-pink-500 focus:ring-pink-500 rounded-lg mt-1 p-3 shadow-sm focus:outline-none transition duration-200 bg-pink-50 text-pink-900">
                    </div>

                    {{-- Remember & Register --}}
                    <div class="flex items-center justify-between">
                        <label class="flex items-center space-x-2 text-pink-700 text-sm">
                            <input type="checkbox" name="remember" class="rounded text-pink-600 focus:ring-pink-500">
                            <span>Remember Me</span>
                        </label>

                        <a href="{{ route('register') }}" class="text-pink-600 hover:underline font-medium text-sm">
                            Register
                        </a>
                    </div>

                    {{-- Tombol Login --}}
                    <button type="submit"
                        class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-3 rounded-lg shadow-md transform hover:scale-[1.02] transition duration-200">
                        Login
                    </button>
                </form>

                {{-- Footer --}}
                <p class="text-center text-pink-600 text-xs mt-6">
                    © {{ date('Y') }} <span class="font-semibold">System Kosmetik</span>. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>

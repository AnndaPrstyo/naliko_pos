<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Naliko Warung')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('menu.index') }}" class="text-xl font-bold text-orange-500">
                🍽️ Naliko Warung
            </a>
            <div class="flex gap-4 items-center">
                <a href="{{ route('menu.index') }}" class="text-gray-600 hover:text-orange-500 text-sm">Menu</a>
                <a href="{{ route('cart') }}" class="text-gray-600 hover:text-orange-500 text-sm">🛒 Keranjang</a>
                <a href="#alamat" class="text-gray-600 hover:text-orange-500 text-sm">📍 Alamat</a>
                <a href="#kontak" class="text-gray-600 hover:text-orange-500 text-sm">📞 Kontak</a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="bg-purple-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-purple-600">
                            👑 Admin
                        </a>
                    @elseif(auth()->user()->isKasir())
                        <a href="{{ route('kasir.dashboard') }}"
                            class="bg-orange-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-orange-600">
                            💰 Kasir
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                        @csrf
                        <button type="button" onclick="confirmLogout()" 
                            class="text-gray-400 hover:text-red-500 text-sm">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-orange-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-orange-600">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main class="max-w-6xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t mt-10">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                {{-- Brand --}}
                <div>
                    <h3 class="text-lg font-bold text-orange-500 mb-2">🍽️ Naliko Warung</h3>
                    <p class="text-gray-400 text-sm">Menyajikan makanan & minuman lezat dengan harga terjangkau.</p>
                </div>

                {{-- Kontak --}}
                <div id="kontak">
                    <h4 class="font-semibold text-gray-700 mb-3">📞 Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li>
                            <a href="tel:+6281234567890" class="flex items-center gap-2 hover:text-orange-500">
                                📞 +62 812-3456-7890
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center gap-2 hover:text-green-500">
                                💬 WhatsApp
                            </a>
                        </li>
                        <li>
                            <a href="mailto:naliko@gmail.com" class="flex items-center gap-2 hover:text-orange-500">
                                📧 naliko@gmail.com
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Alamat --}}
                <div id="alamat">
                    <h4 class="font-semibold text-gray-700 mb-3">📍 Lokasi & Jam Buka</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-start gap-2">
                            📍 Jl. Contoh No. 123, Yogyakarta
                        </li>
                        <li class="flex items-center gap-2">
                            🕐 Senin - Minggu: 08.00 - 21.00 WIB
                        </li>
                        <li class="mt-2">
                            <a href="https://maps.app.goo.gl/2YDoeYmRVGCQaDVz6" target="_blank"
                                class="bg-orange-500 text-white px-3 py-1 rounded-lg text-xs hover:bg-orange-600">
                                Lihat di Google Maps
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="border-t pt-4 text-center text-gray-400 text-sm">
                © {{ date('Y') }} Naliko Warung. All rights reserved.
            </div>
        </div>
    </footer>

    ////
    {{-- Modal Konfirmasi Logout --}}
<div id="logout-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl p-6 w-full max-w-sm mx-4 text-center shadow-xl">
        <div class="text-5xl mb-4">👋</div>
        <h3 class="text-lg font-bold text-gray-800 mb-2">Yakin ingin logout?</h3>
        <p class="text-gray-400 text-sm mb-6">Kamu akan keluar dari sesi ini.</p>
        <div class="flex gap-3">
            <button onclick="closeLogoutModal()"
                class="flex-1 border border-gray-300 text-gray-600 py-2 rounded-xl hover:bg-gray-50">
                Batal
            </button>
            <button onclick="document.getElementById('logout-form').submit()"
                class="flex-1 bg-red-500 text-white py-2 rounded-xl hover:bg-red-600">
                Ya, Logout
            </button>
        </div>
    </div>
</div>

<script>
    function confirmLogout() {
        document.getElementById('logout-modal').classList.remove('hidden');
    }
    function closeLogoutModal() {
        document.getElementById('logout-modal').classList.add('hidden');
    }
</script>

</body>
</html>
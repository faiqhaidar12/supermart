<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">
    <!-- Top nav -->
    <header class="border-b bg-white/80 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2">
                <span
                    class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-blue-600 text-white font-bold">SM</span>
                <span class="font-semibold">Supermart</span>
            </a>
        </div>
    </header>

    <!-- Hero -->
    <section class="mx-auto max-w-7xl px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight">
                    Kelola Produk dan Belanja dengan mudah
                </h1>
                <p class="mt-3 text-gray-600">
                    Aplikasi Supermart berbasis Laravel + Vue. Tambahkan produk, kelola stok, dan lakukan pembelian.
                </p>
                <div class="mt-6 flex gap-3">
                    <a href="/"
                        class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                        Buka Home
                    </a>
                    <a href="/cart"
                        class="inline-flex items-center px-4 py-2 rounded-md bg-gray-200 text-gray-900 hover:bg-gray-300 shadow-sm">
                        Lihat Cart
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Vue app mount -->
    <div id="app" class="mx-auto max-w-7xl px-4 pb-16"></div>

    <!-- Footer -->
    <footer class="border-t bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 flex items-center justify-between text-sm text-gray-600">
            <span>© {{ date('Y') }} Supermart</span>
            <div class="flex gap-4">
                <a href="https://tailwindcss.com" target="_blank" class="hover:text-blue-700 underline">Tailwind</a>
                <a href="https://vitejs.dev" target="_blank" class="hover:text-blue-700 underline">Vite</a>
            </div>
        </div>
    </footer>
</body>

</html>

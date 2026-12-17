<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SMART STORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 min-h-screen flex flex-col justify-between font-['Inter']">
    <header class="bg-white border-b border-slate-200 px-6 h-14 flex items-center justify-between">
        <a href="{{ route('store.index') }}" class="flex items-center gap-2 font-bold text-slate-900">
            <span class="w-7 h-7 rounded bg-blue-600 text-white flex items-center justify-center text-xs">S</span>
            <span>SMART <span class="text-blue-600">STORE</span></span>
        </a>
        <a href="{{ route('store.index') }}" class="text-xs font-medium text-blue-600 hover:underline">← Kembali ke Toko</a>
    </header>

    <main class="px-4 py-10 flex justify-center">
        <div class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-center text-slate-900">Selamat Datang Kembali!</h1>
            <p class="text-xs text-slate-500 text-center mt-1 mb-6">
                Masuk ke akun Smart Store Anda untuk melihat pesanan dan melanjutkan belanja.
            </p>

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username atau Email</label>
                    <input type="text" name="login" value="{{ old('login', 'raka.pratama@smartstore.id') }}"
                        placeholder="Masukkan username atau email Anda"
                        class="w-full rounded-lg bg-slate-100 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" id="password" name="password" value="password123"
                        placeholder="Masukkan kata sandi Anda"
                        class="w-full rounded-lg bg-slate-100 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-blue-500 focus:outline-none">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300"> Ingat saya
                    </label>
                    <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm">
                    Masuk
                </button>
            </form>

            <p class="text-xs text-center text-slate-500 mt-6 pt-4 border-t border-slate-100">
                Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Buat Akun</a>
            </p>
        </div>
    </main>

    <footer class="text-center py-4 text-xs text-slate-400">
        © 2026 Smart Store. Hak Cipta Dilindungi.
    </footer>
</body>
</html>

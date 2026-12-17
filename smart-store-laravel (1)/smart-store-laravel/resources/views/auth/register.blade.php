@extends('layouts.app')

@section('title', 'Buat Akun - SMART STORE')

@section('content')
<div class="max-w-md mx-auto bg-white border border-slate-200 rounded-2xl p-8">
    <h1 class="text-xl font-bold text-slate-900 mb-1">Buat Akun Smart Store</h1>
    <p class="text-xs text-slate-500 mb-6">Daftar untuk menyimpan riwayat pesanan dan alamat pengiriman.</p>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Alamat Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Kata Sandi</label>
            <input type="password" name="password" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Ulangi Kata Sandi</label>
            <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm">
            Daftar Sekarang
        </button>
    </form>
</div>
@endsection

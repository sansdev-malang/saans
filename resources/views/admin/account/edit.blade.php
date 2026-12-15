@extends('layouts.admin')

@section('title', 'Pengaturan Akun Admin')
@section('page_title', 'Akun Admin')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between border-b border-zinc-200 pb-5">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-zinc-900">Pengaturan Akun Admin</h1>
            <p class="text-xs text-zinc-500 mt-1">Ubah nama, email login, dan kata sandi administrator sebelum atau sesudah deployment ke server.</p>
        </div>
    </div>

    <!-- Profile Form Card -->
    <form action="{{ route('admin.account.profile') }}" method="POST" class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
        @csrf

        <div>
            <h2 class="text-sm font-semibold text-zinc-900">Profil Administrator</h2>
            <p class="text-xs text-zinc-500 mt-0.5">Email ini digunakan untuk masuk ke Panel Admin.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 border-t border-zinc-100 pt-5">
            <div class="space-y-1.5">
                <label for="name" class="block text-xs font-semibold text-zinc-700">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                >
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-semibold text-zinc-700">Email Login Admin</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                >
            </div>
        </div>

        <div class="flex items-center justify-end pt-2">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer">
                Simpan Profil
            </button>
        </div>
    </form>

    <!-- Password Form Card -->
    <form action="{{ route('admin.account.password') }}" method="POST" class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
        @csrf

        <div>
            <h2 class="text-sm font-semibold text-zinc-900">Ubah Kata Sandi</h2>
            <p class="text-xs text-zinc-500 mt-0.5">Gunakan kata sandi yang kuat dan unik minimal 8 karakter.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 border-t border-zinc-100 pt-5">
            <div class="space-y-1.5">
                <label for="current_password" class="block text-xs font-semibold text-zinc-700">Kata Sandi Saat Ini</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                >
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-semibold text-zinc-700">Kata Sandi Baru</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                >
            </div>

            <div class="space-y-1.5">
                <label for="password_confirmation" class="block text-xs font-semibold text-zinc-700">Konfirmasi Kata Sandi Baru</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                >
            </div>
        </div>

        <div class="flex items-center justify-end pt-2">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer">
                Perbarui Kata Sandi
            </button>
        </div>
    </form>

</div>
@endsection

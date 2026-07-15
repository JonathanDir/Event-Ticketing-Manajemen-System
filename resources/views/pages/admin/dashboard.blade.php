@extends('layouts.admin_layouts')

@section('title', 'Dashboard')

@section('content')

{{-- Welcome --}}
<div class="bg-gradient-to-r from-[#1B3891] to-[#3658C9] rounded-2xl shadow-lg p-8 text-white mb-8">

    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-3xl font-bold">
                Selamat Datang, {{ auth()->user()->name }} :)
            </h1>

            <p class="mt-2 text-blue-100">
                Kelola seluruh event, kategori dan tiket melalui Dashboard Admin BengTix.
            </p>

        </div>

        <div class="hidden lg:block">

            <div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-14 h-14"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"/>

                </svg>

            </div>

        </div>

    </div>

</div>

{{-- Statistik --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    {{-- Event --}}
    <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">

        <div class="flex justify-between">

            <div>

                <p class="text-gray-500 text-sm">
                    Total Event
                </p>

                <h2 class="text-4xl font-bold text-[#1B3891] mt-3">

                    {{ \App\Models\Event::count() }}

                </h2>

            </div>

            <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">

                🎫

            </div>

        </div>

    </div>

    {{-- Kategori --}}
    <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">

        <div class="flex justify-between">

            <div>

                <p class="text-gray-500 text-sm">
                    Total Kategori
                </p>

                <h2 class="text-4xl font-bold text-[#1B3891] mt-3">

                    {{ \App\Models\Kategori::count() }}

                </h2>

            </div>

            <div class="w-14 h-14 rounded-xl bg-indigo-100 flex items-center justify-center">

                📂

            </div>

        </div>

    </div>

    {{-- Tiket --}}
    <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">

        <div class="flex justify-between">

            <div>

                <p class="text-gray-500 text-sm">
                    Total Tiket
                </p>

                <h2 class="text-4xl font-bold text-[#1B3891] mt-3">

                    {{ \App\Models\Tiket::count() }}

                </h2>

            </div>

            <div class="w-14 h-14 rounded-xl bg-cyan-100 flex items-center justify-center">

                🎟️

            </div>

        </div>

    </div>

    {{-- Admin --}}
    <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">

        <div class="flex justify-between">

            <div>

                <p class="text-gray-500 text-sm">
                    Administrator
                </p>

                <h2 class="text-2xl font-bold text-[#1B3891] mt-3">

                    {{ auth()->user()->name }}

                </h2>

            </div>

            <div class="w-14 h-14 rounded-xl bg-yellow-100 flex items-center justify-center">

                👤

            </div>

        </div>

    </div>

</div>

{{-- Quick Action --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">

    <div class="bg-white rounded-2xl shadow-md">

        <div class="p-6">

            <h2 class="text-xl font-bold text-gray-800">

                Quick Action

            </h2>

            <p class="text-gray-500 mt-1">

                Kelola Data Dengan Cepat.

            </p>

            <div class="grid grid-cols-1 gap-4 mt-6">

                <a href="{{ route('admin.events.index') }}"
                    class="bg-[#1B3891] hover:bg-[#142c73] text-white rounded-xl px-5 py-4 transition">

                    🎫 Manajemen Event

                </a>

                <a href="{{ route('admin.events.create') }}"
                    class="bg-green-600 hover:bg-green-700 text-white rounded-xl px-5 py-4 transition">

                    Tambahkan Event

                </a>

                <a href="{{ route('home') }}"
                    class="border border-[#1B3891] text-[#1B3891] hover:bg-[#1B3891] hover:text-white rounded-xl px-5 py-4 transition">

                    🌐 Beranda Website

                </a>

            </div>

        </div>

    </div>

    {{-- Informasi --}}
    {{-- Informasi Sistem --}}
<div class="bg-white rounded-2xl shadow-lg border border-gray-100">

    <div class="p-6">

        <h2 class="text-xl font-bold text-gray-800">

            Informasi Sistem

        </h2>

        <p class="text-sm text-gray-500 mt-1">

            Informasi Konfigurasi Aplikasi BengTix.

        </p>

        <div class="mt-6 space-y-4">

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Framework</span>
                <span class="font-semibold text-[#1B3891]">
                    Laravel {{ app()->version() }}
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">PHP</span>
                <span class="font-semibold">
                    {{ PHP_VERSION }}
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Database</span>
                <span class="font-semibold uppercase">
                    {{ config('database.default') }}
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Environment</span>

                @if(app()->environment('production'))

                    <span class="badge badge-success">
                        Production
                    </span>

                @else

                    <span class="badge badge-warning">
                        Local
                    </span>

                @endif

            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Timezone</span>
                <span class="font-semibold">
                    {{ config('app.timezone') }}
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Admin Login</span>
                <span class="font-semibold">
                    {{ auth()->user()->name }}
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Total Event</span>
                <span class="font-semibold">
                    {{ \App\Models\Event::count() }}
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Total Kategori</span>
                <span class="font-semibold">
                    {{ \App\Models\Kategori::count() }}
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Total Tiket</span>
                <span class="font-semibold">
                    {{ \App\Models\Tiket::count() }}
                </span>
            </div>

            @if(class_exists(\App\Models\User::class))
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Total User</span>
                <span class="font-semibold">
                    {{ \App\Models\User::count() }}
                </span>
            </div>
            @endif

            <div class="border-t pt-4 flex justify-between items-center">

                <span class="text-gray-500">

                    Status Sistem

                </span>

                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">

                    ● Online

                </span>

            </div>

        </div>

    </div>

</div>

@endsection
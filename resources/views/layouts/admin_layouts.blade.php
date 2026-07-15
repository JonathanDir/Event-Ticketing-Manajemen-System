<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin')</title>

    {{-- DaisyUI --}}
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" />

    {{-- Tailwind --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    {{-- Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Alpine --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>

        body{
            background:#F4F7FC;
            font-family:Inter,sans-serif;
        }

        .sidebar{
            width:280px;
            background:#1B3891;
            color:#fff;
            min-height:100vh;
        }

        .sidebar-menu a{
            display:flex;
            align-items:center;
            gap:14px;
            padding:14px 18px;
            border-radius:12px;
            transition:.25s;
            color:white;
            text-decoration:none;
            margin-bottom:6px;
        }

        .sidebar-menu a:hover{
            background:rgba(255,255,255,.15);
        }

        .sidebar-menu a.active{
            background:white;
            color:#1B3891;
            font-weight:600;
            box-shadow:0 10px 20px rgba(0,0,0,.12);
        }

        .logo-circle{
            width:56px;
            height:56px;
            border-radius:999px;
            background:white;
            color:#1B3891;
            display:flex;
            justify-content:center;
            align-items:center;
            font-weight:700;
            font-size:22px;
        }

        .avatar-circle{
            width:48px;
            height:48px;
            border-radius:999px;
            background:white;
            color:#1B3891;
            display:flex;
            justify-content:center;
            align-items:center;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="sidebar flex flex-col">

        {{-- LOGO --}}
        <div class="px-6 py-6 border-b border-blue-700">

            <div class="flex items-center gap-4">

                <div class="logo-circle">
                    BT
                </div>

                <div>

                    <h2 class="text-2xl font-bold">
                        BENGTIX
                    </h2>

                    <small class="text-blue-200">
                        Beli Tiket Auto Asix
                    </small>

                </div>

            </div>

        </div>

        {{-- USER --}}
        <div class="px-6 py-5 border-b border-blue-700">

            <div class="flex items-center gap-3">

                <div class="avatar-circle">

                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}

                </div>

                <div>

                    <div class="font-semibold">

                        {{ auth()->user()->name }}

                    </div>

                    <small class="text-blue-200">

                        Administrator

                    </small>

                </div>

            </div>

        </div>

        {{-- MENU --}}
        <nav
            class="sidebar-menu flex-1 px-4 py-5"
            x-data="{profile:false}">

            {{-- PROFILE --}}
            <div>

                <button
                    @click="profile=!profile"
                    class="w-full flex justify-between items-center px-4 py-3 rounded-xl hover:bg-blue-700">

                    <div class="flex items-center gap-3">

                        👤

                        <span>Profile</span>

                    </div>

                    <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 9l-7 7-7-7"/>

                    </svg>

                </button>

                <div
                    x-show="profile"
                    x-transition
                    class="pl-10 mt-2 space-y-2">

                    <a
                        href="{{ route('profile.edit') }}"
                        class="block">

                        Edit Profil

                    </a>

                    <form
                        action="{{ route('logout') }}"
                        method="POST">

                        @csrf

                        <button
                            class="text-red-300 hover:text-white pl-5 mb-7">

                            Logout

                        </button>

                    </form>

                </div>

            </div>


                {{-- DASHBOARD --}}
            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m6-8v8"/>

                </svg>

                Dashboard

            </a>

            {{-- MANAJEMEN EVENT --}}
            <a
                href="{{ route('admin.events.index') }}"
                class="{{ request()->routeIs('admin.events.*') && !request()->routeIs('admin.events.create') ? 'active' : '' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z"/>

                </svg>

                Manajemen Event

            </a>

            {{-- TAMBAH EVENT --}}
            <a
                href="{{ route('admin.events.create') }}"
                class="{{ request()->routeIs('admin.events.create') ? 'active' : '' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 4v16m8-8H4"/>

                </svg>

                Tambah Event

            </a>

            {{-- WEBSITE --}}
            <a
                href="{{ route('home') }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M3 12l9-9 9 9m-2 0v8a2 2 0 01-2 2h-3v-6H10v6H7a2 2 0 01-2-2v-8"/>

                </svg>

                Beranda Website

            </a>

        </nav>

        {{-- SIDEBAR FOOTER --}}
        <div class="px-6 py-5 border-t border-blue-700">

            <div class="text-center">

                <p class="text-sm text-blue-200">

                    BengTix Admin Panel

                </p>

                <small class="text-blue-300">
    © <?= date('Y') ?> Bengtix. All Rights Reserved.
</small>

            </div>

        </div>

    </aside>

    {{-- MAIN WRAPPER --}}
    <div class="flex-1 flex flex-col">

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">

    {{-- ================= HEADER ================= --}}
    <header class="h-20 bg-[#1B3891] shadow-md">

        <div class="h-full px-8 flex items-center justify-between">

            {{-- LEFT --}}
            <div class="flex items-center gap-5">

                {{-- Menu Icon --}}
                <button
                    class="w-11 h-11 rounded-xl bg-white/10 hover:bg-white/20 transition flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>

                    </svg>

                </button>

                <div>

                    <h1 class="text-2xl font-bold text-white">

                        @yield('title')

                    </h1>

                    <p class="text-blue-100 text-sm">

                        Dashboard Administrator Bengtix

                    </p>

                </div>

            </div>

            {{-- RIGHT --}}
            <div class="flex items-center gap-6">

                {{-- Notification --}}
                <button
                    class="relative w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 transition flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>

                    </svg>

                    <span
                        class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-red-500"></span>

                </button>

                {{-- User --}}
                <div class="flex items-center gap-3">

                    <div
                        class="w-11 h-11 rounded-full bg-white text-[#1B3891] font-bold text-lg flex items-center justify-center shadow">

                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}

                    </div>

                    <div class="leading-tight">

                        <div class="text-white font-semibold">

                            {{ auth()->user()->name }}

                        </div>

                        <div class="text-blue-100 text-xs">

                            Administrator

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </header>

    {{-- ================= CONTENT ================= --}}
    <main class="flex-1 bg-[#F5F7FB] overflow-y-auto">

        <div class="p-8">

            @if(session('success'))

                <div class="alert alert-success mb-6 shadow">

                    <span>{{ session('success') }}</span>

                </div>

            @endif

            @if($errors->any())

                <div class="alert alert-error mb-6 shadow">

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            @yield('content')

        </div>

    </main>

</div>
    </div>

    <!-- Success Toast Container -->
    @if(session('success'))
        <div id="successToast" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('successToast');
                if (toast) {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.3s';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 3000);
        </script>

    @endif

@stack('scripts')

</body>
</html>
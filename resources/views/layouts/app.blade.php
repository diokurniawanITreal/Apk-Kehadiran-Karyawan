<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Kehadiran Karyawan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200">
        <div class="px-3 py-3 lg:px-5 lg:pl-3 flex items-center justify-between">
            <div class="flex items-center">
                <button data-drawer-target="sidebar" data-drawer-toggle="sidebar" aria-controls="sidebar"
                        class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <a href="#" class="flex ms-2 md:me-24">
                    <span class="self-center text-xl font-semibold whitespace-nowrap text-black-600">APLIKASI KEHADIRAN<span class="text-blue-600"> KARYAWAN</span></span>
                </a>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600 hidden sm:inline">{{ auth()->user()->name }}
                    <span class="px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-700">{{ ucfirst(auth()->user()->role) }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full px-3 pb-4 overflow-y-auto bg-white">
            <ul class="space-y-2 font-medium">
                @if(auth()->user()->isAdmin())
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                            <span class="ms-3">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.divisi.index') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.divisi.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                            <span class="ms-3">Data Divisi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.karyawan.index') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.karyawan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                            <span class="ms-3">Data Karyawan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.rekap.index') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.rekap.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                            <span class="ms-3">Rekap Kehadiran</span>
                        </a>
                    </li>
                @else
                    <li>
                        <a href="{{ route('karyawan.dashboard') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('karyawan.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                            <span class="ms-3">Dashboard Saya</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </aside>

    <div class="p-4 sm:ml-64 pt-20">
        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </div>

</body>
</html>

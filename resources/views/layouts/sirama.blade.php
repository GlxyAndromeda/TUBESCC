<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sirama - Registrasi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-sm text-gray-800">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-60 bg-white border-r border-gray-200 flex-shrink-0">
            <div class="h-14 bg-[#c61a37] text-white flex items-center px-5 font-bold text-lg tracking-wide">
                sirama
            </div>
            <div class="p-4 text-center border-b border-gray-100">
                <div class="w-16 h-16 mx-auto rounded-full bg-red-600 text-white flex items-center justify-center font-bold text-xl">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <p class="mt-2 font-semibold text-xs text-gray-600">{{ Auth::user()->nim ?? '102022400041' }}</p>
                <p class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</p>
            </div>
            <nav class="p-3 space-y-1 text-xs">
                <p class="px-3 py-1 font-bold text-[#c61a37]">Menu</p>
                <div class="bg-[#c61a37] text-white px-3 py-2 rounded font-semibold">Registrasi</div>
                <div class="pl-3 space-y-1 pt-1">
                    <a href="{{ route('registrasi.status') }}" class="block px-2 py-1.5 rounded {{ request()->routeIs('registrasi.status') ? 'text-[#c61a37] font-semibold bg-red-50' : 'hover:bg-gray-100' }}">&rsaquo; Status</a>
                    <a href="{{ route('registrasi.ambil.form') }}" class="block px-2 py-1.5 rounded {{ request()->routeIs('registrasi.ambil.form') ? 'text-[#c61a37] font-semibold bg-red-50' : 'hover:bg-gray-100' }}">&rsaquo; Ambil Kelas</a>
                    <a href="{{ route('registrasi.arsip') }}" class="block px-2 py-1.5 rounded {{ request()->routeIs('registrasi.arsip') ? 'text-[#c61a37] font-semibold bg-red-50' : 'hover:bg-gray-100' }}">&rsaquo; Arsip KRS</a>
                    <a href="{{ route('registrasi.log') }}" class="block px-2 py-1.5 rounded {{ request()->routeIs('registrasi.log') ? 'text-[#c61a37] font-semibold bg-red-50' : 'hover:bg-gray-100' }}">&rsaquo; Log Proses</a>
                    <a href="{{ route('registrasi.jadwal') }}" class="block px-2 py-1.5 rounded {{ request()->routeIs('registrasi.jadwal') ? 'text-[#c61a37] font-semibold bg-red-50' : 'hover:bg-gray-100' }}">&rsaquo; Jadwal Kuliah</a>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="pt-4">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-gray-600 hover:text-red-700 hover:bg-gray-100 rounded">Keluar</button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <header class="h-14 bg-gradient-to-r from-[#c61a37] to-[#8a1a2c] text-white flex items-center justify-between px-6">
                <span class="font-semibold">@yield('title', 'Status')</span>
                <span class="text-xs opacity-90">Registrasi / @yield('title', 'Status')</span>
            </header>

            <main class="p-6 space-y-5">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded text-xs">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2 rounded text-xs">{{ session('error') }}</div>
                @endif

                <!-- Card Data Mahasiswa -->
                <div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-2.5 border-b border-gray-100 font-bold text-gray-700">Data Mahasiswa</div>
                    <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-y-1.5 text-xs">
                        <div><span class="inline-block w-32 text-gray-500">Nama Lengkap</span>: <strong>{{ Auth::user()->name }}</strong></div>
                        <div><span class="inline-block w-32 text-gray-500">NIM</span>: {{ Auth::user()->nim ?? '-' }}</div>
                        <div><span class="inline-block w-32 text-gray-500">Program Studi</span>: {{ Auth::user()->prodi }}</div>
                        <div><span class="inline-block w-32 text-gray-500">Kelas</span>: {{ Auth::user()->kelas_mahasiswa }}</div>
                        <div><span class="inline-block w-32 text-gray-500">Dosen Wali</span>: {{ Auth::user()->dosen_wali }}</div>
                    </div>
                </div>

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
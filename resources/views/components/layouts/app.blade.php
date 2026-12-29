<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Monitoring Akademik - TPQ Al-Ishlah' }}</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>

<body class="h-screen bg-slate-50 flex overflow-hidden">
    <!-- PANEL SIDEBAR KIRI -->
    <div class="hidden md:flex md:flex-shrink-0">
        <div class="flex flex-col w-64 bg-emerald-800 text-white">
            <div class="flex items-center h-16 px-6 bg-emerald-900">
                <span class="text-xl font-bold tracking-wider">TPQ AL-ISHLAH</span>
            </div>
            <div class="flex-1 flex flex-col justify-between overflow-y-auto p-4">
                <nav class="space-y-1">
                    @php
                        $menus = array_filter([
                            ['label' => 'Dashboard', 'url' => '/dashboard'],
                            ['label' => 'Data Santri', 'url' => '/santri'],
                            Auth::check() && Auth::user()->role === 'Admin'
                                ? ['label' => 'Data Guru', 'url' => '/guru']
                                : null,
                            ['label' => 'Absensi', 'url' => '/absensi'],
                            ['label' => 'Monitoring', 'url' => '/monitoring'],
                            ['label' => 'Cetak Rapor', 'url' => '/rapor'],
                        ]);
                    @endphp

                    @foreach ($menus as $menu)
                        @php $aktif = request()->is(ltrim($menu['url'], '/') . '*'); @endphp
                        <a href="{{ url($menu['url']) }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition {{ $aktif ? 'bg-emerald-900 text-white' : 'text-emerald-100 hover:bg-emerald-700/50' }}">
                            {{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>
                <div>
                    <div class="p-4 bg-emerald-900/50 rounded-lg mb-4 text-xs text-emerald-200">
                        <p class="font-semibold text-white">Masuk sebagai:</p>
                        <p class="truncate">{{ Auth::user()->username }} ({{ Auth::user()->role }})</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm font-medium text-red-300 hover:bg-red-900/30 rounded-lg transition">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- AREA UTAMA KANAN -->
    <div class="flex flex-col w-0 flex-1 overflow-hidden">
        <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>

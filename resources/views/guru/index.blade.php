<x-layouts.app title="Data Guru - TPQ AL-Ishlah">
    <!-- Header Halaman -->
    <div class="flex justify-between items-center pb-5 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Data Master Guru</h1>
            <p class="text-sm text-slate-500">Kelola informasi akun akses untuk ustadz/ustadzah pembimbing TPQ Al-Ishlah
            </p>
        </div>
        <!-- Tombol Tambah Guru -->
        <a href="{{ url('/guru/create') }}"
            class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
            + Tambah Guru Baru
        </a>
    </div>

    <!-- Notifikasi Pesan Sukses -->
    @if (session('success'))
        <div class="mt-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Data Guru -->
    <div class="mt-6 bg-white shadow-sm border border-slate-100 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                    <tr>
                        <th class="px-6 py-3">Nama Pengguna (Username)</th>
                        <th class="px-6 py-3">Alamat Email</th>
                        <th class="px-6 py-3">Hak Akses / Peran</th>
                        <th class="px-6 py-3 text-center">Aksi Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($gurus as $guru)
                        <tr class="hover:bg-slate-50/50">
                            <!-- Nama Guru -->
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $guru->username }}</td>
                            <!-- Email -->
                            <td class="px-6 py-4 text-slate-600">{{ $guru->email }}</td>
                            <!-- Peran -->
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    {{ $guru->role }}
                                </span>
                            </td>
                            <!-- Tombol Aksi (Ubah & Hapus) -->
                            <td class="px-6 py-4 text-center space-x-3">
                                <a href="{{ url('/guru/' . $guru->id . '/edit') }}"
                                    class="text-amber-600 hover:text-amber-800 font-semibold transition">
                                    Ubah
                                </a>

                                <!-- Tombol Hapus dengan Konfirmasi Amannya -->
                                <form action="{{ url('/guru/' . $guru->id) }}" method="POST" class="inline-block"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data
                                ustadz/ustadzah yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>

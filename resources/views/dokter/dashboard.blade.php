@php
    $dokter = auth()->user();
    $jadwals = $dokter->jadwalPeriksas()->get();
    $totalAntrian = \App\Models\DaftarPoli::whereIn('id_jadwal', $jadwals->pluck('id'))->count();
    $totalPeriksa = \App\Models\Periksa::whereHas('daftarPoli', fn ($q) => $q->whereIn('id_jadwal', $jadwals->pluck('id')))->count();
    $stats = [
        ['label' => 'Jadwal Praktik', 'value' => $jadwals->count(), 'icon' => 'fa-calendar-days', 'color' => 'from-violet-500 to-purple-500'],
        ['label' => 'Antrian Pasien', 'value' => $totalAntrian, 'icon' => 'fa-users-line', 'color' => 'from-sky-400 to-blue-500'],
        ['label' => 'Sudah Diperiksa', 'value' => $totalPeriksa, 'icon' => 'fa-notes-medical', 'color' => 'from-emerald-400 to-teal-500'],
    ];
@endphp

<x-layouts.app title="Dokter Dashboard">

    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#2a1e6b] via-[#4b2d99] to-purple-500 p-8 text-white shadow-xl shadow-purple-900/20">
        <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-purple-200">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight">Selamat bertugas, {{ $dokter->nama }} 🩺</h1>
                <p class="mt-2 max-w-xl text-purple-100/90">Poli: <b>{{ $dokter->poli->nama_poli ?? 'Belum ditentukan' }}</b>. Cek jadwal praktik dan antrian pasien Anda hari ini.</p>
            </div>
            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-4xl backdrop-blur">
                <i class="fas fa-user-doctor"></i>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-3">
        @foreach ($stats as $s)
            <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $s['label'] }}</p>
                        <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ $s['value'] }}</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br {{ $s['color'] }} text-white shadow-lg">
                        <i class="fas {{ $s['icon'] }} text-lg"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="font-bold text-slate-800"><i class="fas fa-calendar-check mr-2 text-purple-500"></i>Jadwal Praktik Saya</h2>
        </div>
        @forelse ($jadwals as $j)
            <div class="flex items-center justify-between border-b border-slate-50 px-6 py-4 last:border-0">
                <div class="flex items-center gap-4">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 font-bold text-purple-600">{{ substr($j->hari, 0, 3) }}</div>
                    <div>
                        <div class="font-semibold text-slate-800">{{ $j->hari }}</div>
                        <div class="text-sm text-slate-500">{{ substr($j->jam_mulai, 0, 5) }} – {{ substr($j->jam_selesai, 0, 5) }}</div>
                    </div>
                </div>
                <span class="badge badge-soft badge-secondary">{{ $j->daftarPolis()->count() }} pasien</span>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-purple-50 text-2xl text-purple-400"><i class="fas fa-calendar-plus"></i></div>
                <p class="mt-4 font-semibold text-slate-700">Belum ada jadwal praktik</p>
                <p class="mt-1 text-sm text-slate-400">Jadwal praktik akan muncul di sini setelah ditambahkan.</p>
            </div>
        @endforelse
    </div>

</x-layouts.app>

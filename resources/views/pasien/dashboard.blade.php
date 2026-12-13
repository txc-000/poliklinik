@php
    $pasien = auth()->user();
    $riwayat = \App\Models\DaftarPoli::with('jadwalPeriksa.dokter.poli')->where('id_pasien', $pasien->id)->latest()->take(5)->get();
@endphp

<x-layouts.app title="Pasien Dashboard">

    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1e2d6b] via-[#2d4499] to-sky-500 p-8 text-white shadow-xl shadow-blue-900/20">
        <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-sky-200">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight">Halo, {{ $pasien->nama }} 👋</h1>
                <p class="mt-2 max-w-xl text-sky-100/90">Semoga sehat selalu! Dari sini Anda bisa mendaftar ke poli dan melihat riwayat pemeriksaan.</p>
            </div>
            <div class="rounded-2xl bg-white/15 px-6 py-4 text-center backdrop-blur">
                <p class="text-xs uppercase tracking-widest text-sky-100">No. Rekam Medis</p>
                <p class="mt-1 font-mono text-2xl font-bold">{{ $pasien->no_rm ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        {{-- Profil --}}
        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-xl font-bold text-white shadow-lg">
                    {{ strtoupper(substr($pasien->nama, 0, 1)) }}
                </div>
                <div>
                    <p class="font-bold text-slate-800">{{ $pasien->nama }}</p>
                    <p class="text-sm text-slate-500">{{ $pasien->email }}</p>
                </div>
            </div>
            <div class="mt-6 space-y-3 text-sm">
                <div class="flex items-start gap-3"><i class="fas fa-location-dot mt-0.5 w-4 text-slate-400"></i><span class="text-slate-600">{{ $pasien->alamat ?? '-' }}</span></div>
                <div class="flex items-center gap-3"><i class="fas fa-phone w-4 text-slate-400"></i><span class="text-slate-600">{{ $pasien->no_hp ?? '-' }}</span></div>
                <div class="flex items-center gap-3"><i class="fas fa-id-card w-4 text-slate-400"></i><span class="text-slate-600">{{ $pasien->no_ktp ?? '-' }}</span></div>
            </div>
        </div>

        {{-- Riwayat --}}
        <div class="rounded-2xl border border-slate-200/70 bg-white shadow-sm xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="font-bold text-slate-800"><i class="fas fa-file-medical mr-2 text-sky-500"></i>Riwayat Pendaftaran Poli</h2>
                <span class="badge badge-ghost">{{ $riwayat->count() }} data</span>
            </div>
            @forelse ($riwayat as $r)
                <div class="flex items-center justify-between border-b border-slate-50 px-6 py-4 last:border-0">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $r->jadwalPeriksa->dokter->poli->nama_poli ?? 'Poli' }}</p>
                        <p class="text-sm text-slate-500">{{ $r->jadwalPeriksa->dokter->nama ?? '-' }} · {{ $r->keluhan }}</p>
                    </div>
                    <span class="badge badge-soft badge-info">Antrian #{{ $r->no_antrian }}</span>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-sky-50 text-2xl text-sky-400"><i class="fas fa-notes-medical"></i></div>
                    <p class="mt-4 font-semibold text-slate-700">Belum ada riwayat pendaftaran</p>
                    <p class="mt-1 text-sm text-slate-400">Riwayat pendaftaran poli Anda akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
    </div>

</x-layouts.app>

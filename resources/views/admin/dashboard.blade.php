@php
    $totalPoli = \App\Models\Poli::count();
    $totalDokter = \App\Models\User::where('role', 'dokter')->count();
    $totalPasien = \App\Models\User::where('role', 'pasien')->count();
    $totalObat = \App\Models\Obat::count();
    $pasienTerbaru = \App\Models\User::where('role', 'pasien')->latest()->take(5)->get();
    $stats = [
        ['label' => 'Total Poli', 'value' => $totalPoli, 'icon' => 'fa-hospital', 'color' => 'from-indigo-500 to-blue-500'],
        ['label' => 'Dokter', 'value' => $totalDokter, 'icon' => 'fa-user-doctor', 'color' => 'from-violet-500 to-purple-500'],
        ['label' => 'Pasien', 'value' => $totalPasien, 'icon' => 'fa-hospital-user', 'color' => 'from-amber-400 to-orange-500'],
        ['label' => 'Obat', 'value' => $totalObat, 'icon' => 'fa-pills', 'color' => 'from-emerald-400 to-teal-500'],
    ];
@endphp

<x-layouts.app title="Admin Dashboard">

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1e2d6b] via-[#2d4499] to-indigo-500 p-8 text-white shadow-xl shadow-indigo-900/20">
        <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -bottom-20 right-24 h-48 w-48 rounded-full bg-indigo-300/20 blur-2xl"></div>
        <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-indigo-200">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight">Halo, {{ auth()->user()->nama }} 👋</h1>
                <p class="mt-2 max-w-xl text-indigo-100/90">Selamat datang di panel Admin Poliklinik. Pantau data poli, dokter, pasien, dan obat dari satu tempat.</p>
            </div>
            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-4xl backdrop-blur">
                <i class="fas fa-shield-halved"></i>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $s)
            <div class="group rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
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

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        {{-- Pasien terbaru --}}
        <div class="rounded-2xl border border-slate-200/70 bg-white shadow-sm xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="font-bold text-slate-800"><i class="fas fa-clock-rotate-left mr-2 text-indigo-500"></i>Pasien Terbaru</h2>
                <span class="badge badge-ghost">{{ $totalPasien }} terdaftar</span>
            </div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-slate-500">
                            <th>Pasien</th>
                            <th>No. RM</th>
                            <th>No. HP</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pasienTerbaru as $p)
                            <tr class="hover:bg-slate-50">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-600">
                                            {{ strtoupper(substr($p->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ $p->nama }}</div>
                                            <div class="text-xs text-slate-400">{{ $p->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge-soft badge-primary">{{ $p->no_rm ?? '-' }}</span></td>
                                <td class="text-slate-600">{{ $p->no_hp ?? '-' }}</td>
                                <td class="text-slate-500">{{ $p->created_at?->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-10 text-center text-slate-400">Belum ada pasien terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Info sistem --}}
        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-slate-800"><i class="fas fa-circle-info mr-2 text-indigo-500"></i>Info Akun</h2>
            <div class="mt-5 space-y-4 text-sm">
                <div class="flex items-center justify-between"><span class="text-slate-500">Nama</span><span class="font-semibold text-slate-800">{{ auth()->user()->nama }}</span></div>
                <div class="flex items-center justify-between"><span class="text-slate-500">Email</span><span class="font-semibold text-slate-800">{{ auth()->user()->email }}</span></div>
                <div class="flex items-center justify-between"><span class="text-slate-500">Role</span><span class="badge badge-primary">Admin</span></div>
                <div class="flex items-center justify-between"><span class="text-slate-500">Status</span><span class="flex items-center gap-2 font-semibold text-emerald-600"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Online</span></div>
            </div>
        </div>
    </div>

</x-layouts.app>

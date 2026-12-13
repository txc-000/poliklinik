<x-layouts.guest title="403 - Akses Ditolak">
    <div class="card w-full max-w-[460px] rounded-2xl bg-base-100 shadow-2xl">
        <div class="card-body items-center p-[40px] text-center">
            <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-red-50 text-3xl text-red-500">
                <i class="fas fa-lock"></i>
            </div>
            <p class="mt-5 text-6xl font-extrabold tracking-tight text-[#1e2d6b]">403</p>
            <h1 class="mt-2 text-xl font-bold text-slate-800">Akses Ditolak</h1>
            <p class="mt-2 text-sm text-slate-500">
                Halaman ini hanya untuk role lain. Anda login sebagai
                <b class="text-slate-700">{{ ucfirst(auth()->user()->role ?? 'tamu') }}</b>.
            </p>
            @auth
                <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="btn-primary-gradient mt-6 no-underline">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            @endauth
        </div>
    </div>
</x-layouts.guest>

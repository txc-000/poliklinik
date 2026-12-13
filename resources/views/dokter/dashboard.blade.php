<x-layouts.app title="Dokter Dashboard">
    <h1 class="ml-4 text-2xl font-bold text-[#1e2d6b]">Halo Selamat Datang Dokter</h1>
    <p class="ml-4 mt-2 text-slate-500">Anda login sebagai <b>{{ auth()->user()->nama }}</b> ({{ auth()->user()->email }}).</p>
</x-layouts.app>

@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-indigo-900 via-blue-900 to-indigo-800 text-white">

        {{-- Bagian Hero --}}
        <div class="container mx-auto max-w-7xl px-6 md:px-12 py-16 flex flex-col md:flex-row items-center justify-between">

            {{-- Kiri: Headline --}}
            <div class="max-w-xl space-y-6">
                <span class="bg-blue-600 text-sm px-4 py-1 rounded-full">✨ Portal Resmi Beasiswa 2025</span>
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight">
                    Raih Masa Depan <br>
                    <span class="text-cyan-400">Gemilang</span> dengan <br>
                    Beasiswa
                </h1>
                <p class="text-indigo-200 text-lg">
                    Akses mudah dan cepat untuk mendaftar berbagai program beasiswa.
                    Wujudkan impian pendidikanmu tanpa kendala finansial.
                </p>
            </div>

            {{-- Kanan: Form Login --}}
            <div
                class="bg-white/10 border border-white/20 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-md mt-10 md:mt-0">

                <div class="flex justify-center mb-6">
                    <div class="bg-blue-600 p-3 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 14l6.16-3.422A12.083 12.083 0 0118 20.944M12 14L5.84 10.578A12.083 12.083 0 006 20.944" />
                        </svg>
                    </div>
                </div>

                <h2 class="text-2xl font-bold text-center mb-6">Akses Portal Beasiswa</h2>

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('beasiswa.cekNim') }}" method="POST">
                    @csrf
                    <label class="block text-left text-gray-200 font-semibold mb-2">Nomor Induk Mahasiswa (NIM)</label>
                    <input type="text" name="nim" placeholder="Contoh: 21012345"
                        class="w-full bg-white/20 text-white placeholder-gray-300 rounded-lg px-3 py-3 mb-4
                           border border-white/30 backdrop-blur-sm
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        required>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:opacity-90 
                           text-white font-semibold py-3 rounded-lg shadow-lg transition">
                        Masuk ke Portal →
                    </button>
                </form>

                <div class="flex justify-center gap-4 mt-4 text-green-400 text-sm">
                    <span>✔ Aman</span>
                    <span>✔ Terenkripsi</span>
                    <span>✔ Terpercaya</span>
                </div>
            </div>
        </div>

        {{-- Bagian Statistik --}}
        <div class="container mx-auto max-w-6xl px-6 md:px-12 py-12 grid grid-cols-1 md:grid-cols-3 text-center gap-8">
            <div>
                <h3 class="text-4xl font-bold text-cyan-400">500+</h3>
                <p class="text-indigo-200">Penerima Beasiswa</p>
            </div>
            <div>
                <h3 class="text-4xl font-bold text-cyan-400">2+</h3>
                <p class="text-indigo-200">Program Tersedia</p>
            </div>
            <div>
                <h3 class="text-4xl font-bold text-cyan-400">95%</h3>
                <p class="text-indigo-200">Tingkat Kepuasan</p>
            </div>
        </div>

        {{-- Bagian Fitur --}}
        <div class="container mx-auto max-w-6xl px-6 md:px-12 grid grid-cols-1 md:grid-cols-3 gap-6 pb-16">
            <div class="bg-slate-900 p-6 rounded-2xl shadow-lg">
                <h4 class="text-xl font-bold mb-2">Beasiswa Akademik</h4>
                <p class="text-indigo-200">Penghargaan untuk mahasiswa berprestasi dengan IPK tinggi</p>
            </div>
            <div class="bg-slate-900 p-6 rounded-2xl shadow-lg">
                <h4 class="text-xl font-bold mb-2">Beasiswa Non Akademik</h4>
                <p class="text-indigo-200">Untuk mahasiswa dengan pencapaian non-akademik luar biasa</p>
            </div>
            <div class="bg-slate-900 p-6 rounded-2xl shadow-lg">
                <h4 class="text-xl font-bold mb-2">Beasiswa Bantuan</h4>
                <p class="text-indigo-200">Dukungan finansial untuk mahasiswa yang membutuhkan</p>
            </div>
        </div>
    </div>
@endsection

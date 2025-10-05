@extends('layouts.app')

@section('content')
    <div
        class="min-h-screen bg-gradient-to-r from-indigo-900 via-blue-900 to-indigo-800 flex items-center justify-center px-4">

        <div class="max-w-3xl w-full bg-white rounded-2xl shadow-2xl p-8">
            <div class="grid grid-cols-2 border rounded-lg overflow-hidden mb-6">
                <a href="{{ route('beasiswa.form', $mhs->id) }}"
                    class="text-center transition 
                    {{ request()->routeIs('beasiswa.form')
                        ? 'bg-gradient-to-r from-blue-500 to-indigo-600 hover:opacity-90 text-white font-semibold py-3 shadow-lg'
                        : 'bg-white text-gray-800 font-semibold py-3 hover:bg-gray-100' }}">
                    Daftar
                </a>

                <a href="{{ route('beasiswa.hasil', $mhs->id) }}"
                    class="text-center transition 
                    {{ request()->routeIs('beasiswa.hasil')
                        ? 'bg-gradient-to-r from-blue-500 to-indigo-600 hover:opacity-90 text-white font-semibold py-3 shadow-lg'
                        : 'bg-white text-gray-800 font-semibold py-3 hover:bg-gray-100' }}">
                    Hasil
                </a>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Hasil Pendaftaran Beasiswa</h2>

            <!-- Data Mahasiswa -->
            <div class="space-y-4 mb-6">
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Nama</label>
                    <div class="w-full border rounded-lg px-3 py-2 bg-gray-50">{{ $mhs->nama }}</div>
                </div>
                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Email</label>
                    <div class="w-full border rounded-lg px-3 py-2 bg-gray-50">{{ $mhs->email }}</div>
                </div>
                <!-- No HP  -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700">No. HP</label>
                    <div class="w-full border rounded-lg px-3 py-2 bg-gray-50">{{ $mhs->hp }}</div>
                </div>
                <!-- Semester -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Semester</label>
                    <div class="w-full border rounded-lg px-3 py-2 bg-gray-50">Semester {{ $mhs->semester }}</div>
                </div>
                <!-- IPK -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700">IPK</label>
                    <div class="w-full border rounded-lg px-3 py-2 bg-gray-100">{{ $mhs->ipk }}</div>
                </div>
            </div>

            <!-- Data Pendaftaran -->
            <h3 class="text-lg font-semibold mb-4">Status Pendaftaran</h3>
            @forelse($pendaftaran as $p)
                <div class="bg-gray-50 border rounded-lg p-4 mb-4 shadow-sm space-y-2">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Jenis Beasiswa</label>
                        <div class="w-full border rounded-lg px-3 py-2 bg-gray-50">
                            {{ $p->jenis_beasiswa ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Berkas</label>
                        <div class="w-full border rounded-lg px-3 py-2 bg-gray-50">
                            @if ($p->berkas)
                                <a href="{{ asset('storage/' . $p->berkas) }}"
                                    class="text-blue-600 hover:underline font-medium" target="_blank"
                                    rel="noopener noreferrer">
                                    📄 Lihat Berkas
                                </a>
                            @else
                                <span>-</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Status Ajuan</label>
                        <div class="w-full px-3 py-2">
                            <span
                                class="px-3 py-1 rounded-full text-white text-sm font-medium
                                {{ $p->status_ajuan == 'belum diverifikasi' ? 'bg-yellow-500' : 'bg-green-600' }}">
                                {{ ucfirst($p->status_ajuan) }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-600">Belum ada pendaftaran beasiswa.</p>
            @endforelse

            <!-- Tombol Kembali -->
            <a href="{{ url('/') }}"
                class="mt-6 w-full block text-center bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg shadow">
                Kembali
            </a>
        </div>
    </div>
@endsection

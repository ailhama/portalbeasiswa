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

            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Form Pendaftaran Beasiswa</h2>

            <form action="{{ route('beasiswa.daftar', $mhs->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $mhs->nama) }}"
                        class="w-full border rounded-lg px-3 py-2 bg-gray-50 focus:ring focus:ring-indigo-300" required>
                </div>

                <!-- Email -->
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', $mhs->email) }}"
                        class="w-full border rounded-lg px-3 py-2 bg-gray-50 focus:ring focus:ring-indigo-300" required>
                </div>

                <!-- No HP -->
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">No HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $mhs->hp) }}"
                        class="w-full border rounded-lg px-3 py-2 bg-gray-50 focus:ring focus:ring-indigo-300" required>
                </div>

                <!-- Semester -->
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Semester</label>
                    <select name="semester" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300"
                        required>
                        <option value="">-- Pilih Semester --</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}"
                                {{ old('semester', $mhs->semester) == $i ? 'selected' : '' }}>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- IPK -->
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">IPK</label>
                    <input type="text" value="{{ $mhs->ipk }}"
                        class="w-full border rounded-lg px-3 py-2 bg-gray-100 focus:ring focus:ring-indigo-300" readonly>
                </div>

                <!-- Pilih Beasiswa -->
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Pilih Beasiswa</label>
                    <select name="jenis_beasiswa"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300"
                        {{ $mhs->ipk < 3 ? 'disabled' : '' }} required>
                        <option value="">-- Pilih --</option>
                        <option value="Akademik" {{ old('jenis_beasiswa') == 'Akademik' ? 'selected' : '' }}>Beasiswa
                            Akademik</option>
                        <option value="Non Akademik" {{ old('jenis_beasiswa') == 'Non Akademik' ? 'selected' : '' }}>
                            Beasiswa Non Akademik</option>
                    </select>
                </div>

                <!-- Upload Berkas -->
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Upload Berkas</label>
                    <input type="file" name="berkas"
                        class="w-full border rounded-lg px-3 py-2 bg-gray-50 focus:ring focus:ring-indigo-300"
                        {{ $mhs->ipk < 3 ? 'disabled' : '' }} required>
                </div>

                <!-- Pesan IPK rendah -->
                @if ($mhs->ipk < 3)
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                        IPK Anda <b>{{ $mhs->ipk }}</b> kurang dari 3. Tidak memenuhi syarat untuk mendaftar beasiswa.
                    </div>
                @endif

                <!-- Tombol Daftar -->
                <button type="submit"
                    class="w-full {{ $mhs->ipk < 3 ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700' }} text-white font-semibold py-2 px-4 rounded-lg shadow"
                    {{ $mhs->ipk < 3 ? 'disabled' : '' }}>
                    Daftar Beasiswa
                </button>

                <!-- Tombol Kembali -->
                <a href="{{ url('/') }}"
                    class="w-full block mt-2 text-center bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg shadow">
                    Kembali
                </a>
            </form>
        </div>
    </div>
@endsection

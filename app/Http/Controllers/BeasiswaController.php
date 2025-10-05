<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Pendaftaran;

class BeasiswaController extends Controller
{
    // Landing page
    public function index()
    {
        return view('beasiswa.portal');
    }

    // Cek NIM
    public function cekNim(Request $request)
    {
        $request->validate(['nim' => 'required']);
        $mhs = Mahasiswa::where('nim', $request->nim)->first();

        if (!$mhs) {
            return back()->with('error', 'NIM tidak terdaftar');
        }

        return redirect()->route('beasiswa.form', $mhs->id);
    }

    // Form pendaftaran
    public function form($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        return view('beasiswa.form', compact('mhs'));
    }

    // Simpan
    public function daftar(Request $request, $id)
    {
        $mhs = Mahasiswa::findOrFail($id);

        // update data mahasiswa sesuai inputan form
        $mhs->update([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'hp'       => $request->no_hp,
            'semester' => $request->semester,
        ]);

        $data = new Pendaftaran();
        $data->mahasiswa_id = $mhs->id;
        $data->jenis_beasiswa = $mhs->ipk >= 3 ? $request->jenis_beasiswa : null;

        if ($request->hasFile('berkas') && $mhs->ipk >= 3) {
            $file = $request->file('berkas')->store('berkas', 'public');
            $data->berkas = $file;
        }

        $data->status_ajuan = 'belum diverifikasi';
        $data->save();

        return redirect()->route('beasiswa.hasil', $mhs->id);
    }

    // View hasil
    public function hasil($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $pendaftaran = Pendaftaran::where('mahasiswa_id', $mhs->id)->get();
        return view('beasiswa.hasil', compact('mhs', 'pendaftaran'));
    }
}

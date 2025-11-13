<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /**
     * Tampilkan daftar poli untuk dipilih pasien
     */
    public function pilihPoli()
    {
        $polis = Poli::all();
        return view('pasien.periksa.pilih_poli', compact('polis'));
    }

    /**
     * Tampilkan daftar dokter berdasarkan poli yang dipilih
     */
    public function daftarDokter(Poli $poli)
    {
        // relasi 'dokters' berasal dari model Poli
        $dokters = $poli->dokters;
        return view('pasien.periksa.daftar_dokter', compact('poli', 'dokters'));
    }
}

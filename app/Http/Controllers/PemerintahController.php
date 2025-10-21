<?php

namespace App\Http\Controllers;
use App\CPU\Helpers;
use App\Models\Structur;
use App\Models\Config;
use Illuminate\Http\Request;

class PemerintahController extends Controller
{
    //
    public function index(){
        $data['title'] = 'Struktur Pemerintah';
        $data['lurah'] = Structur::where('jabatan', 'lurah')->first();
        $data['sekretaris'] = Structur::where('jabatan', 'Sekretaris Kelurahan')->first();
        $data['seksi_pemerintahan'] = Structur::where('jabatan', 'Kepala Seksi Pembangunan')->first();
        $data['seksi_ekonomi'] = Structur::where('jabatan', 'Kepala Seksi Pemberdayaan Masyarakat dan Ekonomi')->first();
        $data['seksi_agama'] = Structur::where('jabatan', 'Kepala Seksi Agama, Sosial Dan Budaya')->first();
        $data['seksi_persuratan'] = Structur::where('jabatan', 'Pengadministrasi Persuratan')->first();
        $data['seksi_peng_pemerintahan'] = Structur::where('jabatan', 'Pengadministrasi Pemerintahan')->first();
        $data['seksi_masyarakat'] = Structur::where('jabatan', 'Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan')->first();
        $data['pengelola_agama'] = Structur::where('jabatan', 'Pengelola Urusan Agama')->first();
        $data['pengelola_keuangan'] = Structur::where('jabatan', 'Pengadministrasi Keuangan')->first();
// dd($data);
        return view('base.struktur-pemerintah', $data);
    }
}

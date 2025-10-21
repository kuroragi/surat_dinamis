<?php

namespace App\Http\Controllers;
use App\CPU\Helpers;
use App\Models\Config;
use Illuminate\Http\Request;

class DataKelurahanController extends Controller
{
    //
    public $wilayahAdminstratif;

    public function dataWilayahAdministratif(Request $request)
    {
        $data['title'] = 'Data Wilayah Administratif';
        $data['active'] = 'wilayah';
        $data['wilayah'] = Helpers::get_settings('wilayah_administrasi');
        $data['wilayahAdminstratif'] = $this->wilayahAdminstratif;
        return view('base.struktur-wilayah-adm', $data);
    }

    public function dataAgama(Request $request)
    {
        $data['title'] = 'Data Agama';
        $data['active'] = 'agama';
        $data['agama'] = Helpers::get_settings('agama');
        return view('base.data-agama', $data);
    }

    public function dataJenisKelamin(Request $request)
    {
        $data['title'] = 'Data Jenis Kelamin';
        $data['active'] = 'kelamin';
        $data['kelamin'] = Helpers::get_settings('kelamin');
        return view('base.data-jk', $data);
    }

    public function DataPenduduk(Request $request)
    {
        $data['title'] = 'Data Kependudukan';
        $data['active'] = 'penduduk';
        $data['kependudukan'] = Helpers::get_settings('kependudukan');
        return view('base.data-penduduk', $data);
    }
    public function dataPekerjaan(Request $request)
    {
        $data['title'] = 'Data Pekerja';
        $data['active'] = 'pekerjaan';
        $data['pekerjaan'] = Helpers::get_settings('pekerjaan');
        return view('base.data-pekerja', $data);
    }

    public function dataWargaNegara(Request $request)
    {
        $data['title'] = 'Data Sarana Kesehatan';
        $data['active'] = 'negara';
        $data['negara'] = Helpers::get_settings('negara');
        return view('base.data-warga-negara', $data);
    }

    public function dataKK(Request $request)
    {
        $data['title'] = 'Data Sarana Pendidikan';
        $data['active'] = 'penduduk';
        $data['kependudukan'] = Helpers::get_settings('kependudukan');
        return view('base.data-kk', $data);
    }

    public function bukuProfilKelurahan(Request $request)
    {
        $data['title'] = 'Buku Profil Kelurahan';
        $data['active'] = 'buku-profil';
        $data['buku'] = Helpers::get_settings('buku_profil');
        return view('base.buku-profil', $data);
    }

    public function bukuPedomanStatistik(Request $request)
    {
        $data['title'] = 'Buku Pedoman Statistik';
        $data['active'] = 'buku-pedoman';
        $data['buku'] = Helpers::get_settings('buku_pedoman');
        return view('base.buku-pedoman', $data);
    }

    public function metadata(Request $request)
    {
        $data['title'] = 'Metadata';
        $data['active'] = 'metadata';
        $data['buku'] = Helpers::get_settings('metadata');
        return view('base.metadata', $data);
    }
}

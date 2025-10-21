<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataKependudukanController extends Controller
{
    public function index()
    {
        $data['title'] = 'Data Kependudukan Dalam KK';
        $data['active'] = 'penduduk';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.penduduk.index', $data);
    }

    public function pekerjaan()
    {
        $data['title'] = 'Data Pekerjaan';
        $data['active'] = 'pekerjaan';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.pekerjaan.index', $data);
    }

    public function agama()
    {
        $data['title'] = 'Data Agama';
        $data['active'] = 'agama';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.agama.index', $data);
    }

    public function kelamin()
    {
        $data['title'] = 'Data Jenis Kelamin';
        $data['active'] = 'kelamin';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.kelamin.index', $data);
    }

    public function negara()
    {
        $data['title'] = 'Data Warga Negara';
        $data['active'] = 'negara';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.negara.index', $data);
    }

    public function rtrw()
    {
        $data['title'] = 'RT / RW';
        $data['active'] = 'rtrw';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.rtrw.index', $data);
    }

    public function lpmk()
    {
        $data['title'] = 'Lembaga Pemberdaya Masyarakat Kelurahan (LPMK)';
        $data['active'] = 'lpmk';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.lpmk.index', $data);
    }
    public function fkk()
    {
        $data['title'] = 'Forum Kesehatan Keluarga (FKK)';
        $data['active'] = 'fkk';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.fkk.index', $data);
    }
    public function pkk()
    {
        $data['title'] = 'Pembina Kesejahteraan Keluarga (PKK)';
        $data['active'] = 'pkk';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.pkk.index', $data);
    }
    public function jppa()
    {
        $data['title'] = 'Jaringan Perlindungan Perempuan & Anak (JPPA)';
        $data['active'] = 'jppa';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.jppa.index', $data);
    }
    public function taruna()
    {
        $data['title'] = 'Karang Taruna';
        $data['active'] = 'taruna';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.taruna.index', $data);
    }
    public function bkm()
    {
        $data['title'] = 'Badan Keswadayaan Masyarakat (BKM)';
        $data['active'] = 'bkm';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.bkm.index', $data);
    }
    public function ppl()
    {
        $data['title'] = 'Paguyuban Pengurusan Lansia (PPL)';
        $data['active'] = 'ppl';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.ppl.index', $data);
    }
    public function ksb()
    {
        $data['title'] = 'Kelompok Siaga Bencana (KSB)';
        $data['active'] = 'ksb';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.ksb.index', $data);
    }
    public function posbindu()
    {
        $data['title'] = 'Pos Pembina Terpadu (POSBINDU)';
        $data['active'] = 'posbindu';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.posbindu.index', $data);
    }
    public function sps()
    {
        $data['title'] = 'Satgas Penanganan Stunting (SPS)';
        $data['active'] = 'sps';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.sps.index', $data);
    }
    public function fpp()
    {
        $data['title'] = 'Forum Pos PAUD (FPP)';
        $data['active'] = 'fpp';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.fpp.index', $data);
    }
    public function bsk()
    {
        $data['title'] = 'Bank Sampah Kelurahan (BSK)';
        $data['active'] = 'bsk';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.bsk.index', $data);
    }
    public function posyandu()
    {
        $data['title'] = 'POSYANDU';
        $data['active'] = 'posyandu';

        // $data['wilayah'] = Config::where('type', 'wilayah_administrasi')->first();

        return view('admin.inside.posyandu.index', $data);
    }
}

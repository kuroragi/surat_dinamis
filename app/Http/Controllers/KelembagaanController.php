<?php

namespace App\Http\Controllers;

use App\CPU\Helpers;
use App\Models\Config;
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KelembagaanController extends Controller
{
    //
    public function RtRw(Request $request)
    {
        $data['title'] = 'RT RW';
        $data['active'] = 'RT RW';
        $data['rtrw'] = Helpers::get_settings('rtrw');
        $data['gallery'] = Kegiatan::where('category', 'rt/rw')->OrderBy('created_at', 'desc')->get();
        
        return view('base.rtrw', $data);
    }

    public function lpmk(Request $request)
    {
        $data['title'] = 'LPMK';
        $data['active'] = 'LPMK';
        $data['lpmk'] = Helpers::get_settings('lpmk');
        return view('base.lpmk', $data);
    }

    public function fkk(Request $request)
    {
        $data['title'] = 'FKK';
        $data['active'] = 'FKK';
        $data['fkk'] = Helpers::get_settings('fkk');
        return view('base.fkk', $data);
    }

    public function pkk(Request $request)
    {
        $data['title'] = 'pkk';
        $data['active'] = 'pkk';
        $data['pkk'] = Helpers::get_settings('pkk');
        return view('base.pkk', $data);
    }

    public function taruna(Request $request)
    {
        $data['title'] = 'Karang Taruna';
        $data['active'] = 'Karang Taruna';
        $data['taruna'] = Helpers::get_settings('taruna');
        return view('base.taruna', $data);
    }

    public function bkm(Request $request)
    {
        $data['title'] = 'bkm';
        $data['active'] = 'bkm';
        $data['bkm'] = Helpers::get_settings('bkm');
        return view('base.bkm', $data);
    }

    public function jppa(Request $request)
    {
        $data['title'] = 'jppa';
        $data['active'] = 'jppa';
        $data['jppa'] = Helpers::get_settings('jppa');
        return view('base.jppa', $data);
    }

    public function ppl(Request $request)
    {
        $data['title'] = 'ppl';
        $data['active'] = 'ppl';
        $data['ppl'] = Helpers::get_settings('ppl');
        return view('base.ppl', $data);
    }

    public function ksb(Request $request)
    {
        $data['title'] = 'ksb';
        $data['active'] = 'ksb';
        $data['ksb'] = Helpers::get_settings('ksb');
        return view('base.ksb', $data);
    }

    public function posbindu(Request $request)
    {
        $data['title'] = 'posbindu';
        $data['active'] = 'posbindu';
        $data['posbindu'] = Helpers::get_settings('posbindu');
        return view('base.posbindu', $data);
    }

    public function sps(Request $request)
    {
        $data['title'] = 'sps';
        $data['active'] = 'sps';
        $data['sps'] = Helpers::get_settings('sps');
        return view('base.sps', $data);
    }

    public function fpp(Request $request)
    {
        $data['title'] = 'fpp';
        $data['active'] = 'fpp';
        $data['fpp'] = Helpers::get_settings('fpp');
        return view('base.fpp', $data);
    }

    public function bsk(Request $request)
    {
        $data['title'] = 'bsk';
        $data['active'] = 'bsk';
        $data['bsk'] = Helpers::get_settings('bsk');
        return view('base.bsk', $data);
    }

    public function posyandu(Request $request)
    {
        $data['title'] = 'posyandu';
        $data['active'] = 'posyandu';
        $data['posyandu'] = Helpers::get_settings('posyandu');
        return view('base.posyandu', $data);
    }
    
}

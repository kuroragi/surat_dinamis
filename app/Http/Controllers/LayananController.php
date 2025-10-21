<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index(){
        $data['title'] = 'Layanan Kelurahan';
        $data['active'] = 'layanan';

        return view('base.layanan', $data);
    }

    public function status_pengajuan(){
        $data['title'] = 'Check Status Pengajuan';
        $data['active'] = 'status_pengajuan';

        return view('base.layanan_status', $data);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporController extends Controller
{
    public function index(){
        $data['title'] = 'Laporan & Pengaduan';
        $data['active'] = 'lapor';

        return view('base.lapor', $data);
    }
}

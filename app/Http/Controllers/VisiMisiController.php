<?php

namespace App\Http\Controllers;
use App\CPU\Helpers;
use App\Models\Config;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    //
    public function visiMisi(Request $request)
    {
        $data['title'] = 'Visi Misi';
        $data['visi'] = Helpers::get_settings('visi');
        $data['misi'] = Helpers::get_settings('misi');
        $data['image'] = Helpers::get_settings('image_visi');
        $visiMisi = config::orderBy('id', 'DESC')->get();
        $data['visiMisi'] = $visiMisi;
        return view('base.visi-misi', $data);
    }
}

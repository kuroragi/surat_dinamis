<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index(){
        $data['title'] = 'Dokumentasi Kegiatan Kelurahan';
        $data['active'] = 'kegiatan';

        $check = Kegiatan::all();
        if(count($check) == 0){
            Kegiatan::create([
                'name' => 'Judul Berita',
                'image' => 'assets/images/no_img.png',
                'description' => 'Deskripsi berita',
                'created_by' => 'System Default',
                'category' => 'umum',
            ]);
        }

        return view('admin.inside.kegiatan.index', $data);
    }
}

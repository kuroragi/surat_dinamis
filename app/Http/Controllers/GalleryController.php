<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Http\Controllers\Controller;

class GalleryController extends Controller
{
    //
    public function GalleryKegiatan(Request $request)
    {
    
        $data['title'] = 'Gallery';
        $data['active'] = 'gallery';
        $data['gallery'] = kegiatan::orderBy('id', 'DESC')->get();
        return view('base.gallery', $data);
    }
}

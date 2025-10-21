<?php

namespace App\Http\Controllers;

use App\CPU\Helpers;
use App\Models\Config;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SejarahWilayahController extends Controller
{
    //
    public function SejarahWilayah(Request $request)
    {
        $data['title'] = 'Sejarah Kelurahan';
        $data['active'] = 'sejarah';
        $data['name'] = Helpers::get_settings('title_sejarah');
        $data['description'] = Helpers::get_settings('description_sejarah');
        $data['image'] = Helpers::get_settings('image_sejarah');

        if(!$data['name']){
            $title = new Config();
            $title->type = 'title_sejarah';
            $title->value = 'Judul Sejarah';
            $title->save();

            $data['name'] = Helpers::get_settings('title_sejarah');
        }
        
        if(!$data['description']){
            $title = new Config();
            $title->type = 'description_sejarah';
            $title->value = 'deskripsi Sejarah';
            $title->save();

            $data['description'] = Helpers::get_settings('description_sejarah');
        }
        
        if(!$data['image']){
            $title = new Config();
            $title->type = 'image_sejarah';
            $title->value = 'assets/image/no_image.jpg';
            $title->save();

            $data['image'] = Helpers::get_settings('image_sejarah');
        }
        return view('base.sejarah', $data);
    }
}

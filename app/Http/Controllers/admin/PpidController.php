<?php

namespace App\Http\Controllers\admin;

use App\Models\Ppid;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PpidController extends Controller
{

    public function index(){
        $data['title'] = 'Penjabat Pengelola Informasi dan Dokumnetasi';
        $data['active'] = 'ppid';

        $check = Ppid::all();
        if(count($check) == 0){
            Ppid::create([
                'judul' => 'Judul ppid',
                'link' => 'System Default',
            ]);
        }
        return view('admin.inside.ppid.index', $data);
    }
}

<?php

namespace App\Http\Controllers;

use App\CPU\Helpers;
use App\Models\Config;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class ProfileWilayahController extends Controller
{
    public function ProfileWilayah(Request $request)
    {
        $data['title'] = 'Profil Wilayah Kelurahan';
        $data['active'] = 'profil';
        $data['name'] = Helpers::get_settings('title_profile');
        $data['description'] = Helpers::get_settings('description_profile');
        $data['image'] = Helpers::get_settings('image_profile');
        $profileWilayah = config::orderBy('id', 'DESC')->get();
        $data['profileWilayah'] = $profileWilayah;
        return view('base.profile-wilayah', $data);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Ppid;
use Illuminate\Http\Request;

class LinkppidController extends Controller
{
    public function ppid(Request $request)
    {

        $data['title'] = 'PPID';
        // $data['listPpid'] = Ppid::orderBy('id', 'DESC')->get();
        $data['active'] = 'ppid';

        return view('base.ppid', $data);
    }

    public function detailPpid(Request $request, $id)
    {

        $listdetailPpid = Ppid::find($id);
        $data['title'] = 'Detail ppid';
        $data['listdetailPpid'] = $listdetailPpid;
        $data['listPpid'] = Ppid::take(4)->get();
        // $data['listdetailPpid'] = Ppid::orderBy('id', 'DESC')->get();
        return view('base.detail-ppid', $data);
    }
}

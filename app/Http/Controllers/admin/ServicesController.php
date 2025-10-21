<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use App\Models\Service;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index()
    {
        $data['title'] = 'Layanan';
        $data['active'] = 'services';

        $check = Service::all();
        if(count($check) == 0){
            Service::create([
                'name' => 'Judul Berita',
                'icon' => null,
                'description' => 'Deskripsi berita',
                'detail' => '<p>BERIKUT CONTOH DETAIL BERITA: </p><p>1. FORMULIR F-101, </p><p>2. KTP ORANGTUA &amp; KARTU KELUARGA, </p><p>3. SURAT LAHIR DARI BIDAN/RUMAH SAKIT, </p><p>4. BUKU NIKAH. </p><p>Untuk pendaftaran pembuatan 3 in 1 harap mendaftar dahulu dengan SMS. </p><p>ANTRI#AKTA LAHIR#NIK#JUMLAH BERKAS#TANGGAL </p><p>Contoh: ANTRI#AKTA LAHIR#3205441455862#1#20-01-2022 Kirim ke 0815-555-6154</p><p> </p><p> </p><p> </p><p> </p><p> </p><p> </p><p> </p><p> </p><p> </p><p> </p>',
                'is_active' => 1,
            ]);
        }

        return view('admin.inside.services.index', $data);
    }

    public function generateSurat($id){
        $surat = PengajuanSurat::find($id);

        $data = json_decode($surat['data']);

        $format = [];

        foreach($data as $d){
            $val = $d->value;

            if(DateTime::createFromFormat('Y-m-d', $val) !== false){
                $val = Carbon::parse($val)->format('d-m-Y');
            }else{
                $val = ucwords($val);
            }

            $format[$d->name] = $val;
        }

        $nameSurat = $surat['surat']['name'];

        if(str_contains($nameSurat, 'belum menikah')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/belum_menikah.docx'));
            $templateProcessor->setValues($format);

            $name = 'BelumMenikah_'.$format['nik'].'_'.date('YmdHi');

        }elseif(str_contains($nameSurat, 'keterangan meninggal')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/keterangan_meninggal.docx'));
            $templateProcessor->setValues($format);

            $name = 'KeteranganMeninggal'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'kelakuan baik')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/kelakuan_baik.docx'));
            $templateProcessor->setValues($format);

            $name = 'kelakuanBaik'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'keterangan kejandaan')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/keterangan_kejandaan.docx'));
            $templateProcessor->setValues($format);

            $name = 'keteranganKejandaan'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'Surat Keterangan Penghasilan')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/keterangan_penghasilan.docx'));
            $templateProcessor->setValues($format);

            $name = 'keteranganPenghasilan'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'Surat Keterangan Tidak Mampu')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/surat_keterangan_tidak_mampu.docx'));
            $templateProcessor->setValues($format);

            $name = 'keteranganTidakMampu'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'Surat Keterangan Belum Pernah Menikah')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/surat_keterangan_belum_pernah_menikah.docx'));
            $templateProcessor->setValues($format);

            $name = 'keteranganBelumMenikah'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'Surat Keterangan Domisili')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/surat_keterangan_domisili.docx'));
            $templateProcessor->setValues($format);

            $name = 'keteranganDomisili'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'Surat Keterangan Janda/Duda')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/keterangan_janda_menikah.docx'));
            $templateProcessor->setValues($format);

            $name = 'keteranganJandaDuda'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'Surat Rekomendasi Bedah Rumah')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/rekomendasi_bedah_rumah.docx'));
            $templateProcessor->setValues($format);

            $name = 'rekomendasiBedahRumah'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'Surat Keterangan Ke Capil')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/keterangan_capil.docx'));
            $templateProcessor->setValues($format);

            $name = 'keteranganCapil'.$format['nik'].'_'.date('YmdHi');
        }elseif(str_contains($nameSurat, 'Surat Keterangan Pengantar Menikah (NA 1)')){

            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(public_path('/template/keterangan_pengantar_menikah.docx'));
            $templateProcessor->setValues($format);

            $name = 'keteranganCapil'.$format['nik'].'_'.date('YmdHi');
        }else{
            dd('Template surat tidak ditemukan, silahkan hubungi admin.');

        }

        header('Content-Disposition: attachment; filename='.$name.'.docx');

        $templateProcessor->saveAs(public_path('storage/generated/'.$name.'.docx'));

        return response()->file(public_path('storage/generated/'.$name.'.docx'));
    }

    public function surat()
    {
        $data['title'] = 'Pengajuan Surat';
        $data['active'] = 'surat_in';

        return view('admin.inside.services.surat', $data);
    }

    public function detailSurat($id)
    {
        $data['title'] = 'Detail Pengajuan Surat';
        $data['active'] = 'surat_in';
        $data['id'] = $id;

        return view('admin.inside.services.surat_detail', $data);
    }

    public function report()
    {
        $data['title'] = 'Laporan & Pengaduan';
        $data['active'] = 'report';
        return view('admin.inside.report.index', $data);
    }

    public function update($id){
        $data['title'] = 'Ubah Layanan';
        $data['active'] = 'services';
        $data['data'] = Service::find($id);
        return view('admin.inside.services.update', $data);
    }

    public function save(Request $request){
        $service = Service::find($request['id']);
        if($service){
            $service->name = $request->name;
            $service->description = $request->description;
            $service->icon = $request->icon;
            $service->detail = str_replace("\r\n"," ",$request['detail']);
            $service->save();

            session()->flash('message', 'Layanan berhasil di ubah.');
        }

        return redirect()->route('services.index');
    }
}

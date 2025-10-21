<?php

namespace App\Http\Livewire\Base;

use App\CPU\Helpers;
use App\Models\Attribute;
use App\Models\PengajuanSurat;
use App\Models\Service;
use App\Models\Surat;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class LayananPublik extends Component
{
    use WithFileUploads;

    public $listeners = ['save', 'update', 'delete', 'updateStatus','updateSurat', 'refreshSurat' => 'refresh'];

    public $type;
    public $service;
    public $step;

    public $nik;
    public $keperluan;
    public $phone;
    public $foto_kk;
    public $foto_pbb;
    public $foto_pengantar_rt;
    public $form = [];

    public $serviceName;
    public $title;

    public $role = [];
    public $message = [];

    public $errorFileds = [];

    public $notif = "Pengajuan surat berhasil, simpan kode pengajuan di atas untuk pengecekan status pengajuan!";

    public function render()
    {
        $this->form = [];
        $this->errorFileds = [];
        $this->role = [];
        $this->message = [];
        // $this->resetErrorBag();
        $this->title = null;

        if ($this->type == '') {
            $this->step = 'Pilih tipe Layanan yang ingin diajukan';
            $this->serviceName = null;
        } else {
            $this->step = 'Lengkapi data yang dibutuhkan untuk pengajuan';
            $service = Surat::with('attribute')->find($this->type);

            $this->title = $service['name'];

            $this->form = Attribute::where('surat_id', $this->type)->orderBy('urutan')->get();

            foreach ($this->form as $f) {
                if ($f['is_required'] == 1) {
                    $this->role += [$f['name'] => 'required'];
                    $this->message += [$f['name'] . '.required' => 'Masukan ' . $f['label']];
                }
            }

            $this->serviceName = $service['name'];
        }
        $this->service = Surat::where('is_active', 1)->get();
        return view('livewire.base.layanan-publik');
    }

    public function check($code)
    {
        $check = PengajuanSurat::where('kode', $code)->first();

        if ($check) {
            $code = $this->generateCode();

            $this->check($code);
        } else {
            return $code;
        }
    }

    public function generateCode()
    {
        $code = Helpers::ggenerateCode() . date('YmdHi');

        return $code;
    }

    public function save($data)
    {
        $dataFormatArray = [];

        foreach ($data as $item) {
            $dataFormatArray[$item['name']] = $item['value'];
        }

        $validator = Validator::make($dataFormatArray, $this->role, $this->message);

        if ($validator->fails()) {
            $error = $validator->errors()->messages();
            foreach ($error as $k => $e) {
                $this->addError($k, $e[0]);
            }

            return session()->flash('fail', $error);
        }

        $code = $this->generateCode();

        $check = $this->check($code);

        $simpan = new PengajuanSurat();
        $simpan->surat_id = $this->type;
        $simpan->data = json_encode($data);
        $simpan->status = 'menunggu';
        $simpan->kode = $check;
        $simpan->save();


        $this->resetInput();
        $this->emit('finishSurat', $check, $this->notif);
        $this->emit('refresh');
    }

    public function resetInput()
    {
        $this->form = [];
        $this->errorFileds = [];
        $this->role = [];
        $this->message = [];
        $this->title = null;
        $this->type = null;
    }
}

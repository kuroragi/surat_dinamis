<?php

namespace App\Http\Livewire\Base;

use App\Models\PengajuanSurat;
use Livewire\Component;

class LayananStatus extends Component
{
    public $listeners = ['check'];
    public $kode;

    public $pengajuan;
    public $data;
    public $title;
    public $status;

    public function render()
    {
        return view('livewire.base.layanan-status');
    }

    public function mount(){

    }

    public function resetInput(){
        $this->pengajuan;
        $this->data;
        $this->title;
        $this->status;
    }

    public function check(){
        $this->resetInput();

        $pengajuan = PengajuanSurat::where('kode', $this->kode)->first();

        if($pengajuan){
            $this->title = $pengajuan->surat->name ?? null;
            $this->data = json_decode($pengajuan['data']);
            $this->status = $pengajuan->status;
            $this->pengajuan = $pengajuan;
        }else{
            $this->title = 'Pengajuan tidak ditemukan';
        }
    }
}

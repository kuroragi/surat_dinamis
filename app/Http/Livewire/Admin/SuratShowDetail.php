<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\PengajuanSurat;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class SuratShowDetail extends Component
{
    use WithFileUploads;

    protected $pengajuan;

    public $listeners = ["updateStatus", 'uploadSurat', 'refreshSurat' => 'refresh', 'gantiSurat'];

    public $title;
    public $id_pengajuan;

    public $detail;
    public $status;
    public $surat_selesai;
    public $output;

    public function render()
    {
        $this->pengajuan = PengajuanSurat::find($this->id_pengajuan);

        $this->title = $this->pengajuan->surat->name;

        $this->detail = json_decode($this->pengajuan->data);
        $this->status = $this->pengajuan->status;
        $this->output = $this->pengajuan->output;

        $data['pengajuan'] = $this->pengajuan;
        $data['detail'] = $this->detail;
        $data['status'] = $this->status;

        return view('livewire.admin.surat-show-detail', $data);
    }

    public function mount($id){
        $this->id_pengajuan = $id;
    }

    public function updateStatus(){
        $this->pengajuan['status'] = $this->status;
        $data = PengajuanSurat::find($this->id_pengajuan);
        $data['status'] = $this->status;
        $data->save();
    }

    public function uploadSurat(){
        $this->validate(['surat_selesai' => 'required'], ['surat_selesai.required' => 'Upload surat pengajuan yang sudah ditanda tangani']);

        $pengajuan = PengajuanSurat::find($this->id_pengajuan);

        $dir = 'tte/';
        $imgName = Carbon::now()->toDateString() . '-' . $pengajuan['kode'] . '.' . 'pdf';
        $this->surat_selesai->storeAs('public/' . $dir, $imgName);

        $pengajuan->output = 'storage/' . $dir . $imgName;
        $pengajuan->status = 'selesai';
        $pengajuan->save();

        $this->output = $pengajuan->output;

        $this->emit('finishUpdate', 1, 'Berkas pengajuan berhasil di simpan!');
        $this->emit('refresh');
        $this->surat_selesai = null;
    }

    public function gantiSurat(){
        $this->validate(['surat_selesai' => 'required'], ['surat_selesai.required' => 'Upload surat pengajuan yang sudah ditanda tangani']);

        $pengajuan = PengajuanSurat::find($this->id_pengajuan);

        $dir = 'tte/';
        $imgName = $this->id_pengajuan . Carbon::now()->format('d-m-y-H-i-s') . '-' . $pengajuan['kode'] . '.' . 'pdf';
        ImageManager::deleteImg($pengajuan->output);
        $this->surat_selesai->storeAs('public/' . $dir, $imgName);
        $pengajuan->output = 'storage/' . $dir . $imgName;
        $pengajuan->status = 'selesai';
        $pengajuan->save();

        $this->output = $pengajuan->output;

        $this->emit('finishUpdate', 1, 'Berkas pengajuan berhasil di ubah!');
        $this->emit('refresh');
        $this->surat_selesai = null;
    }
}

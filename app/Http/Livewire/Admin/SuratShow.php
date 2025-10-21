<?php

namespace App\Http\Livewire\Admin;

use App\Models\PengajuanSurat;
use Livewire\Component;
use Livewire\WithPagination;

class SuratShow extends Component
{
    use WithPagination;

    public $paginationTheme = "bootstrap";
    public $listeners = ['save', 'update', 'delete', 'updateStatus','updateSurat', 'refreshSurat' => 'refresh'];

    protected $surat;
    public $search;
    public $total_show = 10;

    public $name;
    public $icon;
    public $surat_id;

    public function render()
    {
        $this->surat = PengajuanSurat::orderBy('created_at', 'desc')->paginate($this->total_show);

        $data['surat'] = $this->surat;
        
        return view('livewire.admin.surat-show', $data);
    }

    public function delete(){
        $pengajuan = PengajuanSurat::find($this->surat_id);

        if(!$pengajuan){
            $this->emit('finishSurat', 0, 'Surat tidak ditemukan!');
        }

        $pengajuan->delete();

        $this->emit('finishSurat', 1, 'Pengajuan surat berhasil dihapus!');
    }
}

<?php

namespace App\Http\Livewire\Admin;

use App\Models\Surat;
use Livewire\Component;
use Livewire\WithPagination;

class SuratIndex extends Component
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

    protected $suratRole = [
        'name' => 'required'
    ];

    protected $messages = [
        'name.required' => 'Nama surat dibutuhkan!'
    ];

    public function render()
    {
        $this->surat = Surat::orderBy('created_at', 'desc')->paginate($this->total_show);

        $data['surat'] = $this->surat;

        return view('livewire.admin.surat-index', $data);
    }

    public function updateStatus(){
        $this->emit('finishSurat', 1, 'Status surat berhasil diubah!');
    }

    public function resetInput(){
        $this->name = null;
        $this->icon = null;
        $this->surat_id = null;
    }

    public function search(){
        $this->setPage(1);
    }

    public function updateSurat($id){
        $surat = Surat::find($id);
        $this->surat_id = $id;
        $this->name = $surat->name;
        $this->icon = $surat->icon ;
    }

    public function save(){
        $this->validate($this->suratRole, $this->messages);
        $surat = new Surat();
        $surat->name = $this->name;
        $surat->icon = $this->icon;

        $surat->save();

        $this->resetInput();
        $this->emit('finishSurat', 1, 'Surat berhasil disimpan!');
        $this->emit('refresh');
    }
    
    public function update(){
        $this->validate($this->suratRole, $this->messages);
        $surat = Surat::find($this->surat_id);
        if($surat){
            $surat->name = $this->name;
            $surat->icon = $this->icon;
    
            $surat->save();
    
            $this->resetInput();

            $this->emit('finishSurat', 1, 'Surat berhasil diubah!');

            $this->emit('refresh');
        }else{
            $this->resetInput();

            $this->emit('finishSurat', 0, 'Surat tidak ditemukan!');            
        }
    }

    public function delete()
    {
        $news = Surat::find($this->surat_id);

        if (!$news) {
            $this->emit('finishSurat', 0, 'Surat tidak ditemukan!');
        }

        $name = $news->name;

        $news->delete();
        $this->emit('finishSurat', 1, 'Surat '.$name.' berhasil dihapus!');
        $this->emit('refresh');
    }
}

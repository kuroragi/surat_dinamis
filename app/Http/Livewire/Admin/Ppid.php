<?php

namespace App\Http\Livewire\Admin;

use App\Models\Ppid as ModelsLinkppid;
use Livewire\Component;
use Livewire\WithPagination;

class Ppid extends Component
{
    use WithPagination;

    public $paginationTheme = 'bootstrap';
    public $listeners = ['save', 'update', 'delete', 'updatePpid', 'refreshPpid' => '$refresh'];

    protected $ppid;

    public $search;
    public $total_show = 10;

    public $judul;
    public $ppid_id;
    public $link;

    protected $ppidsUpdate = [
        'judul' => 'required',
        'link' => 'required',
    ];

    protected $messages = [
        'judul.required' => 'Mohon masukan judul ppid',
        'link.required' => 'Mohon masukan link ppid',
    ];

    public function render()
    {
        $this->ppid = ModelsLinkppid::where(function ($q) {
            $q->where('judul', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('link', 'LIKE', '%'.$this->search.'%');
        })->paginate($this->total_show);

        $data['ppid'] = $this->ppid;
        return view('livewire.admin.ppid', $data);
    }

    public function updatePpid($id){
        $item = ModelsLinkppid::find($id);
        $this->ppid_id = $item['id'];
        $this->judul = $item['judul'];
        $this->link = $item['link'];
    }

    public function resetInput()
    {
        $this->judul = null;
        $this->link = null;
    }

    public function update(){
        $this->validate($this->ppidsUpdate, $this->messages);
        $ppid = ModelsLinkppid::find($this->ppid_id);

        if($ppid){
            $ppid->judul= $this->judul;
            $ppid->link = $this->link;
            $ppid->save();

            $this->resetInput();
            $this->emit('finishPpid', 1, 'PPID berhasil diubah!');
            $this->emit('refresh');
        }else{
            $this->resetInput();
            $this->emit('finishPpid', 0, 'PPID tidak ditemukan!');
        }
    }

    public function save(){
        $this->validate($this->ppidsUpdate, $this->messages);

        $ppid = new ModelsLinkppid();
        $ppid->judul = $this->judul;
        $ppid->link = $this->link;
        $ppid->save();

        $this->resetInput();
        $this->emit('finishPpid', 1, 'ppid berhasil ditambahkan!');
        $this->emit('refresh');
    }

    public function delete()
    {
        $ppid = ModelsLinkppid::find($this->ppid_id);

        if (!$ppid) {
            $this->emit('finishPpid', 0, 'PPID tidak ditemukan!');
        }
        $name = $ppid->judul;

        $ppid->delete();
        $this->emit('finishPpid', 1, 'Ppid '.$name.' berhasil dihapus!');
        $this->emit('refresh');
    }
}

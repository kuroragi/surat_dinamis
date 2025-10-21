<?php

namespace App\Http\Livewire\Admin;

use App\Models\TypeInput;
use Livewire\Component;
use Livewire\WithPagination;

class TipeIndex extends Component
{
    use WithPagination;

    public $paginationTheme = "bootstrap";
    public $listeners = ['save', 'update', 'delete', 'updateType', 'refreshType' => 'refresh'];

    protected $type;
    public $search;
    public $total_show;

    public $name;
    public $type_id;

    protected $TypeRole = [
        'name' => 'required'
    ];

    protected $messages = [
        'name.required' => 'Nama tipe kosong!'
    ];

    public function render()
    {
        $this->type = TypeInput::orderBy('created_at', 'desc')->paginate($this->total_show);

        $data['type'] = $this->type;

        return view('livewire.admin.tipe-index', $data);
    }

    public function search(){
        $this->setPage(1);
    }

    public function resetInput(){
        $this->name = null;
        $this->type_id = null;
    }

    public function updateType($id){
        $Type = TypeInput::find($id);
        $this->type_id = $id;
        $this->name = $Type->name;
    }

    public function save(){
        $this->validate($this->TypeRole, $this->messages);
        $Type = new TypeInput();
        $Type->name = $this->name;

        $Type->save();

        $this->resetInput();
        $this->emit('finishType', 1, 'Tipe Input berhasil disimpan!');
        $this->emit('refresh');
    }
    
    public function update(){
        $this->validate($this->TypeRole, $this->messages);
        $Type = TypeInput::find($this->type_id);
        if($Type){
            $Type->name = $this->name;
    
            $Type->save();
    
            $this->resetInput();

            $this->emit('finishType', 1, 'Tipe input berhasil diubah!');

            $this->emit('refresh');
        }else{
            $this->resetInput();

            $this->emit('finishType', 0, 'Tipe input tidak ditemukan!');            
        }
    }

    public function delete()
    {
        $news = TypeInput::find($this->type_id);

        if (!$news) {
            $this->emit('finishType', 0, 'Tipe input tidak ditemukan!');
        }

        $name = $news->name;

        $news->delete();
        $this->resetInput();
        $this->emit('finishType', 1, 'Tipe input '.$name.' berhasil dihapus!');
        $this->emit('refresh');
    }
}

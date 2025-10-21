<?php

namespace App\Http\Livewire\Base;

use App\Models\Ppid as ModelsPpid;
use Livewire\Component;

class Ppid extends Component
{
    public $listPpid;
    public $id_ppid;

    public function render()
    {
        $this->listPpid = ModelsPpid::get();
        $data['listPpid'] = $this->listPpid;
        return view('livewire.base.ppid', $data);
    }

    public function mount($id_ppid = null){
        $this->id_ppid = $id_ppid;
    }
}

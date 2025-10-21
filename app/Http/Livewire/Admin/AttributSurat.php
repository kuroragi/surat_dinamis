<?php

namespace App\Http\Livewire\Admin;

use App\Models\Surat;
use Livewire\Component;

class AttributSurat extends Component
{
    public $surat;

    public function render()
    { 
        $this->surat = Surat::where('is_active', 1)->get();
        $data['surat'] = $this->surat;

        return view('livewire.admin.attribut-surat', $data);
    }
}

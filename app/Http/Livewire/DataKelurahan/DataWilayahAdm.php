<?php

namespace App\Http\Livewire\DataKelurahan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class DataWilayahAdm extends Component
{
    public $wilayahAdminstratif;

    public $listeners = ['save', 'update', 'delete', 'setOutlet', 'refreshRole' => '$refresh'];

    public function render()
    {
        $this->wilayahAdminstratif = ModelsConfig::get();
        $data['wilayah'] = Helpers::get_settings('wilayah_administrasi');
        $data['wilayahAdminstratif'] = $this->wilayahAdminstratif;

        return view('livewire.data-kelurahan.data-wilayah-adm', $data);
    }
}

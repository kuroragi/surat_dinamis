<?php

namespace App\Http\Livewire\DataKelurahan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class DataPekerja extends Component
{
    public function render()
    {
        $data['pekerjaan'] = Helpers::get_settings('pekerjaan');
        return view('livewire.data-kelurahan.data-pekerja', $data);
    }
}

<?php

namespace App\Http\Livewire\DataKelurahan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class DataPenduduk extends Component
{
    public function render()
    {
        $data['penduduk'] = Helpers::get_settings('kependudukan');
        return view('livewire.data-kelurahan.data-penduduk', $data);
    }
}

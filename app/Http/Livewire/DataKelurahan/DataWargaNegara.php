<?php

namespace App\Http\Livewire\DataKelurahan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class DataWargaNegara extends Component
{
    public function render()
    {
        $data['negara'] = Helpers::get_settings('negara');
        return view('livewire.data-kelurahan.data-warga-negara', $data);
    }
}

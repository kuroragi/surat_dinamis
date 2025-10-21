<?php

namespace App\Http\Livewire\DataKelurahan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class DataKk extends Component
{
    public function render()
    {
        $data['kependudukan'] = Helpers::get_settings('kependudukan');
        return view('livewire.data-kelurahan.data-kk', $data);
    }
}

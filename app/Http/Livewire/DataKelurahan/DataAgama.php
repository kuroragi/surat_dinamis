<?php

namespace App\Http\Livewire\DataKelurahan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class DataAgama extends Component
{
    public function render()
    {
        $data['agama'] = Helpers::get_settings('agama');
        return view('livewire.data-kelurahan.data-agama', $data);
    }
}

<?php

namespace App\Http\Livewire\DataKelurahan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class DataJk extends Component
{
    public function render()
    {
        $data['kelamin'] = Helpers::get_settings('kelamin');
        return view('livewire.data-kelurahan.data-jk', $data);
    }
}

<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Config;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class Wilayah extends Component
{
    use WithFileUploads;

    public $listeners = ['save', 'update', 'delete', 'setOutlet', 'refreshRole' => '$refresh'];
    
    public $wilayah;
    public $newWilayah;

    public function render()
    {
        return view('livewire.admin.wilayah');
    }

    public function mount()
    {
        $wilayah = Config::where('type', 'wilayah_administrasi')->first();
        $this->wilayah = $wilayah['value'];
    }

    public function changeLogo(){
        if ($this->newWilayah) {
            $dir = 'wilayah/';
            $slider1 = Config::where('type', 'wilayah_administrasi')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'pdf';
            ImageManager::deleteImg($slider1['value']);
            $this->newWilayah->storeAs('public/' . $dir, $imgName);
            $slider1->value = 'storage/' . $dir . $imgName;

            $slider1->save();
            $this->newWilayah = '';
            $this->wilayah = $slider1->value;
            $this->emit('finishConfig', 1, 'Data Wilayah Adminsitrasi berhasil diganti!');
            $this->emit('refresh');
        }
    }
}

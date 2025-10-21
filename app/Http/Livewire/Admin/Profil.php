<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Config;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class Profil extends Component
{
    use WithFileUploads;

    public $title;
    public $description;
    public $image;
    public $newImage;

    public function render()
    {
        return view('livewire.admin.profil');
    }

    public function mount(){
        $title = Config::where('type', 'title_profile')->first();
        $description = Config::where('type', 'description_profile')->first();
        $image = Config::where('type', 'image_profile')->first();

        if(!$title){
            $title = new Config();
            $title->type = 'title_profile';
            $title->value = 'Judul profil kelurahan yang bersangkutan';
            $title->save();

            $this->title = $title->value;
        }else{
            $this->title = $title['value'];
        }
        
        if(!$description){
            $description = new Config();
            $description->type = 'description_profile';
            $description->value = '<p>disini deskripsi profil kelurahan yang bersangkutan.</p><h5 class="about-one-inner-text">Disini contoh konten lainnya yang di atur dari menu profil wilayah dari admin.</h5>';
            $description->save();

            $this->description = $description->value;
        }else{
            $this->description = $description['value'];
        }
        if(!$image){
            $image = new Config();
            $image->type = 'image_profile';
            $image->value = 'assets/image/no_image.jpg';
            $image->save();

            $this->image = $image->value;
        }else{
            $this->image = $image['value'];
        }
    }

    public function save(){
        $title = Config::where('type', 'title_profile')->first();
        $desc = Config::where('type', 'description_profile')->first();
        $img = Config::where('type', 'image_profile')->first();

        $title->value = $this->title;
        $desc->value = $this->description;

        if($this->newImage){
            $dir = 'poster/';
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($img['value']);
            $this->newImage->storeAs('public/' . $dir, $imgName);
            $img->value = 'storage/' . $dir . $imgName;

            $img->save();
            $this->newImage = '';
            $this->image = $img->value;
        }
        $title->save();
        $desc->save();
        
        $this->emit('finishProfil', 1, 'Profil wilayah berhasil diubah!');
        $this->emit('refresh');
    }
}

<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Config;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class Sejarah extends Component
{
    use WithFileUploads;

    public $title;
    public $description;
    public $image;
    public $newImage;
    public function render()
    {
        return view('livewire.admin.sejarah');
    }
    public function mount(){
        $title = Config::where('type', 'title_sejarah')->first();
        $description = Config::where('type', 'description_sejarah')->first();
        $image = Config::where('type', 'image_sejarah')->first();

        if(!$title){
            $title = new Config();
            $title->type = 'title_sejarah';
            $title->value = 'Judul sejarah kelurahan yang bersangkutan';
            $title->save();

            $this->title = $title->value;
        }else{
            $this->title = $title['value'];
        }
        
        if(!$description){
            $description = new Config();
            $description->type = 'description_sejarah';
            $description->value = '<p>disini deskripsi sejarah kelurahan yang bersangkutan.</p><h5 class="about-one-inner-text">Disini contoh konten lainnya yang di atur dari menu sejarah dari admin panel.</h5>';
            $description->save();

            $this->description = $description->value;
        }else{
            $this->description = $description['value'];
        }
        if(!$image){
            $image = new Config();
            $image->type = 'image_sejarah';
            $image->value = 'assets/image/no_image.jpg';
            $image->save();

            $this->image = $image->value;
        }else{
            $this->image = $image['value'];
        }
    }

    public function save(){
        $title = Config::where('type', 'title_sejarah')->first();
        $desc = Config::where('type', 'description_sejarah')->first();
        $img = Config::where('type', 'image_sejarah')->first();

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
        
        $this->emit('finishProfil', 1, 'Sejarah wilayah berhasil diubah!');
        $this->emit('refresh');
    }
}

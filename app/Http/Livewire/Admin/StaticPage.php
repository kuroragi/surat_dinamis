<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Config;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class StaticPage extends Component
{
    use WithFileUploads;
    public $listeners = ['changeSlider', 'changeLogo', 'changeName', 'changePoster', 'refresh' => '$refresh'];
    public $title;
    public $description;
    public $pendidikan;
    public $kesehatan;

    public $poster1;
    public $poster2;

    public $newPoster1;
    public $newPoster2;

    protected $newsUpdate = [
        'title' => 'required',
        'kesehatan' => 'required',
        'description' => 'required',
        'pendidikan' => 'required',
    ];

    protected $messages = [
        'title.required' => 'Judul perkenalan tidak bisa kosong',
        'description.required' => 'Deskirpsi tidak bisa kosong',
        'pendidikan.required' => 'Fasilitas pendidikan tidak bisa kosong',
        'kesehatan.required_without' => 'Fasilitas kesehatan tidak bisa kosong',
    ];

    public function render()
    {
        return view('livewire.admin.static-page');
    }

    public function mount()
    {
        $this->title = Config::where('type', 'judul_profil')->first();
        $this->description = Config::where('type', 'deskripsi_profil')->first();
        $this->pendidikan = Config::where('type', 'pendidikan_profil')->first();
        $this->kesehatan = Config::where('type', 'kesehatan_profil')->first();
        $poster1 = Config::where('type', 'poster1')->first();
        $poster2 = Config::where('type', 'poster2')->first();
        if (!$this->title) {
            $title = new Config();
            $title->type = 'judul_profil';
            $title->value = 'Selamat Datang Dikelurahan Aur Tajungkang Tangah Sawah';
            $title->save();
            $this->title = $title->value;
        } else {
            $this->title = $this->title['value'];
        }

        if (!$this->description) {
            $description = new Config();
            $description->type = 'deskripsi_profil';
            $description->value = 'Kelurahan Aur Tajungkang Tengah Sawah berada di Kecamatan Guguk Panjang, Kota Bukittinggi, Provinsi Sumatra Barat. Luas: 0,69 kilometer persegi.';
            $description->save();
            $this->description = $description->value;
        } else {
            $this->description = $this->description['value'];
        }
        if (!$this->pendidikan) {
            $pendidikan = new Config();
            $pendidikan->type = 'pendidikan_profil';
            $pendidikan->value = '<li>Taman Kanan-Kanak : 4 Unit</li>';
            $pendidikan->save();
            $this->pendidikan = $pendidikan->value;
        } else {
            $this->pendidikan = $this->pendidikan['value'];
        }
        if (!$this->kesehatan) {
            $kesehatan = new Config();
            $kesehatan->type = 'kesehatan_profil';
            $kesehatan->value = '<li>puskesmas : 1 Unit</li>';
            $kesehatan->save();
            $this->kesehatan = $kesehatan->value;
        } else {
            $this->kesehatan = $this->kesehatan['value'];
        }

        $this->poster1 = $poster1['value'];
        $this->poster2 = $poster2['value'];
    }

    public function changePoster()
    {
        $dir = 'poster/';
        if ($this->newPoster1) {
            $poster1 = Config::where('type', 'poster1')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($poster1['value']);
            $this->newPoster1->storeAs('public/' . $dir, $imgName);
            $poster1->value = 'storage/' . $dir . $imgName;

            $poster1->save();
            $this->newPoster1 = '';
            $this->poster1 = $poster1->value;
            $this->emit('finishProfil', 1, 'Poster 1 berhasil diubah!');
            $this->emit('refresh');
        }
        if ($this->newPoster2) {
            $poster2 = Config::where('type', 'poster2')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($poster2['value']);
            $this->newPoster2->storeAs('public/' . $dir, $imgName);
            $poster2->value = 'storage/' . $dir . $imgName;

            $poster2->save();
            $this->newPoster2 = '';
            $this->poster2 = $poster2->value;

            if($this->newPoster1){
                $this->emit('finishProfil', 1, 'Poster 2 berhasil diubah!');
                $this->emit('refresh');
            }else{
                $this->emit('finishProfil', 1, 'Poster 1 & 2 berhasil diubah!');
                $this->emit('refresh');
            }
        }
    }

    public function save(){
        $this->validate($this->newsUpdate, $this->messages);
        $title = Config::where('type', 'judul_profil')->first();
        $description = Config::where('type', 'deskripsi_profil')->first();
        $pendidikan = Config::where('type', 'pendidikan_profil')->first();
        $kesehatan = Config::where('type', 'kesehatan_profil')->first();

        $title->value = $this->title;
        $title->save();

        $description->value = $this->description;
        $description->save();

        $pendidikan->value = $this->pendidikan;
        $pendidikan->save();

        $kesehatan->value = $this->kesehatan;
        $kesehatan->save();

        $this->emit('finishProfil', 1, 'Data berhasil disimpan!');
        $this->emit('refresh');
    }
}

<?php

namespace App\Http\Livewire\Base;

use App\Models\Lapor;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class Report extends Component
{
    use WithFileUploads;
    public $listeners = ['save', 'changeLogo', 'submitLaporan', 'changePoster', 'refresh' => '$refresh'];
    public $type;
    public $title;
    public $content;
    public $name;
    public $category;
    public $img;
    public $date;
    public $location;

    protected $newsUpdate = [
        'title' => 'required',
        'name' => 'required',
        'content' => 'required',
        'category' => 'required',
    ];

    protected $messages = [
        'name.required' => 'Masukan nama pelapor',
        'title.required' => 'Masukan judul laporan',
        'content.required' => 'Masukan isi laporan',
        'category.required' => 'Pilih kategori laporan',
    ];

    public function render()
    {
        return view('livewire.base.report');
    }

    public function mount(){
        $this->type = 'pengaduan';
    }

    public function resetInput(){
        $this->title = null;
        $this->content = null;
        $this->type = 'pengaduan';
        $this->category = null;
        $this->date = null;
        $this->location = null;
        $this->img = null;
        $this->name = null;
    }

    public function save(){
        $this->validate($this->newsUpdate, $this->messages);

        $report = new Lapor();
        $report->title = $this->title;
        $report->name = $this->name;
        $report->content = $this->content;
        $report->type = $this->type;
        $report->category = $this->category;
        $report->tgl_kejadian = $this->date;
        $report->lokasi_kejadian = $this->location;
        $report->is_secret = 0;

        if($this->img){
            $dir = 'report/';
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            $this->img->storeAs('public/' . $dir, $imgName);
            $report->file = 'storage/' . $dir . $imgName;
        }
        // dd($report);
        $report->save();

        $this->resetInput();

        $this->emit('finishProfil', 1, 'Laporan / Aspirasi berhasil disampaikan!');
        $this->emit('refresh');
    }
}

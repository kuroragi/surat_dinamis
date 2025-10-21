<?php

namespace App\Http\Livewire\Admin;

use App\Models\Lapor;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ReportIndex extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $paginationTheme = 'bootstrap';
    public $listeners = ['save', 'update', 'delete', 'updatelapor', 'refreshreports' => '$refresh'];

    protected $reports;

    public $search;
    public $total_show = 10;

    public $title;
    public $content;
    public $reports_id;
    public $img;
    public $type;
    public $date;
    public $location;
    public $name;
    public $category;
    public $isSecret;
    public $phone;

    protected $reportsUpdate = [
        'title' => 'required',
        'newImage' => 'required_without:image',
        'description' => 'required',
        'category' => 'required',
    ];

    protected $messages = [
        'title.required' => 'Mohon masukan judul berita',
        'description.required' => 'Mohon masukan deskripsi berita',
        'category.required' => 'Mohon pilih category berita',
        'newImage.required_without' => 'Mohon upload foto berita',
    ];

    public function render()
    {
        $this->reports = Lapor::where(function ($q) {
            $q->where('title', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('content', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('lokasi_kejadian', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('name', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('phone', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('type', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('category', 'LIKE', '%'.$this->search.'%');
        })->orderBy('created_at', 'desc')->paginate($this->total_show);

        $data['lapor'] = $this->reports;
        return view('livewire.admin.report-index', $data);
    }

    public function updatelapor($item){

        $item = json_decode(($item));
        $this->title = $item->title;
        $this->type = $item->type;
        $this->name = $item->name;
        $this->content = $item->content;
        $this->date = $item->tgl_kejadian;
        $this->location = $item->lokasi_kejadian;
        $this->category = $item->category;
        $this->img = $item->file;
    }
}

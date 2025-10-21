<?php

namespace App\Http\Livewire\Admin;

use App\Models\Attribute;
use Livewire\Component;
use Livewire\WithPagination;

class AttributDetail extends Component
{
    use WithPagination;

    public $paginationTheme = "bootstrap";
    public $listeners = ['save', 'update', 'delete', 'resetInput','updateAttr', 'refreshAttr' => 'refresh'];

    protected $surat;

    public $search;
    public $total_show = 10;

    public $label;
    public $name;
    public $options='[]';
    public $is_required = 0;
    public $placeholder;
    public $urutan = 1;

    public $attr_id;
    public $surat_id;
    public $form_id;

    public $suratList;
    public $formList;

    public function render()
    {
        $this->surat = Attribute::where('surat_id', $this->surat_id)->get();
        return view('livewire.admin.attribut-detail');
    }

    public function mount($id){
        $this->surat_id = $id;
    }
}

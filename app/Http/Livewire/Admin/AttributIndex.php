<?php

namespace App\Http\Livewire\Admin;

use App\CPU\Helpers;
use App\Models\Attribute;
use App\Models\FormInput;
use App\Models\Surat;
use App\Models\TypeInput;
use Livewire\Component;
use Livewire\WithPagination;

class AttributIndex extends Component
{
    use WithPagination;

    public $paginationTheme = "bootstrap";
    public $listeners = ['save', 'update', 'delete', 'resetInput','updateAttr', 'refreshAttr' => 'refresh'];

    protected $attr;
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
    public $type_id;
    public $input_type;
    
    public $inputTypeList = ['text', 'number', 'file', 'date'];
    public $suratList;
    public $typeList;
    public $optionList = [];

    protected $AttrRole = [
        'name' => 'required',
        'label' => 'required',
        'type_id' => 'required',
    ];

    protected $messages = [
        'name.required' => 'Masukan nama!',
        'label.required' => 'Masukan label!',
        'type_id.required' => 'Pilih form!'
    ];

    public function render()
    {
        $this->attr = Attribute::where('surat_id', $this->surat_id)->orderBy('urutan')->paginate($this->total_show);

        // $this->suratList = Surat::get();
        $this->typeList = TypeInput::get();
        $this->optionList = Helpers::getOptions();

        $data['attr'] = $this->attr;
        
        return view('livewire.admin.attribut-index', $data);
    }

    public function mount($id){
        $this->surat_id = $id;
    }

    public function search(){
        $this->setPage(1);
    }

    public function resetInput(){
        $this->label = null;
        $this->is_required = 0;
        $this->placeholder = null;
        $this->urutan = 1;
        $this->attr_id = null;
        $this->options = null;
        $this->name = null;
        $this->type_id = null;
        $this->input_type = null;
    }

    public function updateAttr($id){
        $Attr = Attribute::find($id);

        $this->attr_id = $id;
        $this->type_id = $Attr->type_id;
        $this->is_required = $Attr->is_required;
        $this->placeholder = $Attr->placeholder;
        $this->urutan = $Attr->urutan;
        $this->label = $Attr->label;
        $this->name = $Attr->name;
        $this->options = $Attr->options;
        $this->input_type = $Attr->input_type;
    }

    public function save(){
        $this->validate($this->AttrRole, $this->messages);
        $Attr = new Attribute();
        $Attr->surat_id = $this->surat_id;
        $Attr->type_id = $this->type_id;
        $Attr->label = $this->label;
        $Attr->is_required = $this->is_required;
        $Attr->placeholder = $this->placeholder;
        $Attr->name = $this->name;
        $Attr->urutan = $this->urutan;
        $Attr->options = $this->options;
        $Attr->input_type = $this->input_type;

        $Attr->save();

        $this->resetInput();
        $this->emit('finishAttr', 1, 'Field berhasil disimpan!');
        $this->emit('refresh');
    }
    
    public function update(){
        $this->validate($this->AttrRole, $this->messages);
        $Attr = Attribute::find($this->attr_id);
        if($Attr){
            $Attr->surat_id = $this->surat_id;
            $Attr->type_id = $this->type_id;
            $Attr->label = $this->label;
            $Attr->is_required = $this->is_required;
            $Attr->placeholder = $this->placeholder;
            $Attr->name = $this->name;
            $Attr->urutan = $this->urutan;
            $Attr->options = $this->options;
            $Attr->input_type = $this->input_type;
    
            $Attr->save();
    
            $this->resetInput();

            $this->emit('finishAttr', 1, 'Field berhasil diubah!');

            $this->emit('refresh');
        }else{
            $this->resetInput();

            $this->emit('finishAttr', 0, 'Field tidak ditemukan!');            
        }
    }

    public function delete()
    {
        $news = Attribute::find($this->attr_id);

        if (!$news) {
            $this->emit('finishAttr', 0, 'Field tidak ditemukan!');
        }

        $name = $news->label;

        $news->delete();
        $this->emit('finishAttr', 1, 'Field '.$name.' berhasil dihapus!');
        $this->emit('refresh');
    }
}

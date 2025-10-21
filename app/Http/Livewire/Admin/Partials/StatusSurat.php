<?php

namespace App\Http\Livewire\Admin\Partials;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class StatusSurat extends Component
{
    public Model $model;
    
    public $field;

    public $isActive;

    public function render()
    {
        return view('livewire.admin.partials.status-surat');
    }

    public function mount(){
        $this->isActive = (bool) $this->model->getAttribute($this->field);

        $this->emitUp('updateStatus');
    }

    public function updating($field, $value)
    {
        $this->model->setAttribute($this->field, $value)->save();

    }
}

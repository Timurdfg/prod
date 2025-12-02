<?php

namespace App\Livewire\Country;

use App\Imports\CountryImport;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class Import extends Component
{
    use WithFileUploads;

    #[Validate()]
    public $file;

    public function rules()
    {
        return [
            'file' => 'required|file|mimes:xlsx,xls,csv|max:1024'
        ];
    }

    public function import()
    {
        $this->validate();
        Excel::import(new CountryImport, $this->file);
        $this->dispatch('country-import');
    }



    public function render()
    {
        return view('livewire.country.import');
    }
}

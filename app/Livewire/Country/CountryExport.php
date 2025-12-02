<?php

namespace App\Livewire\Country;

use App\Exports\CountryExport as ExportsCountryExport;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class CountryExport extends Component
{

    public function export()
    {
        return Excel::download(new ExportsCountryExport, 'countries.xlsx');
    }

    public function render()
    {
        return view('livewire.country.country-export');
    }
}

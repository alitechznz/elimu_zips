<?php

namespace App\Livewire;

use App\Models\KPI;
use App\Models\Ministry;
use App\Models\Sector;
use App\Models\Sponsor;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ProgramReportComponent extends Component
{
    public $searchType;
    public $typeOptions = [];
    public $selectedType;



    // This method updates the options based on the search type
    public function updatedSearchType($value)
    {
        // Log::info("Updated search type: $value");

        switch ($value) {
            case 'Ministry':
                $this->typeOptions = Ministry::all();
                break;
            case 'Sponsor':
                $this->typeOptions = Sponsor::all();
                break;
            case 'Sector':
                $this->typeOptions = Sector::all();
                break;
            case 'KPI':
                $this->typeOptions = KPI::all();
                break;
            default:
                $this->typeOptions = [];
                break;
        }

        $this->selectedType = null; // Reset the selected type when search type changes
    }


    // Fetching data based on the selected type
    private function fetchData()
    {
        if (!$this->selectedType) {
            return [];
        }

        Log::info("Fetching data for type: {$this->searchType} with ID: {$this->selectedType}");

        switch ($this->searchType) {
            case 'Ministry':
                return Ministry::where('id', $this->selectedType)->get();
            case 'Sponsor':
                return Sponsor::where('id', $this->selectedType)->get();
            case 'Sector':
                return Sector::where('id', $this->selectedType)->get();
            case 'KPI':
                return KPI::where('id', $this->selectedType)->get();
            default:
                return [];
        }
    }

    public function render()
    {
        return view('livewire.program-report-component', [
            'data' => $this->fetchData(),
        ])->layout('layouts.app');
    }
}

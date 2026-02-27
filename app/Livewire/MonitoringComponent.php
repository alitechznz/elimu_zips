<?php

namespace App\Livewire;

use App\Models\Ministry;
use App\Models\Project;
use Livewire\Component;

class MonitoringComponent extends Component
{

    public function render()
    {
        return view('livewire.monitoring-component', [
            'projects' => Project::all(),
            'ministries' => Ministry::all(),
        ])->layout('layouts.app');
    }
}

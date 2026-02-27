<?php

namespace App\Livewire;

use App\Models\Goal;
use App\Models\KPI;
use App\Models\Ministry;
use App\Models\Plan;
use App\Models\PriorityArea;
use App\Models\Sector;
use App\Models\Sponsor;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class PlanEvaluationComponent extends Component
{
    public $selectedPlanId;
    public $selectedType;
    public $goalPriorityOptions = [];
    public $kpis = [];

    public function updatedSelectedPlanId($planId)
    {
        $plan = Plan::find($planId);
        if ($plan && $plan->type == 'National') {
            $this->goalPriorityOptions = PriorityArea::all();
        } elseif ($plan && $plan->type == 'International') {
            $this->goalPriorityOptions = Goal::all();
        } else {
            $this->goalPriorityOptions = [];
        }

        // Reset selected type and KPIs when the plan changes
        $this->selectedType = null;
        $this->kpis = [];
    }

    public function updatedSelectedType($typeId)
    {
        // Fetch KPIs based on the selected goal or priority area
        $this->kpis = KPI::where('goal_id', $typeId)
            ->orWhere('priority_area_id', $typeId)
            ->get();
    }

    public function render()
    {
        return view('livewire.plan-evaluation-component', [
            'plans' => Plan::all(),
        ])->layout('layouts.app');
    }
}

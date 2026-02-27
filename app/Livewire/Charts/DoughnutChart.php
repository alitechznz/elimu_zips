<?php

namespace App\Livewire\Charts;

use Livewire\Component;

class DoughnutChart extends Component
{
    public $uniqueId;

    public function mount()
    {
        $this->uniqueId = 'doughnutChart-' . uniqid();
    }

    public $chartData = [
        'labels' => ['Overdue', 'Ongoing', 'Suspended', 'Completed'],
        'datasets' => [
            [
                'label' => 'Dataset 1',
                'data' => [12, 19, 3, 5],
                'backgroundColor' => [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',

                ],
                'borderColor' => [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',

                ],
                'borderWidth' => 1
            ]
        ]
    ];

    public function render()
    {
        return view('livewire.charts.doughnut-chart');
    }
}

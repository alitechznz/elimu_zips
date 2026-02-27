<?php

namespace App\Livewire\Charts;

use Livewire\Component;

class PieChart extends Component
{
    public $uniqueId;

    public function mount()
    {
        $this->uniqueId = 'pieChart-' . uniqid();
    }

    public $chartData = [
        'labels' => ['Zanzibar Government (SMZ Central)', 'Zanzibar Government (SMZ LGAs)', 'Zanzibar Government & Donor (DP)-Loan', 'Zanzibar Government & Donor (DP)- Grant', 'Donors Funds (Grant)', 'Donors Funds (Loan)', 'Private Sector Investment', 'Public-Private Partnership (PPP)', 'Private Foundations (NGO)'],
        'datasets' => [
            [
                'data' => [335, 310, 274, 235, 400, 20, 37, 10, 100],
                'backgroundColor' => ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#F77825', '#00a651', '#00aef0', '#fcd116', '#002395'],
                'hoverBackgroundColor' => ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#F77825', '#00a651', '#00aef0', '#fcd116', '#002395']
            ]
        ]
    ];

    public function render()
    {
        return view('livewire.charts.pie-chart');
    }
}

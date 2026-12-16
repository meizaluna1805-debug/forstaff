<?php

namespace App\View\Components;

use App\Models\HomeStatistic;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class HomeStatistics extends Component
{
    public function render(): View
    {
        return view('components.home-statistics', [
            'statistics' => HomeStatistic::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
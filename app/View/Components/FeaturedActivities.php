<?php

namespace App\View\Components;

use Illuminate\View\Component;

class FeaturedActivities extends Component
{
    public $featuredActivities;

    public function __construct($activities)
    {
        $this->featuredActivities = $activities;
    }

    public function render()
    {
        return view('components.featured-activities');
    }
}

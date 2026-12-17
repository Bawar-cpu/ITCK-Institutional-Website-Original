<?php
// app/View/Components/LabTable.php

namespace App\View\Components;

use App\Models\Lab;
use Illuminate\View\Component;

class LabTable extends Component
{
    public $labs;
    public $sortBy;
    public $sortDirection;

    public function __construct($sortBy = 'id', $sortDirection = 'asc')
    {
        $this->sortBy = $sortBy;
        $this->sortDirection = $sortDirection;

        $this->labs = Lab::with(['department', 'headTeacher'])
            ->orderBy($this->sortBy, $this->sortDirection)
            ->get();
    }

    public function render()
    {
        return view('components.lab-table');
    }
}

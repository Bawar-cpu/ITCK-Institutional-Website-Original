<?php

namespace App\View\Components;

use Illuminate\View\Component;

class HomeCartsStudent extends Component
{
    public $name;
    public $gap;
    public $achivment;
    public $department;
    public $hireDate;

    // Constructor کې ټول variable اعلان کړه
    public function __construct($name, $gap, $achivment, $department, $hireDate)
    {
        $this->name = $name;
        $this->gap = $gap;
        $this->achivment = $achivment;
        $this->department = $department;
        $this->hireDate = $hireDate;
    }

    public function render()
    {
        return view('components.home-carts-student');
    }
}

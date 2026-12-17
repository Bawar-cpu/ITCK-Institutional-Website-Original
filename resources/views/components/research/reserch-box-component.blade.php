<?php

namespace App\View\Components\Research;

use Illuminate\View\Component;

class ReserchBoxComponent extends Component
{
    public $title;
    public $description;
    public $professor;
    public $date;
    public $icon;
    public $bgGradient;
    public $category;
    public $badgeText;
    public $badgeColor;
    public $link;

    public function __construct(
        $title = null,
        $description = null,
        $professor = null,
        $date = null,
        $icon = null,
        $bgGradient = null,
        $category = null,
        $badgeText = null,
        $badgeColor = null,
        $link = null
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->professor = $professor;
        $this->date = $date;
        $this->icon = $icon;
        $this->bgGradient = $bgGradient;
        $this->category = $category;
        $this->badgeText = $badgeText;
        $this->badgeColor = $badgeColor;
        $this->link = $link;
    }

    public function render()
    {
        return view('components.research.reserch-box-component');
    }
}

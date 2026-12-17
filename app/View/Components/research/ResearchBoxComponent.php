<?php
namespace App\View\Components\Research;

use Illuminate\View\Component;

class ResearchBoxComponent extends Component
{
    public $title;
    public $category;
    public $description;
    public $professor;
    public $year;
    public $link;

    public function __construct($title, $category, $description, $professor, $year, $link)
    {
        $this->title = $title;
        $this->category = $category;
        $this->description = $description;
        $this->professor = $professor;
        $this->year = $year;
        $this->link = $link;
    }

    public function render()
    {
        return view('components.research.research-box-component');
    }
}

<?php

namespace App\View\Components;

use Illuminate\View\Component;

class NewsLab extends Component
{
    public $image;
    public $category;
    public $date;
    public $readTime;
    public $title;
    public $description;
    public $author;
    public $authorImage;
    public $link;

    /**
     * Create a new component instance.
     */
    public function __construct(
        $image = '',
        $category = '',
        $date = '',
        $readTime = '',
        $title = '',
        $description = '',
        $author = '',
        $authorImage = '',
        $link = '#'
    ) {
        $this->image = $image;
        $this->category = $category;
        $this->date = $date;
        $this->readTime = $readTime;
        $this->title = $title;
        $this->description = $description;
        $this->author = $author;
        $this->authorImage = $authorImage;
        $this->link = $link;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.newsLab');
    }
}

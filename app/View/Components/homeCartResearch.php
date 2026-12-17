<?php

namespace App\View\Components;

use Illuminate\View\Component;

class homeCartResearch extends Component
{
    public $title, $description, $image, $category, $field, $updated_at;
    public $author_name, $author_title, $author_image, $read_time;

    public function __construct($title, $description, $image = null, $category = null, $field = null, $updated_at = null,
                                $authorName = null, $authorTitle = null, $authorImage = null, $readTime = null)
    {

        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
        $this->category = $category;
        $this->field = $field;
        $this->updated_at = $updated_at;
        $this->author_name = $authorName;
        $this->author_title = $authorTitle;
        $this->author_image = $authorImage;
        $this->read_time = $readTime;
    }

    public function render()
    {
        return view('components.home-cart-research');
    }
}

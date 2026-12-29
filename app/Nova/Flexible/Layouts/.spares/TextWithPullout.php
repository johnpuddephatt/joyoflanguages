<?php

namespace App\Nova\Flexible\Layouts;

use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Heading;
use Manogi\Tiptap\Tiptap;
use Whitecube\NovaFlexibleContent\Layouts\Layout;

class TextWithPullout extends Layout
{
    /**
     * The layout's unique identifier
     *
     * @var string
     */
    protected $name = "text-with-pullout";

    /**
     * The displayed title
     *
     * @var string
     */
    protected $title = "Text With Pullout";

    /**
     * Enable preview for this layout
     *
     * @var string
     */
    protected $preview = true;

    /**
     * Get the fields displayed by the layout.
     *
     * @return array
     */
    public function fields()
    {
        return [
            Boolean::make("Reverse"),
            Heading::make("Main"),
            Tiptap::make("Main")->buttons([
                "bold",
                "italic",
                "link",
                "blockquote",
            ]),
            Heading::make("Sidebar"),
            Tiptap::make("Sidebar"),
        ];
    }
}

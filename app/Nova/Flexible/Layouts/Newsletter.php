<?php

namespace App\Nova\Flexible\Layouts;

use Laravel\Nova\Fields\Heading;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Whitecube\NovaFlexibleContent\Layouts\Layout;

class Newsletter extends Layout
{
    /**
     * The layout's unique identifier
     *
     * @var string
     */
    protected $name = 'newsletter';

    /**
     * The displayed title
     *
     * @var string
     */
    protected $title = 'Newsletter';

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
            Text::make('Title'),
            Textarea::make('Description')
                ->maxLength(250)
                ->enforceMaxLength(),
            Text::make('Placeholder'),
            Select::make('Ask for first name', 'capture_first_name')
                ->options(['yes' => 'Yes', 'no' => 'No'])
                ->nullable()
                ->placeholder('Use site-wide setting')
                ->help('Adds an optional first name field above the email field. Leave blank to use the site-wide setting'),
            Text::make('Form action'),
            Text::make('Button text'),
            Text::make('Sticker', 'sticker')->help('Leave blank to hide'),
            Text::make('Success message (subscribed)', 'success_subscribed')
                ->help('Shown when the email is already confirmed. Leave blank to use the site-wide setting'),
            Text::make('Success message (confirmation needed)', 'success_confirm')
                ->help('Shown when the subscriber must confirm by email. Leave blank to use the site-wide setting'),
            Heading::make('Pop-up settings'),
            Image::make('Image', 'popup_image'),

        ];
    }
}

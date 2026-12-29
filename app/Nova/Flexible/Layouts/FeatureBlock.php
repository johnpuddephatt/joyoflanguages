<?php

namespace App\Nova\Flexible\Layouts;

use App\Nova\Actions\SaveAndResizeImage;
use App\Nova\Repeater\Button;
use Illuminate\Support\Facades\Storage;
use Whitecube\NovaFlexibleContent\Layouts\Layout;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Heading;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Repeater;
use Manogi\Tiptap\Tiptap;

class FeatureBlock extends Layout
{
    /**
     * The layout's unique identifier
     *
     * @var string
     */
    protected $name = "feature-block";

    /**
     * The displayed title
     *
     * @var string
     */
    protected $title = "Feature banner";

    public static $imageSizes = [
        "image" => "landscape",
    ];

    /**
     * The preview Blade view for this layout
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
            Boolean::make("Reverse")->stacked(),
            Image::make("Image")
                ->store(new SaveAndResizeImage())
                ->preview(function ($value, $disk) {
                    return isset($value->image)
                        ? Storage::disk($disk)->url($value->image)
                        : null;
                })
                ->stacked(),
            Text::make("Title")->stacked(),
            Text::make("Subtitle")->stacked(),
            Textarea::make("Description")
                ->maxLength(250)
                ->enforceMaxLength()
                ->help("Supports Markdown")
                ->stacked(),

            Heading::make("Button 1")->withMeta([
                "class" => "bg-gray-200",
            ]),
            Text::make("Button URL")->stacked(),
            Text::make("Button text")->stacked(),

            Heading::make("Button 2"),
            Text::make("Button URL", "button_2_url")->stacked(),
            Text::make("Button text", "button_2_text")->stacked(),

            Heading::make("Settings"),
            Select::make("Colour")
                ->options([
                    "blue" => "Blue",
                    "light-teal" => "Teal",
                    "beige" => "Beige",
                ])
                ->stacked(),
            Boolean::make("Show sun?", "show_sun")->stacked(),
            Boolean::make(
                "Show sun speech bubble?",
                "show_sun_speech_bubble"
            )->stacked(),
            Boolean::make("Show thumb?", "show_thumb")->stacked(),
            Text::make("Speech bubble")
                ->stacked()
                ->help("Leave blank to hide"),
        ];
    }
}

<?php

namespace App\Nova;

use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Oneduo\NovaFileManager\FileManager;
use Outl1ne\NovaSortable\Traits\HasSortableRows;

class TeamMember extends Resource
{
    use HasSortableRows;

    public static string $model = \App\Models\TeamMember::class;

    public static $title = 'name';

    public static $search = [
        'id',
        'name->hy',
        'name->ru',
        'name->en',
    ];

    public static function label(): string
    {
        return 'Team';
    }

    public static function singularLabel(): string
    {
        return 'Team Member';
    }

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Boolean::make('Active', 'is_active')
                ->default(true)
                ->sortable(),

            Text::make('Name', 'name')
                ->translatable()
                ->rules('required', 'max:255'),

            Text::make('Headline', 'headline')
                ->translatable(),

            Textarea::make('Description', 'bio')
                ->translatable(),

            FileManager::make('Photo', 'photo')
                ->nullable()
                ->help('Portrait, about 4:5. Without a photo the card shows the initials.'),
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Page;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Json;
use MoonShine\Support\ListOf;
use MoonShine\Laravel\Enums\Action;
use MoonShine\UI\Actions\Action as MoonShineAction;

/**
 * @extends ModelResource<Page>
 */
class PageResource extends ModelResource
{
    protected string $model = Page::class;

    protected string $title = 'Pages';

    public function getTitle(): string
    {
        return 'Pages';
    }

    protected array $with = [];

    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')->sortable(),
            Text::make('Slug', 'slug')->sortable(),
            Select::make('Template', 'template'),
            Switcher::make('Active', 'is_active')->sortable(),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')
                ->required()
                ->sortable(),
            Text::make('Slug', 'slug')
                ->sortable(),
            Textarea::make('Content', 'content')
                ->required(),
            Select::make('Template', 'template')
                ->options([
                    'default' => 'Default',
                    'about' => 'About Page',
                    'services' => 'Services Page',
                    'contact' => 'Contact Page',
                    'blog' => 'Blog Page',
                    'custom' => 'Custom',
                ])
                ->default('default'),
            Switcher::make('Active', 'is_active')
                ->sortable(),
            Text::make('Meta Title', 'meta_title'),
            Textarea::make('Meta Description', 'meta_description'),
            Json::make('Custom Fields', 'custom_fields')
                ->fields([
                    Text::make('Key'),
                    Textarea::make('Value'),
                ]),
        ];
    }

    public function rules(mixed $item): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,' . ($item->id ?? ''),
            'content' => 'required|string',
            'template' => 'required|string',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'custom_fields' => 'nullable|array',
        ];
    }

    public function search(): array
    {
        return ['title', 'content', 'slug'];
    }

    public function filters(): array
    {
        return [
            Select::make('Template', 'template')
                ->options([
                    'default' => 'Default',
                    'about' => 'About Page',
                    'services' => 'Services Page',
                    'contact' => 'Contact Page',
                    'blog' => 'Blog Page',
                    'custom' => 'Custom',
                ])
                ->nullable(),
            Switcher::make('Active', 'is_active'),
        ];
    }

    protected function activeActions(): ListOf
    {
        return new ListOf(Action::class, [
            Action::CREATE,
            Action::VIEW,
            Action::UPDATE,
            Action::DELETE,
            Action::MASS_DELETE,
        ]);
    }

    public function actions(): array
    {
        return [
            MoonShineAction::make('Page Builder', function (Model $item) {
                return redirect()->route('admin.page-builder', $item->id);
            })
                ->icon('heroicons.squares-plus')
                ->showInLine()
                ->showInDropdown()
                ->primary(),
        ];
    }

    public function getEditUrl(Model $item): string
    {
        return route('admin.page-builder', $item->id);
    }

    public function onUpdate(Model $item): Model
    {
        // Redirect to page builder instead of updating
        return redirect()->route('admin.page-builder', $item->id);
    }

    public function onEdit(Model $item): Model
    {
        // Redirect to page builder instead of editing
        return redirect()->route('admin.page-builder', $item->id);
    }
}

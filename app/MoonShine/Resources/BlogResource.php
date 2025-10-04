<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Blog;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\TinyMce;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Tags;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Date;
use MoonShine\Support\ListOf;
use MoonShine\Laravel\Enums\Action;
use MoonShine\Support\Enums\Color;
use MoonShine\UI\Components\ActionButton;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\UI\Components\TableBuilder;
use MoonShine\UI\Components\FlexibleRender;
use MoonShine\UI\Components\Collapse;
use MoonShine\UI\Components\Tabs;
use MoonShine\UI\Components\Tab;

/**
 * @extends ModelResource<Blog>
 */
class BlogResource extends ModelResource
{
    protected string $model = Blog::class;

    protected string $title = 'Blog Posts';

    protected array $with = [];

    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')->sortable(),
            Image::make('Featured Image', 'featured_image'),
            Select::make('Category', 'category'),
            Switcher::make('Published', 'is_published')->sortable(),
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
                ->sortable()
                ->hideOnIndex(),
            Textarea::make('Excerpt', 'excerpt')
                ->hideOnIndex(),
            TinyMce::make('Content', 'content')
                ->required()
                ->hideOnIndex(),
            Image::make('Featured Image', 'featured_image')
                ->disk('public')
                ->dir('blog')
                ->allowedExtensions(['jpg', 'jpeg', 'png', 'webp']),
            Select::make('Category', 'category')
                ->options([
                    'pest-control' => 'Pest Control',
                    'tips' => 'Tips & Advice',
                    'seasonal' => 'Seasonal',
                    'news' => 'Company News',
                    'diy' => 'DIY Solutions',
                ])
                ->nullable(),
            Tags::make('Tags', 'tags')
                ->hideOnIndex(),
            Switcher::make('Published', 'is_published')
                ->sortable(),
            Date::make('Published At', 'published_at')
                ->format('Y-m-d H:i:s')
                ->hideOnIndex(),
            Text::make('Meta Title', 'meta_title')
                ->hideOnIndex(),
            Textarea::make('Meta Description', 'meta_description')
                ->hideOnIndex(),
        ];
    }

    public function rules(mixed $item): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug,' . ($item->id ?? ''),
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'category' => 'nullable|string',
            'tags' => 'nullable|array',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'featured_image' => 'nullable|string',
        ];
    }

    public function search(): array
    {
        return ['title', 'content', 'category'];
    }

    public function filters(): array
    {
        return [
            Select::make('Category', 'category')
                ->options([
                    'pest-control' => 'Pest Control',
                    'tips' => 'Tips & Advice',
                    'seasonal' => 'Seasonal',
                    'news' => 'Company News',
                    'diy' => 'DIY Solutions',
                ])
                ->nullable(),
            Switcher::make('Published', 'is_published'),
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
}

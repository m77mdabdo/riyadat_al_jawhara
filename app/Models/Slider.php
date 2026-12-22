<?php

namespace App\Models;

use App\Filament\Support\ImageUpload;
use App\Models\Concerns\HasActiveScope;
use App\Models\Concerns\HasLocalizedAttributes;
use App\Models\Concerns\LogsAdminActivity;
use App\Models\Contracts\HasPublicUrl;
use Database\Factories\SliderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @property-read string $title
 * @property-read string|null $subtitle
 * @property-read string|null $button_text
 */
class Slider extends Model implements HasMedia, HasPublicUrl
{
    /** @use HasFactory<SliderFactory> */
    use HasActiveScope, HasFactory, HasLocalizedAttributes, InteractsWithMedia, LogsAdminActivity, SoftDeletes;

    /**
     * Bilingual fields (see HasLocalizedAttributes): field => value when both languages are empty.
     *
     * @var array<string, string|null>
     */
    protected array $localized = [
        'title' => '',
        'subtitle' => null,
        'button_text' => null,
    ];

    protected $fillable = [
        'title_ar',
        'title_en',
        'subtitle_ar',
        'subtitle_en',
        'button_text_ar',
        'button_text_en',
        'button_link',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile()->acceptsMimeTypes(ImageUpload::MIME_TYPES);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->nonQueued()->width(400)->height(300);
        $this->addMediaConversion('medium')->nonQueued()->width(1200)->height(700);
        $this->addMediaConversion('hero')->nonQueued()->fit(Fit::Max, 1920, 1080)->format('webp')->quality(80);
        // Smaller copies so phones and tablets don't download the 1920px hero.
        foreach (self::HERO_WIDTHS as $name => $width) {
            $this->addMediaConversion($name)->nonQueued()->fit(Fit::Max, $width, $width)->format('webp')->quality(78);
        }
    }

    /** Responsive hero copies: conversion name => max width. */
    public const HERO_WIDTHS = ['hero-640' => 640, 'hero-1024' => 1024, 'hero-1440' => 1440];

    /**
     * srcset for this slide's hero, built only from copies that exist, so
     * images uploaded before these conversions keep working until
     * media-library:regenerate is run. Null when there is nothing to offer.
     */
    public function heroImageSrcset(): ?string
    {
        $media = $this->getFirstMedia('image');

        if (! $media || ! $media->hasGeneratedConversion('hero')) {
            return null;
        }

        $sources = collect(self::HERO_WIDTHS)
            ->filter(fn (int $width, string $name) => $media->hasGeneratedConversion($name))
            ->map(fn (int $width, string $name) => $media->getUrl($name).' '.$width.'w')
            ->push($media->getUrl('hero').' 1920w');

        return $sources->count() > 1 ? $sources->implode(', ') : null;
    }

    /**
     * Full-width hero background for this slide, or null when the slide has no
     * image (the hero then falls back to the default video/poster). Media
     * uploaded before the 'hero' conversion existed uses the original file.
     */
    public function heroImageUrl(): ?string
    {
        $media = $this->getFirstMedia('image');

        if (! $media) {
            return null;
        }

        return $media->hasGeneratedConversion('hero') ? $media->getUrl('hero') : $media->getUrl();
    }

    public function publicUrl(?string $locale = null): ?string
    {
        return $this->is_active ? route('home', ['locale' => $locale ?? app()->getLocale()]) : null;
    }
}

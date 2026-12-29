<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\StoneCategory;
use App\Models\StoneType;
use App\Models\Testimonial;
use App\Support\FragmentCache;
use App\Support\HomeSections;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Everything below the hero is visitor-independent: render it once per
        // locale and reuse it until content changes (FragmentCache::flush()).
        $sections = FragmentCache::remember('home.sections', fn () => view('home.sections', [
            'services' => Service::active()->ordered()->with('media')->when(HomeSections::count('services'), fn ($query, $count) => $query->take($count))->get(),
            'featuredProjects' => Project::active()->featured()->ordered()->with('media')->take(HomeSections::count('projects'))->get(),
            'stoneTypes' => StoneType::active()->ordered()->with('media')->take(HomeSections::count('stones'))->get(),
            'testimonials' => Testimonial::active()->ordered()->with('media')->get(),
            'faqs' => Faq::active()->ordered()->take(HomeSections::count('faq'))->get(),
            'stoneCategories' => StoneCategory::withActiveStones()->ordered()->with('media')
                ->withCount(['stoneTypes' => fn ($query) => $query->active()])
                ->get(),
            'settings' => Setting::current(),
        ])->render());

        return view('home', [
            'sliders' => Slider::active()->ordered()->with('media')->get(),
            'settings' => Setting::current(),
            'sections' => $sections,
        ]);
    }
}

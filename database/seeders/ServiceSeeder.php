<?php

namespace Database\Seeders;

// STOCK PHOTO — cover images below are sourced live from Pexels via
// App\Services\StockMediaFetcher (free for commercial use, no attribution
// required per their license terms as of 2026-07). Replace with real JRA
// project/site photography before final handoff.

use App\Models\Service;
use App\Services\StockMediaFetcher;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(StockMediaFetcher $fetcher): void
    {
        $services = [
            [
                'name_ar' => 'توريد الحجر',
                'name_en' => 'Stone Supply',
                'icon' => 'heroicon-o-truck',
                'description_ar' => 'نوفر الحجر الطبيعي السعودي مثل حجر الرياض وحجر القصيم وبازلت المدينة بمواصفات دقيقة تناسب مشروعك.',
                'description_en' => 'We supply Saudi natural stone such as Riyadh stone, Qassim stone and Madinah basalt, with precise specifications for your project.',
                'order' => 1,
                'search' => 'natural stone quarry slabs',
            ],
            [
                'name_ar' => 'تركيب الحجر الطبيعي',
                'name_en' => 'Natural Stone Installation',
                'icon' => 'heroicon-o-wrench-screwdriver',
                'description_ar' => 'فريق فني متخصص في تركيب الحجر الطبيعي للواجهات والأسوار والجدران والأرضيات الخارجية بدقة واحترافية.',
                'description_en' => 'A specialised team that installs natural stone on facades, boundary walls, walls and outdoor paving with precision and care.',
                'order' => 2,
                'search' => 'stone mason facade installation',
            ],
            [
                'name_ar' => 'تصميم الواجهات الحجرية',
                'name_en' => 'Facade Design',
                'icon' => 'heroicon-o-building-office-2',
                'description_ar' => 'تصميم وتنفيذ واجهات حجرية عصرية تعكس الفخامة والهوية المعمارية لمشروعك.',
                'description_en' => 'Designing and executing modern stone facades that reflect luxury and the architectural identity of your project.',
                'order' => 3,
                'search' => 'modern stone building facade',
            ],
            [
                'name_ar' => 'ديكورات حجرية داخلية',
                'name_en' => 'Interior Stone Decor',
                'icon' => 'heroicon-o-sparkles',
                'description_ar' => 'حلول ديكور بالحجر الطبيعي للجدران والمداخل وأماكن الاستقبال والمجالس.',
                'description_en' => 'Decor in natural stone for feature walls, entrances, reception areas and majlis rooms.',
                'order' => 4,
                'search' => 'interior stone decor luxury',
            ],
        ];

        foreach ($services as $service) {
            $search = $service['search'];
            unset($service['search']);

            $record = Service::updateOrCreate(['name_en' => $service['name_en']], $service + ['is_active' => true]);

            // Skip live API calls during tests (see phpunit.xml APP_ENV=testing).
            if (! app()->environment('testing') && $record->getMedia('cover')->isEmpty()) {
                foreach ($fetcher->fetchPhotos($search, 'pexels', 1) as $path) {
                    $record->addMedia($path)->toMediaCollection('cover');
                }
            }
        }
    }
}

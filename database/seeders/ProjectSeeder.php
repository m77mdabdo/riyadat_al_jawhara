<?php

namespace Database\Seeders;

// STOCK PHOTO — all project imagery below (cover/before/after/gallery) is
// sourced live from Pexels via App\Services\StockMediaFetcher (free for
// commercial use, no attribution required per their license terms as of
// 2026-07). These are illustrative stand-ins, NOT real before/after photos
// of the same location -- replace with JRA's actual completed-project
// photography before final handoff.

use App\Models\Project;
use App\Models\Service;
use App\Models\StoneType;
use App\Services\StockMediaFetcher;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(StockMediaFetcher $fetcher): void
    {
        $installation = Service::where('name_en', 'Natural Stone Installation')->first();
        $facade = Service::where('name_en', 'Facade Design')->first();
        $interior = Service::where('name_en', 'Interior Stone Decor')->first();

        $carrara = StoneType::where('name_en', 'Riyadh White Stone')->first();
        $hashemi = StoneType::where('name_en', 'Hashemi Stone')->first();
        $basalt = StoneType::where('name_en', 'Madinah Basalt')->first();
        $yellow = StoneType::where('name_en', 'Riyadh Yellow Stone')->first();

        $projects = [
            [
                'title_ar' => 'فيلا خاصة - حي الملقا',
                'title_en' => 'Private Villa - Al Malqa District',
                'description_ar' => 'تكسية واجهات فيلا سكنية بحجر الرياض الأبيض.',
                'description_en' => 'Riyadh white stone cladding for the facades of a private villa.',
                'location_ar' => 'الرياض',
                'location_en' => 'Riyadh',
                'client_name' => 'Al Malqa Residence',
                'service_id' => $installation?->id,
                'stone_type_id' => $carrara?->id,
                'completed_at' => '2025-11-10',
                'is_featured' => true,
                'search' => ['cover' => 'white stone villa facade', 'before' => 'villa construction concrete', 'after' => 'limestone villa exterior', 'gallery' => 'stone villa facade detail'],
            ],
            [
                'title_ar' => 'واجهة برج تجاري - حي الملز',
                'title_en' => 'Commercial Tower Facade - Al Malaz District',
                'description_ar' => 'تصميم وتنفيذ واجهة خارجية بحجر هاشمي لبرج تجاري من 8 طوابق.',
                'description_en' => 'Design and execution of a Hashemi stone exterior facade for an 8-story commercial tower.',
                'location_ar' => 'الرياض',
                'location_en' => 'Riyadh',
                'client_name' => 'Al Malaz Tower',
                'service_id' => $facade?->id,
                'stone_type_id' => $hashemi?->id,
                'completed_at' => '2025-08-22',
                'is_featured' => true,
                'search' => ['cover' => 'modern stone office building facade', 'before' => 'building construction scaffolding', 'after' => 'stone facade building exterior', 'gallery' => 'stone building facade close up'],
            ],
            [
                'title_ar' => 'سور ومدخل فيلا - حي الشاطئ',
                'title_en' => 'Villa Wall and Entrance - Al Shati District',
                'description_ar' => 'تكسية سور ومدخل فيلا بحجر الرياض الأصفر.',
                'description_en' => 'Riyadh yellow stone cladding for a villa boundary wall and entrance.',
                'location_ar' => 'جدة',
                'location_en' => 'Jeddah',
                'client_name' => 'Private Client',
                'service_id' => $interior?->id,
                'stone_type_id' => $yellow?->id,
                'completed_at' => '2026-02-14',
                'is_featured' => false,
                'search' => ['cover' => 'yellow stone wall entrance', 'before' => 'house wall construction', 'after' => 'stone boundary wall', 'gallery' => 'limestone entrance gate'],
            ],
            [
                'title_ar' => 'ساحة خارجية لمعرض - الدمام',
                'title_en' => 'Showroom Forecourt - Dammam',
                'description_ar' => 'تبليط ساحة خارجية لمعرض بالبازلت.',
                'description_en' => 'Basalt paving for the outdoor forecourt of a showroom.',
                'location_ar' => 'الدمام',
                'location_en' => 'Dammam',
                'client_name' => 'Premium Motors',
                'service_id' => $installation?->id,
                'stone_type_id' => $basalt?->id,
                'completed_at' => '2025-05-30',
                'is_featured' => false,
                'search' => ['cover' => 'basalt stone paving', 'before' => 'empty concrete forecourt', 'after' => 'dark stone plaza paving', 'gallery' => 'basalt paving detail'],
            ],
            [
                'title_ar' => 'واجهة مسجد - حي النرجس',
                'title_en' => 'Mosque Facade - Al Narjis District',
                'description_ar' => 'تصميم وتركيب واجهة حجرية تراثية لمسجد حي.',
                'description_en' => 'Design and installation of a heritage-style stone facade for a neighborhood mosque.',
                'location_ar' => 'الرياض',
                'location_en' => 'Riyadh',
                'client_name' => 'Al Narjis Mosque Committee',
                'service_id' => $facade?->id,
                'stone_type_id' => $hashemi?->id,
                'completed_at' => '2024-12-05',
                'is_featured' => true,
                'search' => ['cover' => 'islamic mosque stone facade', 'before' => 'building construction site', 'after' => 'mosque stone facade exterior', 'gallery' => 'mosque architecture stone'],
            ],
            [
                'title_ar' => 'جدار حجري لصالة استقبال فندق - مكة المكرمة',
                'title_en' => 'Stone Feature Wall for a Hotel Lobby - Makkah',
                'description_ar' => 'جدار ديكوري بالحجر الطبيعي لصالة استقبال فندق.',
                'description_en' => 'A natural stone feature wall for a hotel reception lobby.',
                'location_ar' => 'مكة المكرمة',
                'location_en' => 'Makkah',
                'client_name' => 'Grand Makkah Hotel',
                'service_id' => $interior?->id,
                'stone_type_id' => $carrara?->id,
                'completed_at' => '2025-09-18',
                'is_featured' => false,
                'search' => ['cover' => 'hotel lobby stone wall', 'before' => 'empty hotel lobby construction', 'after' => 'hotel lobby natural stone wall', 'gallery' => 'stone feature wall interior'],
            ],
        ];

        foreach ($projects as $order => $project) {
            $search = $project['search'];
            unset($project['search']);

            $record = Project::updateOrCreate(
                ['title_en' => $project['title_en']],
                $project + ['is_active' => true, 'order' => $order + 1]
            );

            // Skip live API calls during tests (see phpunit.xml APP_ENV=testing).
            if (! app()->environment('testing') && $record->getMedia('cover')->isEmpty()) {
                foreach ($fetcher->fetchPhotos($search['cover'], 'pexels', 1) as $path) {
                    $record->addMedia($path)->toMediaCollection('cover');
                }

                foreach ($fetcher->fetchPhotos($search['before'], 'pexels', 1) as $path) {
                    $record->addMedia($path)->toMediaCollection('before');
                }

                foreach ($fetcher->fetchPhotos($search['after'], 'pexels', 1) as $path) {
                    $record->addMedia($path)->toMediaCollection('after');
                }

                foreach ($fetcher->fetchPhotos($search['gallery'], 'pexels', 2) as $path) {
                    $record->addMedia($path)->toMediaCollection('gallery');
                }
            }
        }
    }
}

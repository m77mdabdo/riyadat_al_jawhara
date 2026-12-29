<?php

namespace Database\Seeders;

// STOCK PHOTO — stone type cover/gallery images below are sourced live from
// Pexels/Pixabay via App\Services\StockMediaFetcher (free for commercial use,
// no attribution required per their license terms as of 2026-07). Replace
// with real photos of JRA's actual stone inventory before final handoff.

use App\Models\StoneCategory;
use App\Models\StoneType;
use App\Services\StockMediaFetcher;
use Illuminate\Database\Seeder;

class StoneCategorySeeder extends Seeder
{
    public function run(StockMediaFetcher $fetcher): void
    {
        // Saudi natural stones only (the company works in natural stone, not
        // marble, granite or quartz). Descriptions stick to what public
        // sources say about each stone; no invented technical figures.
        $categories = [
            [
                'name_ar' => 'الحجر الجيري السعودي',
                'name_en' => 'Saudi Limestone',
                'order' => 1,
                'types' => [
                    [
                        'name_ar' => 'حجر الرياض الأبيض',
                        'name_en' => 'Riyadh White Stone',
                        'origin_ar' => 'محلي - منطقة الرياض',
                        'origin_en' => 'Local - Riyadh region',
                        'origin_type' => 'local',
                        'description_ar' => 'حجر جيري سعودي من منطقة الرياض بلون أبيض نقي، تظهر فيه أحيانًا عروق رمادية أو ذهبية خفيفة. لونه الفاتح يناسب واجهات المباني في مناخ المملكة.',
                        'description_en' => 'A Saudi limestone from the Riyadh region with a clean white colour, sometimes marked by light grey or golden veins. Its pale tone suits building facades in the Saudi climate.',
                        'search' => 'white limestone facade',
                    ],
                    [
                        'name_ar' => 'حجر الرياض الأصفر',
                        'name_en' => 'Riyadh Yellow Stone',
                        'origin_ar' => 'محلي - منطقة الرياض',
                        'origin_en' => 'Local - Riyadh region',
                        'origin_type' => 'local',
                        'description_ar' => 'حجر جيري أصفر دافئ من منطقة الرياض، ارتبط بالعمارة التراثية في المملكة، ويُستخدم في الواجهات والأسوار والعناصر المعمارية.',
                        'description_en' => 'A warm yellow limestone from the Riyadh region, closely tied to the Kingdom\'s heritage architecture and used for facades, boundary walls and architectural details.',
                        'search' => 'yellow limestone wall',
                    ],
                    [
                        'name_ar' => 'حجر الرياض البيج',
                        'name_en' => 'Riyadh Beige Stone',
                        'origin_ar' => 'محلي - جبال طويق، الرياض',
                        'origin_en' => 'Local - Jabal Tuwayq, Riyadh',
                        'origin_type' => 'local',
                        'description_ar' => 'حجر جيري بلون بيج كريمي من جبال طويق في منطقة الرياض، شائع في تكسية الواجهات الخارجية والجدران.',
                        'description_en' => 'A creamy beige limestone from Jabal Tuwayq in the Riyadh region, widely used to clad exterior facades and walls.',
                        'search' => 'beige limestone facade',
                    ],
                    [
                        'name_ar' => 'حجر القصيم الأبيض',
                        'name_en' => 'Qassim White Stone',
                        'origin_ar' => 'محلي - منطقة القصيم',
                        'origin_en' => 'Local - Qassim region',
                        'origin_type' => 'local',
                        'description_ar' => 'حجر سعودي فاتح اللون من منطقة القصيم، يعكس حرارة الشمس ويمنح الواجهة مظهرًا بسيطًا ونظيفًا.',
                        'description_en' => 'A light-coloured Saudi stone from the Qassim region that reflects the sun\'s heat and gives a facade a simple, clean look.',
                        'search' => 'white stone villa facade',
                    ],
                ],
            ],
            [
                'name_ar' => 'بازلت',
                'name_en' => 'Basalt',
                'order' => 2,
                'types' => [
                    [
                        'name_ar' => 'بازلت المدينة المنورة',
                        'name_en' => 'Madinah Basalt',
                        'origin_ar' => 'محلي - حرات المدينة المنورة',
                        'origin_en' => 'Local - Madinah volcanic fields (harrats)',
                        'origin_type' => 'local',
                        'description_ar' => 'حجر بركاني داكن من حرات المدينة المنورة، بُنيت به المنازل والأسوار والمعالم عبر التاريخ، ويُستخدم اليوم في الساحات والممرات والواجهات. وهو أول حجر سعودي يعتمده الاتحاد الدولي للعلوم الجيولوجية ضمن الأحجار التراثية العالمية.',
                        'description_en' => 'A dark volcanic stone from the harrats around Madinah, used for centuries in houses, walls and landmarks and today in plazas, walkways and facades. It is the first Saudi stone listed by the International Union of Geological Sciences as a Global Heritage Stone.',
                        'search' => 'black basalt stone wall',
                    ],
                ],
            ],
            [
                'name_ar' => 'حجر طبيعي',
                'name_en' => 'Natural Stone',
                'order' => 3,
                'types' => [
                    [
                        'name_ar' => 'حجر هاشمي',
                        'name_en' => 'Hashemi Stone',
                        'origin_ar' => 'محلي - السعودية',
                        'origin_en' => 'Local - Saudi Arabia',
                        'description_ar' => 'حجر طبيعي سعودي شهير للواجهات الخارجية، يجمع بين المتانة والمظهر التراثي.',
                        'description_en' => 'A well-known Saudi natural stone for exterior facades, combining durability with a heritage look.',
                        'search' => 'beige natural stone facade texture',
                    ],
                ],
            ],
        ];

        foreach ($categories as $category) {
            $types = $category['types'];
            unset($category['types']);

            $cat = StoneCategory::updateOrCreate(['name_en' => $category['name_en']], $category);

            foreach ($types as $order => $type) {
                $search = $type['search'];
                unset($type['search']);

                $stoneType = StoneType::updateOrCreate(
                    ['name_en' => $type['name_en']],
                    $type + [
                        'stone_category_id' => $cat->id,
                        'is_active' => true,
                        'order' => $order + 1,
                    ]
                );

                // Skip live API calls during tests (see phpunit.xml APP_ENV=testing).
                if (! app()->environment('testing') && $stoneType->getMedia('cover')->isEmpty()) {
                    $photos = $fetcher->fetchPhotos($search, 'pexels', 3);

                    if ($photos !== []) {
                        $stoneType->addMedia(array_shift($photos))->toMediaCollection('cover');
                    }

                    foreach ($photos as $photo) {
                        $stoneType->addMedia($photo)->toMediaCollection('gallery');
                    }
                }
            }
        }
    }
}

<x-layout page="stones" :title="__('site.stones.title')" :description="__('site.stones.meta_description')" :breadcrumbs="[['name' => __('site.stones.title'), 'url' => route('stones.index')]]">
    <x-page-header page="stones" :title="__('site.stones.title')" :subtitle="__('site.stones.meta_description')" texture="texture-quartz">
        <div class="mt-6">
            <x-button :href="route('stones.catalogue')" variant="outline" target="_blank" rel="noopener">
                <x-heroicon-o-arrow-down-tray class="h-4 w-4" aria-hidden="true" /> {{ __('site.catalogue.download') }}
            </x-button>
        </div>
    </x-page-header>

    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{
            active: 0,
            stones: [
                @foreach ($stoneTypes as $stoneType)
                {
                    name: @js($stoneType->name),
                    origin: @js($stoneType->origin),
                    description: @js(\Illuminate\Support\Str::limit($stoneType->description, 200)),
                    image: @js(($cover = $stoneType->getFirstMedia('cover')) ? ($cover->hasGeneratedConversion('medium') ? $cover->getUrl('medium') : $cover->getUrl()) : null),
                    url: @js(route('stones.show', $stoneType)),
                },
                @endforeach
            ],
        }">
        @if ($stoneTypes->isNotEmpty())
            <div x-ref="preview" class="mb-12 grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 lg:items-center scroll-mt-24" aria-live="polite">
                <div class="aspect-[4/3] rounded-xl overflow-hidden bg-stone-200 relative">
                    <template x-for="(stone, index) in stones" :key="index">
                        <div x-show="active === index" x-cloak x-transition.opacity.duration.300ms class="absolute inset-0">
                            {{-- Stones without a cover show the same placeholder as the cards (no empty/broken <img>). --}}
                            <template x-if="stone.image">
                                <img :src="stone.image" :alt="stone.name" width="1200" height="700" decoding="async" class="h-full w-full object-cover saturate-[0.92] contrast-[1.03] sepia-[0.04]">
                            </template>
                            <template x-if="! stone.image">
                                <x-image-placeholder class="h-full w-full" />
                            </template>
                        </div>
                    </template>
                </div>
                {{-- Panels share one grid cell, so the box always fits the longest text
                     instead of relying on a fixed min-height (text can't overflow). --}}
                <div class="grid">
                    <template x-for="(stone, index) in stones" :key="index">
                        <div x-show="active === index" x-cloak x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="col-start-1 row-start-1 min-w-0">
                            <p class="text-sm font-semibold text-stone-600" x-show="stone.origin" x-text="stone.origin"></p>
                            <h2 class="text-section-title font-bold text-charcoal mt-1 break-words" x-text="stone.name"></h2>
                            <p class="mt-4 text-stone-600 leading-prose break-words" x-text="stone.description"></p>
                            <a :href="stone.url" class="inline-flex min-h-11 items-center gap-1 mt-4 text-sm font-semibold text-charcoal hover:underline">
                                {{ __('site.common.view_details') }} <x-heroicon-o-arrow-right class="h-4 w-4 rtl:rotate-180" aria-hidden="true" />
                            </a>
                        </div>
                    </template>
                </div>
            </div>
        @endif

        @php
            $keptFilters = array_filter($activeFilters);
        @endphp

        @if ($activeCategoryModel && ($activeCategoryModel->description || $activeCategoryModel->getFirstMedia('cover')))
            {{-- Category landing section --}}
            <div class="mb-10 grid grid-cols-1 md:grid-cols-5 gap-6 items-center rounded-xl border border-sand-200 bg-sand-100 p-4 sm:p-6">
                @if ($activeCategoryModel->getFirstMedia('cover'))
                    <div class="md:col-span-2 aspect-[4/3] overflow-hidden rounded-lg">
                        <x-media-image :model="$activeCategoryModel" conversion="medium" :alt="$activeCategoryModel->name" sizes="(min-width: 768px) 40vw, 100vw" class="h-full w-full" />
                    </div>
                @endif
                <div @class(['md:col-span-3' => $activeCategoryModel->getFirstMedia('cover'), 'md:col-span-5' => ! $activeCategoryModel->getFirstMedia('cover')])>
                    <h2 class="text-section-title font-bold text-charcoal break-words">{{ $activeCategoryModel->name }}</h2>
                    <x-motif.najdi-band variant="underline" class="mt-3" />
                    @if ($activeCategoryModel->description)
                        <p class="mt-4 text-stone-700 leading-prose break-words">{{ $activeCategoryModel->description }}</p>
                    @endif
                </div>
            </div>
        @endif

        <div class="flex flex-wrap gap-2 mb-6">
            <a href="{{ route('stones.index', $keptFilters) }}" class="inline-flex min-h-11 items-center px-4 py-2 rounded-full text-sm font-medium {{ $activeCategory === '' ? 'bg-charcoal text-cream' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-100' }}">
                {{ __('site.common.all') }}
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('stones.index', $keptFilters + ['stone_category' => $category->slug]) }}" class="inline-flex min-h-11 items-center px-4 py-2 rounded-full text-sm font-medium {{ $activeCategory === $category->slug ? 'bg-charcoal text-cream' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-100' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if ($filterOptions->isNotEmpty() || $originOptions->isNotEmpty())
            <form method="GET" action="{{ route('stones.index') }}" class="mb-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end" aria-label="{{ __('site.stones.filter_by') }}">
                @if ($activeCategory !== '')
                    <input type="hidden" name="stone_category" value="{{ $activeCategory }}">
                @endif

                @foreach ($attributeFilters as $param => $type)
                    @if ($filterOptions->has($type))
                        <div>
                            <label for="filter-{{ $param }}" class="block text-sm font-medium text-charcoal mb-1">{{ __('site.stones.'.$param) }}</label>
                            <select name="{{ $param }}" id="filter-{{ $param }}" onchange="this.form.submit()" class="w-full min-h-11 rounded-md border-stone-500 px-3 py-2.5 text-base sm:text-sm text-charcoal focus:border-charcoal focus:ring-charcoal">
                                <option value="">{{ __('site.stones.any') }}</option>
                                @foreach ($filterOptions->get($type) as $option)
                                    <option value="{{ $option->slug }}" @selected($activeFilters[$param] === $option->slug)>{{ $option->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endforeach

                @if ($originOptions->isNotEmpty())
                    <div>
                        <label for="filter-origin" class="block text-sm font-medium text-charcoal mb-1">{{ __('site.stones.origin_type') }}</label>
                        <select name="origin" id="filter-origin" onchange="this.form.submit()" class="w-full min-h-11 rounded-md border-stone-500 px-3 py-2.5 text-base sm:text-sm text-charcoal focus:border-charcoal focus:ring-charcoal">
                            <option value="">{{ __('site.stones.any') }}</option>
                            @foreach ($originOptions as $originOption)
                                <option value="{{ $originOption }}" @selected($activeFilters['origin'] === $originOption)>{{ __('site.common.'.$originOption) }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="flex items-center gap-4">
                    <noscript><button type="submit" class="rounded-md bg-charcoal text-cream px-5 py-2.5 text-sm font-semibold">{{ __('site.common.filter') }}</button></noscript>
                    @if ($keptFilters !== [])
                        <a href="{{ route('stones.index', array_filter(['stone_category' => $activeCategory])) }}" class="inline-flex min-h-11 items-center text-sm font-medium text-stone-600 hover:text-charcoal">{{ __('site.stones.clear_filters') }} &times;</a>
                    @endif
                </div>
            </form>
        @endif

        <p class="sr-only" role="status">{{ __('site.stones.results_count', ['count' => $stoneTypes->count()]) }}</p>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse ($stoneTypes as $index => $stoneType)
                <button type="button" @click="active = {{ $index }}; if ($refs.preview && $refs.preview.getBoundingClientRect().top < 80) $refs.preview.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' })" class="group relative block aspect-[4/5] overflow-hidden rounded-xl bg-stone-100 text-start text-cream ring-offset-2 ring-offset-cream transition-all motion-reduce:transition-none" :class="active === {{ $index }} ? 'ring-2 ring-gold-600 shadow-lg' : 'hover:shadow-lg'" :aria-pressed="active === {{ $index }}">
                    <x-media-image :model="$stoneType" conversion="thumb" :alt="$stoneType->name" sizes="(min-width: 1024px) 25vw, (min-width: 640px) 33vw, 50vw" class="h-full w-full" img-class="group-hover:scale-[1.06] transition-transform duration-700 motion-reduce:transition-none motion-reduce:group-hover:scale-100" />
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-night/90 via-night/55 to-transparent px-4 pb-4 pt-12">
                        <h2 class="font-bold text-base leading-snug break-words [unicode-bidi:plaintext]">{{ $stoneType->name }}</h2>
                        @if ($stoneType->origin)
                            <p class="mt-0.5 text-sm text-stone-300 break-words">{{ $stoneType->origin }}</p>
                        @endif
                    </div>
                </button>
            @empty
                <p class="text-stone-600 col-span-full text-center py-12">{{ __('site.common.no_results') }}</p>
            @endforelse
        </div>
    </section>
</x-layout>

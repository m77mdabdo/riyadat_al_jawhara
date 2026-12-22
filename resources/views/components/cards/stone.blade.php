{{-- Stone tile: the stone fills the card, its name on a night scrim (design system: Stone card). --}}
@props(['stoneType', 'headingTag' => 'h3'])

<a href="{{ route('stones.show', $stoneType) }}" {{ $attributes->class('group relative block aspect-[4/5] overflow-hidden rounded-xl bg-stone-100 text-cream focus-visible:ring-offset-cream') }}>
    <x-media-image :model="$stoneType" conversion="thumb" :alt="$stoneType->name" sizes="(min-width: 1024px) 25vw, (min-width: 640px) 33vw, 50vw" class="h-full w-full" img-class="group-hover:scale-[1.06] transition-transform duration-700 motion-reduce:transition-none motion-reduce:group-hover:scale-100" />
    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-night/90 via-night/55 to-transparent px-4 pb-4 pt-12">
        <{{ $headingTag }} class="font-bold text-base leading-snug break-words [unicode-bidi:plaintext]">{{ $stoneType->name }}</{{ $headingTag }}>
        @if ($stoneType->origin)
            <p class="mt-0.5 text-sm text-stone-300 break-words">{{ $stoneType->origin }}</p>
        @endif
    </div>
</a>

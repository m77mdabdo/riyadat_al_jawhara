{{-- Eyebrow, title, Najdi underline and subtitle: one definition for every section (design system: Section heading). --}}
@props(['title', 'subtitle' => null, 'eyebrow' => null, 'align' => 'center', 'tag' => 'h2', 'tone' => 'dark'])

<div {{ $attributes->class([
    'max-w-2xl',
    'mx-auto text-center' => $align === 'center',
]) }}>
    @if (filled($eyebrow))
        <p @class(['mb-2 text-sm font-bold ltr:text-xs ltr:tracking-[0.14em]', 'text-gold-700' => $tone === 'dark', 'text-gold-400' => $tone === 'light'])>{{ $eyebrow }}</p>
    @endif
    <{{ $tag }} @class(['text-section-title font-bold break-words', 'text-charcoal' => $tone === 'dark', 'text-cream' => $tone === 'light'])>{{ $title }}</{{ $tag }}>
    <x-motif.najdi-band variant="underline" :tone="$tone === 'light' ? 'light' : 'gold'" @class(['mt-3', 'mx-auto' => $align === 'center']) />
    @if ($subtitle)
        <p @class(['mt-4', 'text-stone-600' => $tone === 'dark', 'text-stone-300' => $tone === 'light'])>{{ $subtitle }}</p>
    @endif
</div>

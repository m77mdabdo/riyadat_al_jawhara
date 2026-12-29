{{-- Title and subtitle: one definition for every section (design system: Section heading).
     The eyebrow prop is accepted for older callers but no longer rendered: a label
     above every heading, and an ornament under it, read as template chrome. --}}
@props(['title', 'subtitle' => null, 'eyebrow' => null, 'align' => 'center', 'tag' => 'h2', 'tone' => 'dark'])

<div {{ $attributes->class([
    'max-w-2xl',
    'mx-auto text-center' => $align === 'center',
]) }}>
    <{{ $tag }} @class(['text-section-title font-bold break-words', 'text-charcoal' => $tone === 'dark', 'text-cream' => $tone === 'light'])>{{ $title }}</{{ $tag }}>
    @if ($subtitle)
        <p @class(['mt-3 text-lg', 'text-stone-600' => $tone === 'dark', 'text-stone-300' => $tone === 'light'])>{{ $subtitle }}</p>
    @endif
</div>

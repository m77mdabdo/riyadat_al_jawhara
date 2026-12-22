{{--
    Al Sadu band: the diamond weave of Bedouin Sadu textiles (UNESCO
    intangible heritage), as inline SVG. One per screen at most: under the
    home hero, on top of the footer. Symmetric, decorative only.
    The pattern id counts per request, so the same page renders the same HTML.
--}}
@php
    $saduCount = (int) request()->attributes->get('sadu-bands', 0) + 1;
    request()->attributes->set('sadu-bands', $saduCount);
    $id = 'sadu-'.$saduCount;
@endphp

<svg {{ $attributes->class('block h-3.5 w-full') }} preserveAspectRatio="none" aria-hidden="true" focusable="false">
    <defs>
        <pattern id="{{ $id }}" width="28" height="14" patternUnits="userSpaceOnUse">
            <rect width="28" height="14" class="fill-night"/>
            <path d="M0 7 7 0 14 7 7 14Z" class="fill-sadu"/>
            <path d="M14 7 21 0 28 7 21 14Z" class="fill-gold-400"/>
            <path d="M4 7 7 4 10 7 7 10Z" class="fill-cream"/>
            <path d="M18 7 21 4 24 7 21 10Z" class="fill-night"/>
        </pattern>
    </defs>
    <rect width="100%" height="100%" fill="url(#{{ $id }})"/>
</svg>

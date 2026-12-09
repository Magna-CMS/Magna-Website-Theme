{{--
    Block: heading — the core view, with one change: level h6 renders as a
    paragraph.

    Every h6 in this site is an eyebrow or a label: the pill above a section
    title, "What's in the box", the footer column titles. As h6 elements they
    jumped the outline from h1/h2 straight to h6, which screen readers and
    Lighthouse report as broken heading order. A styled <p> keeps the look
    and leaves the outline to the headings that are headings.
--}}
@php
    $level = in_array($block['data']['level'] ?? 'h2', ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? ($block['data']['level'] ?? 'h2') : 'h2';
    $align = $block['data']['align'] ?? 'left';
    $text = $block['data']['text'] ?? '';
@endphp
<div class="magna-block magna-block--heading magna-heading magna-heading--{{ $align }}">
    @if($level === 'h6')
        <p class="magna-eyebrow">{{ $text }}</p>
    @else
        <{{ $level }}>{{ $text }}</{{ $level }}>
    @endif
</div>

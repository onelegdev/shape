@blaze(fold: true)

{{--
    The layout of a set of checkboxes. Stacked or side by side, and nothing else.

    It sits inside the fieldset rather than being one, and that is what lets the
    row exist at all. The field lays out its own children in a column — the
    `<legend>` first, then whatever follows — so turning the field itself
    sideways would put the legend in the row with the boxes. A wrapper of its own
    keeps the legend above and moves only the checkboxes.

    No `role="group"` and no `label`. The fieldset around it is already the
    group and the legend already names it; a second group nested inside the
    first would be announced twice and mean nothing more.

    A row wraps. Five days fit across a form, seven may not, and a row that runs
    off the edge is worse than one that breaks onto a second line. The column gap
    is wider than the row gap because the boxes beside each other need to read
    as separate choices, and the lines above each other already do.

    The gaps are written at zero specificity, so a `gap-*` at the call site wins
    on its own.

    A group of cards closes up. Cards carry their own edges, so the separation a
    row of bare boxes needs from a wide gap the cards already have; a 24px gap
    between bordered surfaces reads as two sets rather than one. The group
    learns this from its children through `:has()`, so nothing is passed down
    and nothing has to agree.

    A group of pills closes up further, to the gap between badges in a row of
    them, and wraps the same way. Pills keep their own width in a row and in a
    column alike: a chip stretched to the width of a form is a button.

    `@aware` walks past this component to the field, so a checkbox inside it
    still takes its name from `field-name` — nothing here has to pass it on.
--}}

@props([
    'orientation' => 'vertical',
])

@php
$horizontal = $orientation === 'horizontal';

// The bare and the card gaps are exclusive rather than one overriding the
// other: both sit at zero specificity, and two rules that tie would be settled
// by whichever Tailwind happened to emit last.
$bare = '[:where(&:not(:has(>[data-shape-checkbox-card],>[data-shape-checkbox-pill])))]';
$cards = '[:where(&:has(>[data-shape-checkbox-card]))]';
$pills = '[:where(&:has(>[data-shape-checkbox-pill]):not(:has(>[data-shape-checkbox-card])))]';

$classes = Shape::classes()
    ->add('flex')
    ->add($horizontal
        ? "flex-row flex-wrap items-start {$bare}:gap-x-6 {$bare}:gap-y-2"
        : "flex-col {$bare}:gap-2")
    ->add("{$cards}:gap-3")
    ->add("{$pills}:gap-2")

    // Sharing the width is a row's business. In a column the flex axis is the
    // height, and a basis there would stretch every card to 12rem tall.
    ->add($horizontal ? '[&>[data-shape-checkbox-card]]:flex-1 [&>[data-shape-checkbox-card]]:basis-48' : '');
@endphp

<div
    {{ $attributes->class($classes) }}
    data-shape-checkbox-group
    data-shape-orientation="{{ $orientation }}"
>{{ $slot }}</div>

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

    `@aware` walks past this component to the field, so a checkbox inside it
    still takes its name from `field-name` — nothing here has to pass it on.
--}}

@props([
    'orientation' => 'vertical',
])

@php
$horizontal = $orientation === 'horizontal';

$classes = Shape::classes()
    ->add('flex')
    ->add($horizontal
        ? 'flex-row flex-wrap items-start [:where(&)]:gap-x-6 [:where(&)]:gap-y-2'
        : 'flex-col [:where(&)]:gap-2');
@endphp

<div
    {{ $attributes->class($classes) }}
    data-shape-checkbox-group
    data-shape-orientation="{{ $orientation }}"
>{{ $slot }}</div>

@blaze(fold: true)

{{--
    A checkbox and the text that names it, inside one wrapping `<label>`.

    Wrapping is what makes the association: a control inside its own label needs
    no `for` and no `id`, so nothing can drift out of sync and there is nothing
    for a caller to remember. The `id` is still resolved and rendered, because
    `aria-describedby` on the description needs something to point at.

    The box is drawn rather than native — `appearance-none` plus a grid that
    stacks the input and its glyph in one cell, so the tick sits on top of the
    box without absolute positioning or a background-image SVG.

    There is no `indeterminate` prop. Indeterminate is a DOM property, not an
    attribute, so no server-rendered markup can set it; anything claiming to
    would be a prop that quietly does nothing. The glyph and its styling ship
    anyway, so the moment Livewire, Alpine or plain JS sets the property, the
    dash appears.

    `all` makes this the box that ticks every other one in its group — the
    nearest `checkbox.group`, or the fieldset when there is none — and shows the
    dash when only some are ticked. shape.js does the work; here it only marks
    the input and keeps it out of the submission, since a select-all box is a
    control rather than a value: it takes no `name` from the field and no
    `value`.

    `size` moves the box, the tick inside it and the text beside it together. A
    box that grew and left its label at 14px would read as one control set next
    to another, rather than as a larger control.

    `card` draws the whole label as a bordered surface, for a choice that needs
    room to explain itself: a plan, a permission, a feature. The box stays where
    it was and the card around it is the target, so a press anywhere on it
    ticks the box. Ticked, the border takes the tone; focused, the ring moves
    from the box to the card, because a ring around a 16px square inside a
    300px target points at the wrong thing. It is a prop on each box rather
    than one on the group, because `@aware` would accept a `variant` from any
    ancestor that happened to have one.

    `indicator` says where a card draws its box: `start`, `end`, or `none` at
    all. The box moves with `order` rather than in the markup, so the input
    stays first in the label for anything reading it. `none` hides the box from
    sight only — the input is still there, still focusable and still submitted,
    and the card's border and ring are what show it is ticked. Without `card`
    the prop is ignored: a bare label with no box would be text that toggles
    something no one can see.

    `icon` puts a glyph in a card, between the box and the text, so it leads the
    card whichever side the box is on. It is muted at rest and takes the tone
    once the box is ticked, which with `indicator="none"` makes it part of how
    the state shows. `icon-size` follows `size` unless it is named, as it does
    on the alert and the empty state. Like `indicator`, it is a card's alone.

    `pill` draws the label as a chip, for a short choice that sits in a row
    with others: a tag, a filter, a weekday. The box goes out of sight the way
    `indicator="none"` takes it from a card — still focusable, still submitted —
    and the chip shows the state. Ticked, it fills with the tone. An `icon`
    leads the chip and gives its place to a tick once ticked, so the chip
    keeps its width. A chip without one draws no tick: there is nothing for
    it to replace, and a tick that came and went would make the chip grow
    when pressed and pull its neighbours along. The pill is drawn on the
    badge's scale, so a pill and a badge of one size stand the same height.
    There is no room for a `description` in a chip, so it is not drawn, and
    nothing points at it.

    `button` draws the label as a toggle button, for a choice that reads as an
    action pressed on or off: a format, a view, a day in a schedule. It is the
    pill's arrangement on the button's scale — box out of sight, an `icon`
    giving its place to a tick once ticked and no tick without one, no
    description — so a toggle and a button of one size stand the same height. At rest it is
    an `outline` button; ticked, it fills with the tone and takes the edge a
    bordered `primary` button takes. Inside a `checkbox.group` the buttons join
    into one segmented control, the way `button.group` joins buttons.

    `card`, `pill` and `button` are three surfaces for one label, so asking for
    more than one raises rather than picking one in silence.
--}}

@props([
    'label' => null,
    'description' => null,
    'value' => null,
    'tone' => null,
    'size' => 'base',
    'id' => null,
    'all' => false,
    'card' => false,
    'pill' => false,
    'button' => false,
    'indicator' => 'start',
    'icon' => null,
    'iconSize' => null,
])

@aware([
    'fieldName' => null,
])

@php
$surfaces = array_keys(array_filter(['card' => $card, 'pill' => $pill, 'button' => $button]));

if (count($surfaces) > 1) {
    throw new InvalidArgumentException('A checkbox cannot be both a '.implode(' and a ', $surfaces).': they are surfaces for the same label. Pick one.');
}

// A pill and a button hide the box and draw the state on the label itself.
$boxless = $pill || $button;

$field = $attributes->get('name') ?? $fieldName ?? $attributes->whereStartsWith('wire:model')->first();

// A group of checkboxes shares one name, so the value is what separates them.
// The select-all box borrows the name for its id and nothing else.
$controlId = $id ?? match (true) {
    $all => filled($field) ? $field.'-all' : null,
    filled($field) && filled($value) => $field.'-'.$value,
    default => $field,
};
$describedBy = ! $boxless && filled($description) && filled($controlId) ? $controlId.'-description' : null;

$defaults = array_filter([
    'name' => $all ? null : $field,
    'value' => $all ? null : $value,
    'id' => $controlId,
    'aria-describedby' => $describedBy,
    'data-shape-checkbox-all' => $all,
]);

// Five boxes, 12px to 24px, with the tick, the gap and the text moving with
// them. The steps are the control's own rather than the button's: a checkbox is
// a square beside a line of text, and what it has to agree with is the line.
//
// The tick is fetched at one size and drawn at another, which is two words for
// two jobs. The icon scale is 16, 20, 24 and the boxes here are not, so `size`
// picks which drawing is fetched — the 16px solid is a different path from the
// 20px one, not the same one scaled — and the class picks the box it is drawn
// in. That works because an icon's own size class carries zero specificity,
// which is what it is for.
//
// The `pt-0.5` under the wrapper is not in here, because it does not move: half
// the difference between the line and the box is two pixels at every step.
//
// A card's inset moves on the same scale, so a larger box is not left pressed
// against the edge of a card sized for a smaller one.
//
// So does a card's icon, one step behind the text: an icon the height of the
// label's line, not of the label and its description together.
[$boxSize, $glyphBox, $glyphDrawing, $gap, $type, $inset, $iconStep] = match ($size) {
    'xs' => ['size-3', 'size-2.5', 'xs', 'gap-1.5', 'text-xs', 'p-2.5', 'xs'],
    'sm' => ['size-3.5', 'size-3', 'xs', 'gap-2', 'text-sm', 'p-3', 'xs'],
    'lg' => ['size-5', 'size-4', 'sm', 'gap-3', 'text-base', 'p-4', 'sm'],
    'xl' => ['size-6', 'size-5', 'sm', 'gap-3.5', 'text-lg', 'p-5', 'base'],
    default => ['size-4', 'size-3.5', 'xs', 'gap-2.5', 'text-sm', 'p-3.5', 'sm'],
};

$iconSize ??= match (true) {
    $pill => 'xs',
    $button => 'sm',
    default => $iconStep,
};

// A pill's padding, type and gap are the badge's, step for step, so the two
// agree at every size; the border adds the two pixels an `outline` badge adds.
$pillScale = ! $pill ? null : match ($size) {
    'xs' => 'gap-1 px-1.5 py-0 text-2xs',
    'sm' => 'gap-1 px-2 py-0.5 text-2xs',
    'lg' => 'gap-1.5 px-3 py-1 text-sm',
    'xl' => 'gap-2 px-3.5 py-1 text-base',
    default => 'gap-1.5 px-2.5 py-1 text-xs',
};

// A toggle button's height, padding, gap and type are the button's, step for
// step: 24 to 56 pixels, eight apart.
$buttonScale = ! $button ? null : match ($size) {
    'xs' => 'h-6 gap-1 px-2 [:where(&)]:text-xs',
    'sm' => 'h-8 gap-1.5 px-3 [:where(&)]:text-sm',
    'lg' => 'h-12 gap-2 px-5 [:where(&)]:text-base',
    'xl' => 'h-14 gap-2.5 px-6 [:where(&)]:text-lg',
    default => 'h-10 gap-2 px-4 [:where(&)]:text-sm',
};

$box = Shape::classes()
    ->add('peer col-start-1 row-start-1 appearance-none')
    ->add($boxSize.' shrink-0 transition-colors duration-100')
    ->add('[:where(&)]:rounded-[0.25rem]')
    ->add('[:where(&)]:border [:where(&)]:border-shape-300 dark:[:where(&)]:border-shape-600')
    ->add('[:where(&)]:bg-white dark:[:where(&)]:bg-shape-900')
    ->add('checked:border-transparent checked:bg-[var(--shape-tone)]')
    ->add('indeterminate:border-transparent indeterminate:bg-[var(--shape-tone)]')
    ->add($card || $boxless ? 'outline-none' : 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--shape-ring)]')
    ->add('disabled:cursor-not-allowed disabled:opacity-50')
    ->add('aria-invalid:border-shape-danger-500');

// The surface is the card's own, not the `card` component's: that one is an
// elevated panel, and a set of choices stacked on a form wants a flat border
// that the tone can take over. Border, background and radius are written at
// zero specificity, so a rule of your own wins on its own.
//
// A pill's hover on a ticked chip is written with one more `:has()` than the
// plain hover, so the ticked paint wins it outright rather than by whichever
// rule Tailwind emitted last.
$wrapper = match (true) {
    $card => Shape::classes()
        ->add('group flex self-stretch items-start cursor-pointer '.$gap.' '.$inset)
        ->add('[:where(&)]:rounded-shape [:where(&)]:border [:where(&)]:border-shape-200 dark:[:where(&)]:border-shape-700')
        ->add('[:where(&)]:bg-white dark:[:where(&)]:bg-shape-900')
        ->add('transition-colors duration-100')
        ->add('has-enabled:hover:bg-shape-50 dark:has-enabled:hover:bg-shape-800')
        ->add('has-checked:border-[var(--shape-tone)] has-checked:ring-1 has-checked:ring-[var(--shape-tone)]')
        ->add('has-indeterminate:border-[var(--shape-tone)] has-indeterminate:ring-1 has-indeterminate:ring-[var(--shape-tone)]')
        ->add('has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-[var(--shape-ring)]')
        ->add('has-aria-invalid:border-shape-danger-500')
        ->add('has-disabled:cursor-not-allowed'),
    $pill => Shape::classes()
        ->add('group inline-flex self-start items-center whitespace-nowrap cursor-pointer select-none font-medium '.$pillScale)
        ->add('[:where(&)]:rounded-full [:where(&)]:border [:where(&)]:border-shape-300 dark:[:where(&)]:border-shape-600')
        ->add('[:where(&)]:bg-white dark:[:where(&)]:bg-shape-900 text-[color:var(--shape-fg)]')
        ->add('transition-colors duration-100')
        ->add('has-enabled:hover:bg-shape-50 dark:has-enabled:hover:bg-shape-800')
        ->add('has-checked:border-transparent has-checked:bg-[var(--shape-tone)] has-checked:text-[color:var(--shape-tone-fg)]')
        ->add('has-indeterminate:border-transparent has-indeterminate:bg-[var(--shape-tone)] has-indeterminate:text-[color:var(--shape-tone-fg)]')
        ->add('has-checked:has-enabled:hover:bg-[var(--shape-tone-hover)] has-indeterminate:has-enabled:hover:bg-[var(--shape-tone-hover)]')
        ->add('has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-[var(--shape-ring)]')
        ->add('has-aria-invalid:border-shape-danger-500')
        ->add('has-disabled:cursor-not-allowed has-disabled:opacity-50'),
    $button => Shape::classes()
        ->add('group inline-flex items-center justify-center whitespace-nowrap cursor-pointer select-none '.$buttonScale)
        ->add('[:where(&)]:rounded-shape [:where(&)]:font-medium [:where(&)]:shadow-sm')
        ->add('border border-[var(--shape-tone-border)] bg-[var(--shape-tone-surface)] text-[var(--shape-tone-ink)]')
        ->add('transition-colors duration-100')
        ->add('has-enabled:hover:bg-[var(--shape-tone-surface-hover)]')
        ->add('has-checked:border-[var(--shape-tone-hover)] has-checked:bg-[var(--shape-tone)] has-checked:text-[var(--shape-tone-fg)]')
        ->add('has-indeterminate:border-[var(--shape-tone-hover)] has-indeterminate:bg-[var(--shape-tone)] has-indeterminate:text-[var(--shape-tone-fg)]')
        ->add('has-checked:has-enabled:hover:bg-[var(--shape-tone-hover)] has-indeterminate:has-enabled:hover:bg-[var(--shape-tone-hover)]')
        ->add('has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-[var(--shape-ring)]')
        ->add('has-aria-invalid:border-shape-danger-500')
        ->add('has-disabled:cursor-not-allowed has-disabled:opacity-50'),
    default => 'group inline-flex items-start '.$gap.' has-disabled:cursor-not-allowed',
};

$indicatorAt = match (true) {
    $card => $indicator,
    $boxless => 'none',
    default => 'start',
};

$indicatorClasses = match ($indicatorAt) {
    'end' => 'grid place-items-center pt-0.5 order-last',
    'none' => 'sr-only',
    default => 'grid place-items-center pt-0.5',
};

// In a card the text takes the room the box leaves, which is what pushes an
// `end` box to the far edge.
$textClasses = 'flex flex-col gap-0.5 group-has-disabled:opacity-50'.($card ? ' flex-1 min-w-0' : '');

$glyph = 'col-start-1 row-start-1 pointer-events-none '.$glyphBox.' text-[color:var(--shape-tone-fg)] opacity-0';
@endphp

<label
    class="{{ $wrapper }}"
    data-shape-checkbox
    @if ($card) data-shape-checkbox-card @endif
    @if ($card) data-shape-indicator="{{ $indicatorAt }}" @endif
    @if ($pill) data-shape-checkbox-pill @endif
    @if ($button) data-shape-checkbox-button @endif
    data-shape-size="{{ $size }}"
    data-shape-tone="{{ $tone ?? 'neutral' }}"
>
    <span class="{{ $indicatorClasses }}">
        <input type="checkbox" {{ $attributes->merge($defaults)->class($box) }} data-shape-control />
        @unless ($boxless)
            <x-shape::icon.shape-checked :size="$glyphDrawing" class="{{ $glyph }} peer-checked:opacity-100" />
            <x-shape::icon.shape-indeterminate :size="$glyphDrawing" class="{{ $glyph }} peer-indeterminate:opacity-100" />
        @endunless
    </span>

    @if ($boxless)
        {{-- With an icon, the tick and the dash take its place, so the width
             holds. Without one there is no place to take, and a mark that came
             and went would change the width, so the fill alone shows it. --}}
        @if (filled($icon))
            <x-shape::icon.shape-checked :size="$iconSize" class="hidden group-has-checked:block" />
            <x-shape::icon.shape-indeterminate :size="$iconSize" class="hidden group-has-indeterminate:block" />
            <x-shape::icon :name="$icon" :size="$iconSize" class="group-has-checked:hidden group-has-indeterminate:hidden" />
        @endif

        @if (filled($label))
            <span class="min-w-0 truncate">{{ $label }}</span>
        @endif
    @else
        @if ($card && filled($icon))
            <x-shape::icon
                :name="$icon"
                :size="$iconSize"
                class="text-[color:var(--shape-fg-muted)] transition-colors duration-100 group-has-checked:text-[color:var(--shape-tone)] group-has-disabled:opacity-50"
            />
        @endif

        @if (filled($label))
            {{-- `peer-` cannot reach here: the input is nested one level down, and a
                 peer has to be a previous sibling. The label is dimmed from the
                 wrapper instead. --}}
            <span class="{{ $textClasses }}">
                <span class="{{ $type }} font-medium text-[color:var(--shape-fg)]">{{ $label }}</span>

                @if (filled($description))
                    <span
                        @if ($describedBy) id="{{ $describedBy }}" @endif
                        class="{{ $type }} text-[color:var(--shape-fg-muted)]"
                    >{{ $description }}</span>
                @endif
            </span>
        @endif
    @endif
</label>

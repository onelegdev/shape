# Checkbox

A checkbox inside its own label.

@docs('preview', name: 'checkbox', layout: 'stack')

## Sizes

The box, the tick inside it and the text beside it move together, so a checkbox
at any step is one control rather than a box that outgrew its label:

@docs('preview', name: 'checkbox-sizes', layout: 'stack')

## Tones

@docs('preview', name: 'checkbox-tones')

The fill reads the same tone variables the [button](button.md) and
[badge](badge.md) read, so a checkbox given a tone agrees with everything else
given the same one.

## Checked

`checked` ticks the box when the page renders:

@docs('preview', name: 'checkbox-checked', layout: 'stack')

Bind it to tick the box from a value. A bound `false` leaves the attribute off:

```blade
<x-shape::checkbox name="newsletter" label="Send me the newsletter" :checked="$user->subscribed" />
```

## Disabled

@docs('preview', name: 'checkbox-disabled', layout: 'stack')

The wrapper dims its own label with `group-has-disabled:`, and the field matches
direct children only — so one disabled checkbox never dims its siblings.

## Description

@docs('preview', name: 'checkbox-description', layout: 'stack')

## Groups

One name, many values. Put them in a fieldset so the group has an accessible
name, and state the shared name once on the [field](field.md):

@docs('preview', name: 'checkbox-group', layout: 'stack')

Each checkbox gets `name="days"` and an id of `days-{value}`.

### Side by side

`checkbox.group` lays the boxes out inside the fieldset. `orientation="horizontal"`
puts them in a row that wraps when it runs out of room; the default, `vertical`,
stacks them:

@docs('preview', name: 'checkbox-group-horizontal', layout: 'stack')

The group goes inside the field rather than replacing it. The field stacks its
own children, so the legend stays above the row and only the checkboxes move.
It adds no `role` and no name of its own: the fieldset is already the group, and
the legend already names it. The checkboxes still take their name from
`field-name`, because `@aware` looks past the group to the field.

The gaps — `gap-x-6 gap-y-2` in a row, `gap-2` in a stack — are written at zero
specificity, so a `gap-*` class on the group wins without a flag.

## Cards

`card` draws the box and its label as a bordered card, for choices that need a
description to be made:

@docs('preview', name: 'checkbox-cards', layout: 'stack')

The whole card is the `<label>`, so a press anywhere on it ticks the box. Ticked,
the border takes the [tone](#tones); focused, the ring goes around the card
rather than the box, since the card is what was pressed. The inset moves with
`size`.

Inside a `checkbox.group` the cards close up to `gap-3`, and in a horizontal row
they share the width, each at least 12rem before the row wraps:

@docs('preview', name: 'checkbox-cards-horizontal', layout: 'stack')

### Where the box goes

`indicator` moves a card's box to the `end`, or takes it away with `none`:

@docs('preview', name: 'checkbox-cards-indicator', layout: 'stack')

The box moves with CSS `order`, so the input stays first in the label for a
screen reader. `none` hides the box from sight only: the input is still
focusable and still submitted, and the card's border and ring show that it is
ticked. Without `card` the prop is ignored, since a label with no box would
toggle something nobody can see.

### Icons

`icon` puts a glyph in the card, between the box and the text, so it leads the
card on whichever side the box sits:

@docs('preview', name: 'checkbox-cards-icon', layout: 'stack')

It takes any name the [icon](icon.md) component takes. The glyph is muted until
the box is ticked and then takes the tone, which with `indicator="none"` makes it
part of how the state shows. `icon-size` follows `size` unless you name it. Like
`indicator`, it applies to cards only.

`card` goes on each checkbox rather than on the group. The group would have to
hand it down through `@aware`, which accepts a prop from any ancestor with the
same name, so an unrelated `variant` further up the page could turn every box
into a card. The group finds the cards through `:has()` instead, to close its
gap.

The border, the background and the radius are written at zero specificity, so
a rule of your own on `[data-shape-checkbox-card]` wins without a flag.

## Pills

`pill` draws the box and its label as a chip, for short choices that sit in a
row: tags, filters, weekdays.

@docs('preview', name: 'checkbox-pills', layout: 'stack')

The box is hidden from sight only: the input is still focusable and still
submitted, and the chip shows the state. Ticked, it fills with the
[tone](#tones). Focused, the ring goes around the chip. Pills use the
[badge](badge.md)'s size scale, so a pill and a badge of the same `size` stand
the same height.

Inside a `checkbox.group` the pills close up to `gap-2` and keep their own width,
in a row or a column.

`icon` leads the chip, and a tick takes its place once the chip is ticked, so
the chip keeps its width. A chip without an icon draws no tick, since one that
came and went would make it grow when pressed. `icon-size` is `xs` unless you name
it.

@docs('preview', name: 'checkbox-pills-icon', layout: 'stack')

A chip has no room for a `description`, so a pill does not draw one, and
`indicator` does not apply. `card` and `pill` cannot be combined; asking for
both throws.

The border, the background and the radius are written at zero specificity, so
a rule of your own on `[data-shape-checkbox-pill]` wins without a flag.

## Buttons

`button` draws the box and its label as a toggle button, for choices that read
as something pressed on or off: days in a schedule, formats, views.

@docs('preview', name: 'checkbox-buttons', layout: 'stack')

As with a pill, the box is hidden from sight only: the input is still focusable
and still submitted. At rest the button looks like an `outline`
[button](button.md); ticked, it fills with the [tone](#tones). Toggle buttons use the button's size scale, so a toggle
and a button of the same `size` stand the same height.

Inside a `checkbox.group` the buttons join into one segmented control, the way
`button.group` joins buttons: no gap, one shared seam between neighbours, and
square corners where they meet. The group shrinks to fit its buttons and does
not wrap, and the focus ring turns inward so a neighbour cannot paint over it.
A vertical group stacks them into a column of equal width.

`separate` on the group keeps the buttons apart: each one keeps its own corners
and its outward focus ring, they sit `gap-2` apart, and a row wraps when it runs
out of room. Use it when the choices do not read as one control.

@docs('preview', name: 'checkbox-buttons-separate', layout: 'stack')

`icon` leads the label, and a tick takes its place once the button is ticked.
A button without an icon draws no tick, so it keeps its width. `icon-size` is `sm` unless you name it, as on a button.

@docs('preview', name: 'checkbox-buttons-icon', layout: 'stack')

A toggle button does not draw a `description`, and `indicator` does not apply.
`button` cannot be combined with `card` or `pill`; asking for more than one
throws.

The radius, the weight and the shadow are written at zero specificity, so a
rule of your own on `[data-shape-checkbox-button]` wins without a flag.

## Select all

`all` makes a checkbox the one that ticks every other box in its group:

@docs('preview', name: 'checkbox-select-all', layout: 'stack')

It speaks for the nearest `checkbox.group` around it, or for the fieldset when
there is no group — which is what lets it sit above a horizontal row, as it does
here, rather than in it. Ticking it ticks every enabled box, unticking it
unticks them, and when only some are ticked it shows the dash. Disabled boxes
keep the state the server gave them and are left out of the count.

It is a control rather than a value, so it takes no `name` from the field and
no `value`, and nothing is submitted for it. Its id is `{name}-all`.

The behaviour is in [shape.js](../_index.md#javascript); without it the box is an
ordinary checkbox that changes nothing else. With it, the boxes it changes get
`input` and `change` events, so `wire:model` sees every one of them. The dash is
set when the page loads, after a `wire:navigate`, after a form reset and after
every change; a Livewire re-render that changes which boxes are ticked is
reflected at the next change.

## Livewire

`wire:model` passes through to the `<input>`, and a checkbox without a `name`
takes its name and id from it:

@docs('preview', name: 'checkbox-livewire', layout: 'stack')

Livewire sets the box from the property, so the default belongs in the
component rather than in `checked`. `required` passes through the same way and
asks the browser to block the submit until the box is ticked; it changes nothing
you can see.

## Indeterminate

There is no `indeterminate` prop, because there could not be a working one:
indeterminate is a DOM property rather than an attribute, so no server-rendered
markup can set it. The glyph and its styling ship anyway, so the dash appears
the moment anything sets the property. A [select-all](#select-all) box sets it
for you; anything else can set it the same way:

```blade
<x-shape::checkbox name="all" x-init="$el.indeterminate = @js($partial)" />
```

## Theming

The box is neutral until it is checked: a `shape-300` border — `shape-600` in
dark mode — over `white` or `shape-900`, at a radius of its own rather than
`--radius-shape`, because a 16px box takes the library's 8px corner as a circle.
Checked, it fills with `--shape-tone` and draws the tick in `--shape-tone-fg`.
The ring is `--shape-ring` and the invalid border is the danger ramp's `500`, so
a checkbox follows a [retint](../theming.md) with every other control.

### A class at the call site

The attribute bag lands on the `<input>`, so a class reaches the box and nothing
else:

@docs('preview', name: 'checkbox-override', layout: 'stack')

The border, the background and the radius are written at zero specificity and
yield to that. The checked fill is not — `checked:bg-*` is emitted as a plain
class — so a colour of your own there has to be made important, and a
[tone](#tones) is the better answer wherever the colour means something.

The size is a third case, in between. `size-4` is a plain class like the fill,
so `size-5` does not beat it on specificity — the two tie, and the box grows
only because Tailwind emits its size utilities in ascending order and `size-5`
lands after `size-4`. That holds for every value above the default and for none
below it: `size-3` ties the same way and loses, and needs the flag.

The tick does not follow. It is drawn at `size-3.5` in a grid cell of its own, so
a bigger box centres the same glyph in more space rather than scaling it — a
20px box keeps the 14px tick above. Size the drawing yourself when the gap shows:

```css
[data-shape-checkbox] [data-shape-control] { width: 1.25rem; height: 1.25rem; }
[data-shape-checkbox] svg { width: 1rem; height: 1rem; }
```

### Every checkbox at once

The label and its description are spans inside the `<label>` that carries
`data-shape-checkbox`, so they are a rule's business rather than a call site's:

```css
[data-shape-checkbox] { align-items: center; }
[data-shape-checkbox] [data-shape-control] { border-width: 2px; }
```

The tick and the dash are the `shape-checked` and `shape-indeterminate`
[icon](icon.md) slots, drawn from whichever set you generated. To change the
drawing rather than its colour, point the slot at another glyph and regenerate —
see [Overriding one](icon.md#overriding-one).

## Reference

| Prop | Default | Values |
| --- | --- | --- |
| `size` | `base` | `xs`, `sm`, `base`, `lg`, `xl` |
| `label` | — | the text beside the box |
| `description` | — | a second line under the label |
| `tone` | `neutral` | `neutral`, `brand`, `accent`, `danger`, `info`, `success`, `warning` |
| `value` | — | the submitted value; separates a group sharing one name |
| `id` | `{name}-{value}` | the element id; `{name}-all` with `all` |
| `all` | `false` | ticks every box in its group or fieldset; submits nothing |
| `card` | `false` | draws the box and its label as a bordered card |
| `pill` | `false` | draws the label as a chip and hides the box |
| `button` | `false` | draws the label as a toggle button and hides the box |
| `indicator` | `start` | `start`, `end`, `none` — where a card draws its box |
| `icon` | — | an icon name, drawn in a card, pill or button before the text |
| `icon-size` | follows `size`; `xs` on a pill, `sm` on a button | `xs`, `sm`, `base`, `lg`, `xl` |

`checked`, `disabled`, `required` and `wire:model` pass through to the
`<input>`.

`checkbox.group` takes one prop:

| Prop | Default | Values |
| --- | --- | --- |
| `orientation` | `vertical` | `vertical`, `horizontal` |
| `separate` | `false` | keeps toggle buttons apart instead of joining them |

The control sits inside its own `<label>`, so nothing needs a `for` and nothing
can drift out of sync. The `id` is still resolved and rendered, because
`aria-describedby` needs something to point at.

## Folding

Tier A — `@blaze(fold: true)`. See [Folding](../folding.md).

<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ViewException;

it('wraps the control in its own label so nothing has to be associated', function () {
    // A control inside its own label needs no `for`, so nothing can drift out of
    // sync and there is nothing for a caller to remember.
    $html = Blade::render('<x-shape::checkbox name="terms" label="I agree" />');

    expect($html)
        ->toContain('<label')
        ->toContain('type="checkbox"')
        ->toContain('I agree')
        ->toContain('data-shape-checkbox');
});

it('separates a group of checkboxes by value', function () {
    // One name, many values — so the id has to carry the value too.
    expect(Blade::render('<x-shape::checkbox name="days" value="mon" label="Monday" />'))
        ->toContain('name="days"')
        ->toContain('value="mon"')
        ->toContain('id="days-mon"');
});

it('takes its name from the field it sits in', function () {
    $html = Blade::render(<<<'BLADE'
        <x-shape::field as="fieldset" field-name="days">
            <x-shape::checkbox value="mon" label="Monday" />
        </x-shape::field>
    BLADE);

    expect($html)->toContain('name="days"')->toContain('id="days-mon"');
});

it('stacks a group by default and lays it in a wrapping row when asked', function () {
    $stacked = Blade::render('<x-shape::checkbox.group><x-shape::checkbox name="a" /></x-shape::checkbox.group>');
    $row = Blade::render('<x-shape::checkbox.group orientation="horizontal"><x-shape::checkbox name="a" /></x-shape::checkbox.group>');

    expect($stacked)
        ->toContain('data-shape-checkbox-group')
        ->toContain('data-shape-orientation="vertical"')
        ->toContain('flex-col');

    expect($row)
        ->toContain('data-shape-orientation="horizontal"')
        ->toContain('flex-row')
        ->toContain('flex-wrap')
        ->not->toContain('flex-col');
});

it('adds no group role of its own inside the fieldset that already is one', function () {
    expect(Blade::render('<x-shape::checkbox.group orientation="horizontal" />'))
        ->not->toContain('role="group"');
});

it('lets the checkboxes in a group take their name from the field around it', function () {
    $html = Blade::render(<<<'BLADE'
        <x-shape::field as="fieldset" field-name="days">
            <x-shape::label as="legend">Days</x-shape::label>
            <x-shape::checkbox.group orientation="horizontal">
                <x-shape::checkbox value="mon" label="Monday" />
                <x-shape::checkbox value="tue" label="Tuesday" />
            </x-shape::checkbox.group>
        </x-shape::field>
    BLADE);

    expect($html)
        ->toContain('id="days-mon"')
        ->toContain('id="days-tue"')
        ->and(substr_count($html, 'name="days"'))->toBe(2);
});

it('draws its own box rather than using the platform one', function () {
    expect(Blade::render('<x-shape::checkbox name="terms" />'))->toContain('appearance-none');
});

it('ships the indeterminate glyph even though no prop can set the state', function () {
    // Indeterminate is a DOM property, not an attribute, so no server-rendered
    // markup can set it. The glyph and its styling ship anyway, so it appears
    // the moment Livewire, Alpine or plain JS sets the property.
    expect(Blade::render('<x-shape::checkbox name="terms" />'))
        ->toContain('peer-indeterminate:opacity-100')
        ->toContain('peer-checked:opacity-100');
});

it('reads its checked fill from the tone variables', function () {
    expect(Blade::render('<x-shape::checkbox name="terms" tone="brand" />'))
        ->toContain('data-shape-tone="brand"')
        ->toContain('checked:bg-[var(--shape-tone)]');
});

it('falls back to the neutral tone like every other component', function () {
    expect(Blade::render('<x-shape::checkbox name="terms" />'))->toContain('data-shape-tone="neutral"');
});

it('dims its own label when disabled without reaching across the group', function () {
    // `peer-` cannot reach the label: the input is nested a level down, and a
    // peer has to be a previous sibling.
    expect(Blade::render('<x-shape::checkbox name="terms" label="I agree" disabled />'))
        ->toContain('group-has-disabled:opacity-50')
        ->toContain('has-disabled:cursor-not-allowed');
});

it('describes itself when it renders a description', function () {
    expect(Blade::render('<x-shape::checkbox name="terms" value="1" label="I agree" description="Really." />'))
        ->toContain('aria-describedby="terms-1-description"')
        ->toContain('id="terms-1-description"');
});

it('renders no label markup when there is no label', function () {
    expect(Blade::render('<x-shape::checkbox name="terms" />'))->not->toContain('<span class="flex flex-col');
});

it('passes attributes straight through', function () {
    expect(Blade::render('<x-shape::checkbox name="terms" wire:model="terms" checked />'))
        ->toContain('wire:model="terms"')
        ->toContain('checked="checked"');
});

it('leaves the box unticked when checked is bound false', function () {
    // The box's own classes say `checked:` too, so only the attribute counts.
    expect(Blade::render('<x-shape::checkbox name="terms" :checked="false" />'))
        ->not->toContain('checked="checked"');
});

it('moves the box, the tick, the gap and the text with one word', function (string $size, string $box, string $tick, string $gap, string $type) {
    // The whole point of the prop: a box that grew and left its label at 14px
    // would read as one control set next to another rather than as a larger one.
    $html = Blade::render("<x-shape::checkbox name=\"terms\" label=\"I agree\" size=\"{$size}\" />");

    expect($html)
        ->toContain("appearance-none {$box} shrink-0")
        ->toContain("pointer-events-none {$tick}")
        ->toContain("inline-flex items-start {$gap}")
        ->toContain("{$type} font-medium")
        ->toContain("data-shape-size=\"{$size}\"");
})->with([
    ['xs', 'size-3', 'size-2.5', 'gap-1.5', 'text-xs'],
    ['sm', 'size-3.5', 'size-3', 'gap-2', 'text-sm'],
    ['base', 'size-4', 'size-3.5', 'gap-2.5', 'text-sm'],
    ['lg', 'size-5', 'size-4', 'gap-3', 'text-base'],
    ['xl', 'size-6', 'size-5', 'gap-3.5', 'text-lg'],
]);

it('draws the tick at the box it is given rather than at the icon step it fetched', function () {
    // `size` picks which drawing is fetched — the 16px solid is a different path
    // from the 20px one — and the class picks the box it is drawn in. It works
    // because an icon's own size class carries zero specificity.
    expect(Blade::render('<x-shape::checkbox name="terms" size="xl" />'))
        ->toContain('viewBox="0 0 20 20"')
        ->toContain('[:where(&amp;)]:size-5')
        ->toContain('pointer-events-none size-5');
});

it('keeps the box on the first line at every step', function () {
    // Half the difference between the line and the box is two pixels all the way
    // up the scale, so the offset is not in the match.
    foreach (['xs', 'base', 'xl'] as $size) {
        expect(Blade::render("<x-shape::checkbox name=\"terms\" size=\"{$size}\" />"))
            ->toContain('grid place-items-center pt-0.5');
    }
});

it('keeps a select-all box out of the submission', function () {
    // It is a control rather than a value: a `name` from the field would post an
    // extra entry into the group's array.
    $html = Blade::render(<<<'BLADE'
        <x-shape::field as="fieldset" field-name="days">
            <x-shape::checkbox all label="Every weekday" />
            <x-shape::checkbox value="mon" label="Monday" />
        </x-shape::field>
    BLADE);

    expect($html)
        ->toContain('data-shape-checkbox-all')
        ->toContain('id="days-all"')
        ->and(substr_count($html, 'name="days"'))->toBe(1);
});

it('ignores a value given to a select-all box', function () {
    expect(Blade::render('<x-shape::checkbox all value="x" />'))
        ->toContain('data-shape-checkbox-all')
        ->not->toContain('value="x"')
        ->not->toContain('name=');
});

it('marks only the select-all box', function () {
    expect(Blade::render('<x-shape::checkbox name="days" value="mon" />'))
        ->not->toContain('data-shape-checkbox-all');
});

it('ticks the boxes in scope and keeps the dash honest from shape.js', function () {
    $js = (string) file_get_contents(__DIR__.'/../../resources/js/shape.js');

    expect($js)
        ->toContain('function selectAll()')
        ->toContain("box.closest('[data-shape-checkbox-group], fieldset')")
        ->toContain("member.dispatchEvent(new Event('input', { bubbles: true }))")
        ->toContain('all.indeterminate = ticked > 0 && ticked < boxes.length')
        // Read before the loop: the events it dispatches re-tally the box.
        ->toContain('const checked = box.checked');
});

it('registers the select-all behaviour with the rest of them', function () {
    $js = (string) file_get_contents(__DIR__.'/../../resources/js/shape.js');

    expect($js)->toContain('    selectAll()');
});

it('draws an inline label unless asked for a card', function () {
    $html = Blade::render('<x-shape::checkbox name="terms" label="Terms" />');

    expect($html)
        ->toContain('inline-flex')
        ->not->toContain('data-shape-checkbox-card');
});

it('draws the label as a bordered card when asked', function () {
    $html = Blade::render('<x-shape::checkbox card name="plan" value="pro" label="Pro" description="For teams." />');

    expect($html)
        ->toContain('data-shape-checkbox-card')
        ->toContain('[:where(&amp;)]:border')
        ->toContain('has-checked:border-[var(--shape-tone)]')
        ->toContain('id="plan-pro"')
        ->toContain('aria-describedby="plan-pro-description"');
});

it('moves the focus ring from the box to the card', function () {
    $card = Blade::render('<x-shape::checkbox card name="plan" />');
    $bare = Blade::render('<x-shape::checkbox name="plan" />');

    expect($card)
        ->toContain('has-focus-visible:outline-2')
        ->not->toContain(' focus-visible:outline-2');

    expect($bare)
        ->toContain('focus-visible:outline-2')
        ->not->toContain('has-focus-visible:');
});

it('pads a card from the size scale', function (string $size, string $inset) {
    expect(Blade::render("<x-shape::checkbox card size=\"{$size}\" name=\"plan\" />"))->toContain($inset);
})->with([
    ['xs', 'p-2.5'],
    ['sm', 'p-3'],
    ['base', 'p-3.5'],
    ['lg', 'p-4'],
    ['xl', 'p-5'],
]);

it('shares the width between cards in a row and leaves their height alone in a column', function () {
    $row = Blade::render('<x-shape::checkbox.group orientation="horizontal"><x-shape::checkbox card name="a" /></x-shape::checkbox.group>');
    $column = Blade::render('<x-shape::checkbox.group><x-shape::checkbox card name="a" /></x-shape::checkbox.group>');

    expect($row)->toContain(e('[&>[data-shape-checkbox-card]]:basis-48'));
    expect($column)->not->toContain('basis-');
});

it('closes a group up when it holds cards, without the two gaps tying', function () {
    $html = Blade::render('<x-shape::checkbox.group orientation="horizontal"><x-shape::checkbox card name="a" /></x-shape::checkbox.group>');

    expect($html)
        ->toContain(e('[:where(&:has(>[data-shape-checkbox-card]))]:gap-3'))
        ->toContain(e('[:where(&:not(:has(>[data-shape-checkbox-card],>[data-shape-checkbox-pill],>[data-shape-checkbox-button])))]:gap-x-6'));
});

it('draws a card\'s box at the start by default', function () {
    $html = Blade::render('<x-shape::checkbox card name="plan" label="Pro" />');

    expect($html)
        ->toContain('data-shape-indicator="start"')
        ->not->toContain('order-last')
        ->not->toContain('sr-only');
});

it('moves a card\'s box to the end without moving it in the markup', function () {
    $html = Blade::render('<x-shape::checkbox card indicator="end" name="plan" label="Pro" />');

    expect($html)
        ->toContain('data-shape-indicator="end"')
        ->toContain('order-last')
        ->and(strpos($html, '<input'))->toBeLessThan(strpos($html, '>Pro<'));
});

it('hides a card\'s box from sight but keeps the input', function () {
    $html = Blade::render('<x-shape::checkbox card indicator="none" name="plan" value="pro" label="Pro" />');

    expect($html)
        ->toContain('data-shape-indicator="none"')
        ->toContain('<span class="sr-only">')
        ->toContain('type="checkbox"')
        ->toContain('name="plan"')
        ->toContain('has-focus-visible:outline-2');
});

it('ignores indicator on a checkbox that is not a card', function () {
    $html = Blade::render('<x-shape::checkbox indicator="none" name="plan" label="Pro" />');

    expect($html)
        ->not->toContain('sr-only')
        ->not->toContain('data-shape-indicator');
});

it('puts an icon in a card between the box and the text', function () {
    $html = Blade::render('<x-shape::checkbox card icon="shape-user" name="role" value="member" label="Member" />');

    expect($html)->toContain('data-shape-icon');

    // The box's own two glyphs come first, then the card's icon, then the text.
    expect(strrpos($html, 'data-shape-icon'))
        ->toBeGreaterThan(strpos($html, '<input'))
        ->toBeLessThan(strpos($html, '>Member<'));
});

it('tints a card icon with the tone once the box is ticked', function () {
    expect(Blade::render('<x-shape::checkbox card icon="shape-user" name="role" />'))
        ->toContain('group-has-checked:text-[color:var(--shape-tone)]');
});

it('sizes a card icon from size unless icon-size is named', function () {
    $base = Blade::render('<x-shape::checkbox card icon="shape-user" name="role" />');
    $named = Blade::render('<x-shape::checkbox card icon="shape-user" icon-size="lg" name="role" />');

    expect($base)->toContain('viewBox="0 0 20 20"');
    expect($named)->toContain('[:where(&amp;)]:size-8');
});

it('leaves the icon off a checkbox that is not a card', function () {
    expect(substr_count(Blade::render('<x-shape::checkbox icon="shape-user" name="role" />'), 'data-shape-icon'))->toBe(2);
});

it('draws the label as a pill when asked', function () {
    $html = Blade::render('<x-shape::checkbox pill name="tags" value="php" label="PHP" />');

    expect($html)
        ->toContain('data-shape-checkbox-pill')
        ->toContain('[:where(&amp;)]:rounded-full')
        ->toContain('has-checked:bg-[var(--shape-tone)]')
        ->toContain('has-focus-visible:outline-2')
        ->toContain('id="tags-php"')
        ->toContain('name="tags"')
        ->not->toContain('data-shape-checkbox-card');
});

it('hides a pill\'s box from sight but keeps the input', function () {
    $html = Blade::render('<x-shape::checkbox pill name="tags" value="php" label="PHP" />');

    expect($html)
        ->toContain('<span class="sr-only">')
        ->toContain('type="checkbox"')
        ->not->toContain('data-shape-indicator');
});

it('draws no tick or dash in a pill without an icon, so it keeps its width', function () {
    expect(Blade::render('<x-shape::checkbox pill name="tags" label="PHP" />'))
        ->not->toContain('group-has-checked:block')
        ->not->toContain('group-has-indeterminate:block');
});

it('lets the tick take a pill icon\'s place', function () {
    $html = Blade::render('<x-shape::checkbox pill icon="shape-user" name="tags" label="Members" />');

    expect($html)
        ->toContain('hidden group-has-checked:block')
        ->toContain('hidden group-has-indeterminate:block')
        ->toContain('group-has-checked:hidden group-has-indeterminate:hidden')
        ->and(strpos($html, 'group-has-checked:block'))->toBeLessThan(strpos($html, '>Members<'));
});

it('pads a pill on the badge scale', function (string $size, string $scale) {
    expect(Blade::render("<x-shape::checkbox pill size=\"{$size}\" name=\"tags\" />"))->toContain($scale);
})->with([
    ['xs', 'gap-1 px-1.5 py-0 text-2xs'],
    ['sm', 'gap-1 px-2 py-0.5 text-2xs'],
    ['base', 'gap-1.5 px-2.5 py-1 text-xs'],
    ['lg', 'gap-1.5 px-3 py-1 text-sm'],
    ['xl', 'gap-2 px-3.5 py-1 text-base'],
]);

it('leaves a pill\'s description out, and nothing pointing at it', function () {
    $html = Blade::render('<x-shape::checkbox pill name="tags" value="php" label="PHP" description="A language." />');

    expect($html)
        ->not->toContain('A language.')
        ->not->toContain('aria-describedby');
});

it('refuses to be both a card and a pill', function () {
    Blade::render('<x-shape::checkbox card pill name="tags" />');
})->throws(ViewException::class, 'both a card and a pill');

it('refuses a button alongside another surface', function (string $props, string $message) {
    Blade::render("<x-shape::checkbox {$props} name=\"tags\" />");
})->throws(ViewException::class)->with([
    ['card button', 'both a card and a button'],
    ['pill button', 'both a pill and a button'],
]);

it('closes a group of pills up without tying with the other gaps', function () {
    $html = Blade::render('<x-shape::checkbox.group orientation="horizontal"><x-shape::checkbox pill name="a" /></x-shape::checkbox.group>');

    expect($html)
        ->toContain(e('[:where(&:has(>[data-shape-checkbox-pill]):not(:has(>[data-shape-checkbox-card],>[data-shape-checkbox-button])))]:gap-2'))
        ->toContain(e('[:where(&:not(:has(>[data-shape-checkbox-card],>[data-shape-checkbox-pill],>[data-shape-checkbox-button])))]:gap-x-6'));
});

it('draws the label as a toggle button when asked', function () {
    $html = Blade::render('<x-shape::checkbox button name="format" value="bold" label="Bold" />');

    expect($html)
        ->toContain('data-shape-checkbox-button')
        ->toContain('[:where(&amp;)]:rounded-shape')
        ->toContain('bg-[var(--shape-tone-surface)]')
        ->toContain('has-checked:bg-[var(--shape-tone)]')
        ->toContain('has-checked:border-[var(--shape-tone-hover)]')
        ->toContain('has-focus-visible:outline-2')
        ->toContain('id="format-bold"')
        ->toContain('name="format"')
        ->not->toContain('data-shape-checkbox-pill')
        ->not->toContain('data-shape-checkbox-card');
});

it('hides a toggle button\'s box from sight but keeps the input', function () {
    $html = Blade::render('<x-shape::checkbox button name="format" value="bold" label="Bold" />');

    expect($html)
        ->toContain('<span class="sr-only">')
        ->toContain('type="checkbox"')
        ->not->toContain('data-shape-indicator');
});

it('draws no tick or dash in a toggle button without an icon, so it keeps its width', function () {
    expect(Blade::render('<x-shape::checkbox button name="format" label="Bold" />'))
        ->not->toContain('group-has-checked:block')
        ->not->toContain('group-has-indeterminate:block');
});

it('lets the tick take a toggle button icon\'s place', function () {
    $html = Blade::render('<x-shape::checkbox button icon="shape-user" name="view" label="Mine" />');

    expect($html)
        ->toContain('hidden group-has-checked:block')
        ->toContain('group-has-checked:hidden group-has-indeterminate:hidden')
        ->and(strpos($html, 'group-has-checked:block'))->toBeLessThan(strpos($html, '>Mine<'));
});

it('sizes a toggle button on the button scale', function (string $size, string $scale) {
    expect(Blade::render("<x-shape::checkbox button size=\"{$size}\" name=\"format\" />"))->toContain(e($scale));
})->with([
    ['xs', 'h-6 gap-1 px-2 [:where(&)]:text-xs'],
    ['sm', 'h-8 gap-1.5 px-3 [:where(&)]:text-sm'],
    ['base', 'h-10 gap-2 px-4 [:where(&)]:text-sm'],
    ['lg', 'h-12 gap-2 px-5 [:where(&)]:text-base'],
    ['xl', 'h-14 gap-2.5 px-6 [:where(&)]:text-lg'],
]);

it('leaves a toggle button\'s description out, and nothing pointing at it', function () {
    $html = Blade::render('<x-shape::checkbox button name="format" value="bold" label="Bold" description="Heavier." />');

    expect($html)
        ->not->toContain('Heavier.')
        ->not->toContain('aria-describedby');
});

it('joins a group of toggle buttons into one segmented control', function () {
    $html = Blade::render('<x-shape::checkbox.group orientation="horizontal"><x-shape::checkbox button name="a" /></x-shape::checkbox.group>');

    expect($html)
        ->toContain(e('[&:has(>[data-shape-checkbox-button])]:inline-flex'))
        ->toContain(e('[&:has(>[data-shape-checkbox-button])]:flex-nowrap'))
        ->toContain(e('[&>[data-shape-checkbox-button]:not(:first-child)]:-ml-px'))
        ->toContain(e('[&>[data-shape-checkbox-button]:not(:first-child)]:rounded-l-none'))
        ->toContain(e('[&>[data-shape-checkbox-button]:not(:last-child)]:rounded-r-none'))
        ->toContain(e('[&>[data-shape-checkbox-button]:not(:only-child):has(:focus-visible)]:-outline-offset-2'));
});

it('joins a column of toggle buttons along its height', function () {
    $html = Blade::render('<x-shape::checkbox.group><x-shape::checkbox button name="a" /></x-shape::checkbox.group>');

    expect($html)
        ->toContain(e('[&>[data-shape-checkbox-button]:not(:first-child)]:-mt-px'))
        ->toContain(e('[&>[data-shape-checkbox-button]:not(:first-child)]:rounded-t-none'))
        ->toContain(e('[&>[data-shape-checkbox-button]:not(:last-child)]:rounded-b-none'))
        ->not->toContain('-ml-px');
});

it('keeps a group of toggle buttons apart when asked', function () {
    $html = Blade::render('<x-shape::checkbox.group orientation="horizontal" separate><x-shape::checkbox button name="a" /></x-shape::checkbox.group>');

    expect($html)
        ->toContain('data-shape-separate')
        ->toContain(e('[:where(&:has(>[data-shape-checkbox-button]))]:gap-2'))
        ->toContain('flex-wrap')
        ->not->toContain('flex-nowrap')
        ->not->toContain('-ml-px')
        ->not->toContain('rounded-l-none')
        ->not->toContain('-outline-offset-2');
});

it('joins toggle buttons unless the group is separate', function () {
    expect(Blade::render('<x-shape::checkbox.group><x-shape::checkbox button name="a" /></x-shape::checkbox.group>'))
        ->not->toContain('data-shape-separate');
});

<x-shape::field as="fieldset" field-name="tags">
    <x-shape::label as="legend">Tags</x-shape::label>
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox pill value="php" label="PHP" checked />
        <x-shape::checkbox pill value="laravel" label="Laravel" checked tone="brand" />
        <x-shape::checkbox pill value="livewire" label="Livewire" />
        <x-shape::checkbox pill value="alpine" label="Alpine" />
        <x-shape::checkbox pill value="legacy" label="Legacy" disabled />
    </x-shape::checkbox.group>
</x-shape::field>

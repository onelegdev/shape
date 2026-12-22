<x-shape::field as="fieldset" field-name="notify">
    <x-shape::label as="legend">Notify me about</x-shape::label>
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox button icon="shape-user" value="mentions" label="Mentions" checked tone="brand" />
        <x-shape::checkbox button icon="shape-warning" value="incidents" label="Incidents" tone="brand" />
        <x-shape::checkbox button icon="shape-info" value="updates" label="Updates" tone="brand" />
    </x-shape::checkbox.group>
</x-shape::field>

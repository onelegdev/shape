<x-shape::field as="fieldset" field-name="filters">
    <x-shape::label as="legend">Filter</x-shape::label>
    <x-shape::checkbox.group orientation="horizontal" separate>
        <x-shape::checkbox button icon="shape-user" value="mine" label="Assigned to me" checked />
        <x-shape::checkbox button icon="shape-warning" value="blocked" label="Blocked" />
        <x-shape::checkbox button icon="shape-info" value="question" label="Questions" />
    </x-shape::checkbox.group>
</x-shape::field>

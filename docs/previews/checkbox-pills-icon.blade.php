<x-shape::field as="fieldset" field-name="status">
    <x-shape::label as="legend">Show</x-shape::label>
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox pill icon="shape-user" value="mine" label="Assigned to me" checked />
        <x-shape::checkbox pill icon="shape-warning" value="blocked" label="Blocked" tone="warning" />
        <x-shape::checkbox pill icon="shape-info" value="question" label="Questions" tone="info" />
    </x-shape::checkbox.group>
</x-shape::field>

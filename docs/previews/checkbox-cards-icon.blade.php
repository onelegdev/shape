<x-shape::field as="fieldset" field-name="roles">
    <x-shape::label as="legend">Roles</x-shape::label>
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox card indicator="end" icon="shape-user" value="member" label="Member" description="Works on projects." checked />
        <x-shape::checkbox card indicator="end" icon="shape-info" value="support" label="Support" description="Answers tickets." />
        <x-shape::checkbox card indicator="end" icon="shape-warning" value="oncall" label="On call" description="Paged for incidents." />
    </x-shape::checkbox.group>
</x-shape::field>

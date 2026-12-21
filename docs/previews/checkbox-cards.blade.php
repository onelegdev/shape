<x-shape::field as="fieldset" field-name="permissions">
    <x-shape::label as="legend">Permissions</x-shape::label>
    <x-shape::checkbox.group>
        <x-shape::checkbox card value="read" label="Read" description="See projects, issues and comments." checked />
        <x-shape::checkbox card value="write" label="Write" description="Open and edit issues, and comment on them." />
        <x-shape::checkbox card value="admin" label="Admin" description="Manage members, billing and project settings." disabled />
    </x-shape::checkbox.group>
</x-shape::field>

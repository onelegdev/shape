<x-shape::field as="fieldset" field-name="channels">
    <x-shape::label as="legend">Notify me by</x-shape::label>
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox card icon="shape-user" value="email" label="Email" description="A digest every morning." />
        <x-shape::checkbox card value="sms" label="SMS" />
    </x-shape::checkbox.group>
</x-shape::field>

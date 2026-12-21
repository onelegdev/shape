<x-shape::field as="fieldset" field-name="channels">
    <x-shape::label as="legend">Notify me by</x-shape::label>
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox card value="email" label="Email" description="A digest every morning." checked />
        <x-shape::checkbox card value="sms" label="SMS" description="Only for failed payments." />
        <x-shape::checkbox card value="push" label="Push" description="As it happens." tone="brand" checked />
    </x-shape::checkbox.group>
</x-shape::field>

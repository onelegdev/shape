<x-shape::field as="fieldset" field-name="days">
    <x-shape::label as="legend">Open on</x-shape::label>
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox button value="mon" label="Mon" checked />
        <x-shape::checkbox button value="tue" label="Tue" checked />
        <x-shape::checkbox button value="wed" label="Wed" />
        <x-shape::checkbox button value="thu" label="Thu" checked />
        <x-shape::checkbox button value="fri" label="Fri" />
        <x-shape::checkbox button value="sat" label="Sat" disabled />
    </x-shape::checkbox.group>
</x-shape::field>

<x-shape::field as="fieldset" field-name="days">
    <x-shape::label as="legend">Send reminders on</x-shape::label>
    <x-shape::checkbox all label="Every weekday" />
    <x-shape::checkbox.group>
        <x-shape::checkbox value="mon" label="Monday" />
        <x-shape::checkbox value="tue" label="Tuesday" />
    </x-shape::checkbox.group>
</x-shape::field>

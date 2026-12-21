<x-shape::field as="fieldset" field-name="days">
    <x-shape::label as="legend">Send reminders on</x-shape::label>
    <x-shape::checkbox all label="Every weekday" />
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox value="mon" label="Monday" checked />
        <x-shape::checkbox value="tue" label="Tuesday" />
        <x-shape::checkbox value="wed" label="Wednesday" checked />
        <x-shape::checkbox value="thu" label="Thursday" />
        <x-shape::checkbox value="fri" label="Friday" />
    </x-shape::checkbox.group>
</x-shape::field>

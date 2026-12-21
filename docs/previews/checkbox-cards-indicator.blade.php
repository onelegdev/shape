<x-shape::field as="fieldset" field-name="addons">
    <x-shape::label as="legend">Add-ons</x-shape::label>
    <x-shape::checkbox.group>
        <x-shape::checkbox card indicator="end" value="backups" label="Daily backups" description="Kept for thirty days." checked />
        <x-shape::checkbox card indicator="end" value="sso" label="Single sign-on" description="SAML and OIDC." />
    </x-shape::checkbox.group>
    <x-shape::checkbox.group orientation="horizontal">
        <x-shape::checkbox card indicator="none" value="eu" label="Europe" description="Frankfurt" checked />
        <x-shape::checkbox card indicator="none" value="us" label="United States" description="Virginia" />
    </x-shape::checkbox.group>
</x-shape::field>

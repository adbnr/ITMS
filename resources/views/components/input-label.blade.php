@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-medium uppercase tracking-wider text-slate-600']) }}>
    {{ $value ?? $slot }}
</label>

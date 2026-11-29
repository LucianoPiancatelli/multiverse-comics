@props(['universe'])
<span {{ $attributes->class(['universe', 'universe--' . $universe]) }}>{{ $universe === 'dc' ? 'DC' : 'Marvel' }}</span>

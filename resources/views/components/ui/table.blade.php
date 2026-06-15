@props([
    'striped' => false,
    'compact' => false,
    'sticky'  => false,
])

@php
    $tableClass = implode(' ', array_filter([
        'table-base',
        $striped ? 'table-striped' : '',
        $compact ? 'table-compact' : '',
        $sticky  ? 'table-sticky'  : '',
    ]));
@endphp

<div {{ $attributes->class(['table-container']) }}>
    <table class="{{ $tableClass }}">
        {{ $slot }}
    </table>
</div>

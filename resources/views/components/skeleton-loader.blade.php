@props([
    'type' => 'text',
    'rows' => 3,
    'animate' => true,
    'class' => '',
])

<div
    x-data="skeletonLoader({
        type: '{{ $type }}',
        rows: {{ $rows }},
        animate: {{ $animate ? 'true' : 'false' }},
        className: '{{ $class }}'
    })"
    x-html="template()"
    x-show="loading"
    x-cloak
></div>

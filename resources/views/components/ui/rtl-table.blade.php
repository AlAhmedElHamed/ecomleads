@props([
    'striped' => false,
    'hover' => true,
    'bordered' => false,
    'small' => false,
    'responsive' => true
])

@php
    $baseClasses = 'min-w-full divide-y divide-gray-200';
    $wrapperClasses = $responsive ? 'overflow-x-auto' : '';
    $tableClasses = [];
    
    if ($striped) {
        $tableClasses[] = 'table-striped';
    }
    
    if ($hover) {
        $tableClasses[] = 'table-hover';
    }
    
    if ($bordered) {
        $tableClasses[] = 'table-bordered';
    }
    
    if ($small) {
        $tableClasses[] = 'table-sm';
    }
@endphp

<div class="{{ $wrapperClasses }} {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <table {{ $attributes->merge(['class' => $baseClasses]) }}>
        @isset($header)
            <thead class="bg-gray-50">
                {{ $header }}
            </thead>
        @endisset

        <tbody class="bg-white divide-y divide-gray-200">
            {{ $slot }}
        </tbody>

        @isset($footer)
            <tfoot class="bg-gray-50">
                {{ $footer }}
            </tfoot>
        @endisset
    </table>
</div>

@once
    @push('styles')
        <style>
            /* RTL Specific Styles */
            .rtl table {
                text-align: right;
            }

            .rtl th {
                text-align: right;
            }

            .rtl td {
                text-align: right;
            }

            /* Table Striped */
            .table-striped tbody tr:nth-of-type(odd) {
                background-color: rgba(0, 0, 0, 0.02);
            }

            /* Table Hover */
            .table-hover tbody tr:hover {
                background-color: rgba(0, 0, 0, 0.04);
            }

            /* Table Bordered */
            .table-bordered {
                border: 1px solid #e5e7eb;
            }

            .table-bordered th,
            .table-bordered td {
                border: 1px solid #e5e7eb;
            }

            /* Table Small */
            .table-sm th,
            .table-sm td {
                padding: 0.5rem;
            }

            /* Responsive Table */
            @media (max-width: 640px) {
                .overflow-x-auto {
                    -webkit-overflow-scrolling: touch;
                }
            }

            /* Sort Icons */
            .sort-icon {
                display: inline-block;
                width: 1em;
                height: 1em;
                margin-left: 0.25em;
                vertical-align: middle;
            }

            .rtl .sort-icon {
                margin-left: 0;
                margin-right: 0.25em;
            }

            /* Selection */
            .row-selected {
                background-color: rgba(59, 130, 246, 0.05);
            }

            /* Actions Column */
            .actions-column {
                white-space: nowrap;
                width: 1%;
            }

            /* Status Indicators */
            .status-dot {
                display: inline-block;
                width: 0.75rem;
                height: 0.75rem;
                border-radius: 50%;
                margin-right: 0.5rem;
            }

            .rtl .status-dot {
                margin-right: 0;
                margin-left: 0.5rem;
            }

            /* Checkbox Column */
            .checkbox-column {
                width: 1%;
                padding-right: 1rem;
            }

            .rtl .checkbox-column {
                padding-right: 0;
                padding-left: 1rem;
            }

            /* Loading State */
            .table-loading {
                position: relative;
            }

            .table-loading::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(255, 255, 255, 0.7);
                display: flex;
                justify-content: center;
                align-items: center;
            }

            /* Empty State */
            .table-empty {
                text-align: center;
                padding: 2rem;
                color: #6b7280;
            }

            /* Pagination Alignment */
            .rtl .pagination {
                direction: rtl;
            }

            .rtl .pagination-item {
                transform: rotate(180deg);
            }
        </style>
    @endpush
@endonce

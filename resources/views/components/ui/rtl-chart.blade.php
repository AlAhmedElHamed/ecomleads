@props([
    'id',
    'type' => 'line',
    'data' => [],
    'options' => [],
    'width' => '100%',
    'height' => '300px',
])

<div class="relative" style="width: {{ $width }}; height: {{ $height }};">
    <canvas id="{{ $id }}"></canvas>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('{{ $id }}').getContext('2d');
    const isRTL = document.dir === 'rtl';
    
    // Default RTL options
    const rtlOptions = {
        layout: {
            padding: {
                left: isRTL ? 20 : 0,
                right: isRTL ? 0 : 20
            }
        },
        scales: {
            x: {
                reverse: isRTL,
                position: 'bottom',
                grid: {
                    color: 'rgba(0, 0, 0, 0.1)',
                },
                ticks: {
                    align: isRTL ? 'end' : 'start',
                    padding: 10,
                }
            },
            y: {
                position: isRTL ? 'right' : 'left',
                grid: {
                    color: 'rgba(0, 0, 0, 0.1)',
                },
                ticks: {
                    padding: 10,
                }
            }
        },
        plugins: {
            legend: {
                position: 'top',
                align: isRTL ? 'end' : 'start',
                rtl: isRTL,
                labels: {
                    textAlign: isRTL ? 'right' : 'left',
                    padding: 20,
                }
            },
            tooltip: {
                rtl: isRTL,
                textAlign: isRTL ? 'right' : 'left',
                titleAlign: isRTL ? 'right' : 'left',
                bodyAlign: isRTL ? 'right' : 'left',
                footerAlign: isRTL ? 'right' : 'left',
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (context.parsed.y !== null) {
                            label += new Intl.NumberFormat(isRTL ? 'ar-SA' : 'en-US').format(context.parsed.y);
                        }
                        return label;
                    }
                }
            }
        }
    };

    // Merge custom options with RTL options
    const mergedOptions = {
        ...rtlOptions,
        ...@json($options),
        // Ensure RTL-specific options take precedence
        scales: {
            ...rtlOptions.scales,
            ...(@json($options).scales || {}),
            x: {
                ...rtlOptions.scales.x,
                ...(@json($options).scales?.x || {}),
                reverse: isRTL // Always maintain RTL reverse setting
            }
        },
        plugins: {
            ...rtlOptions.plugins,
            ...(@json($options).plugins || {}),
            legend: {
                ...rtlOptions.plugins.legend,
                ...(@json($options).plugins?.legend || {})
            },
            tooltip: {
                ...rtlOptions.plugins.tooltip,
                ...(@json($options).plugins?.tooltip || {})
            }
        }
    };

    // Format numbers in Arabic if RTL
    if (isRTL) {
        const formatNumber = (value) => {
            return new Intl.NumberFormat('ar-SA').format(value);
        };

        if (mergedOptions.scales?.y?.ticks) {
            const originalCallback = mergedOptions.scales.y.ticks.callback;
            mergedOptions.scales.y.ticks.callback = function(value, index, values) {
                if (originalCallback) {
                    value = originalCallback(value, index, values);
                }
                return formatNumber(value);
            };
        }

        if (mergedOptions.scales?.x?.ticks) {
            const originalCallback = mergedOptions.scales.x.ticks.callback;
            mergedOptions.scales.x.ticks.callback = function(value, index, values) {
                if (originalCallback) {
                    value = originalCallback(value, index, values);
                }
                return typeof value === 'number' ? formatNumber(value) : value;
            };
        }
    }

    // Create the chart
    new Chart(ctx, {
        type: '{{ $type }}',
        data: @json($data),
        options: mergedOptions
    });
});
</script>
@endpush

@once
    @push('styles')
    <style>
        /* RTL-specific chart styles */
        [dir="rtl"] .chart-container {
            direction: ltr; /* Charts are always LTR */
        }

        [dir="rtl"] .chart-tooltip {
            direction: rtl;
            text-align: right;
        }

        [dir="rtl"] .chart-legend {
            direction: rtl;
            text-align: right;
        }

        /* Custom scrollbar for RTL */
        [dir="rtl"] .chart-container::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        [dir="rtl"] .chart-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        [dir="rtl"] .chart-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        [dir="rtl"] .chart-container::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
    @endpush
@endonce

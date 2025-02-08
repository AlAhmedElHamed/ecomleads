@props(['id', 'title', 'type' => 'line', 'data' => [], 'labels' => [], 'colors' => ['#4F46E5']])

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6">
        <h3 class="text-base font-semibold leading-6 text-gray-900">{{ $title }}</h3>
        <div class="mt-2">
            <canvas id="{{ $id }}" class="w-full" height="300"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('{{ $id }}').getContext('2d');
    new Chart(ctx, {
        type: '{{ $type }}',
        data: {
            labels: @json($labels),
            datasets: [{
                label: '{{ $title }}',
                data: @json($data),
                backgroundColor: @json($colors),
                borderColor: @json($colors),
                borderWidth: 2,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endpush

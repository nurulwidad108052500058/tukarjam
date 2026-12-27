import Chart from 'chart.js/auto';

document.addEventListener('livewire:navigated', () => {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        const data = JSON.parse(canvas.dataset.values);
        Chart.getChart(canvas)?.destroy();
        new Chart(canvas, {
            type: canvas.dataset.chart,
            data: {
                labels: Object.keys(data),
                datasets: [{ label: 'Jumlah', data: Object.values(data) }],
            },
        });
    });
});

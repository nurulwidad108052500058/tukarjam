<x-layouts::app :title="__('Dashboard')">
    <livewire:pages::teams.pending-invitations-modal />

    <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <h2 class="mb-3 font-semibold">Jam Mengajar per Bulan</h2>
            <canvas data-chart="bar" data-values="{{ json_encode($jamPerBulan) }}"></canvas>
        </div>

        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <h2 class="mb-3 font-semibold">Skill Terpopuler</h2>
            <canvas data-chart="doughnut" data-values="{{ json_encode($skillPopuler) }}"></canvas>
        </div>
    </div>
</x-layouts::app>

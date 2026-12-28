<x-layouts::app :title="__('Dashboard')">
    <livewire:pages::teams.pending-invitations-modal />

<div class="mb-4 grid gap-4 md:grid-cols-3">
    @foreach ($angka as $label => $nilai)
        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <p class="text-sm text-zinc-500">{{ $label }}</p>
            <p class="text-2xl font-semibold">{{ $nilai }}</p>
        </div>
    @endforeach
</div>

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

    <div class="mt-4">
    <h2 class="mb-2 font-semibold">Badge Saya</h2>
    @forelse (auth()->user()->badges as $badge)
        <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm text-yellow-800">{{ $badge->nama }}</span>
    @empty
        <p class="text-sm text-zinc-500">Belum ada badge.</p>
    @endforelse
    </div>

    <div class="mt-4 flex gap-2">
        <a href="{{ route('laporan.sertifikat') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white">Unduh Sertifikat</a>
        <a href="{{ route('laporan.excel') }}" class="rounded-lg bg-green-600 px-4 py-2 text-sm text-white">Ekspor Excel</a>
    </div>
</x-layouts::app>

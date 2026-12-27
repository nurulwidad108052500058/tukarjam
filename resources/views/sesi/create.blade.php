<x-layouts::app.sidebar :title="'Ajukan Sesi'">
    <flux:main>
        <div class="mx-auto max-w-3xl space-y-6">
            <div>
                <flux:button
                    :href="route('katalog.show', ['current_team' => request()->route('current_team'), 'skill' => $skill->id])"
                    variant="ghost"
                    icon="arrow-left"
                >
                    Kembali ke Detail Skill
                </flux:button>
            </div>

            <div class="rounded-xl border border-zinc-200 p-6 dark:border-zinc-700">
                <flux:heading size="xl">Ajukan Sesi</flux:heading>

                <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                    Skill yang dipilih: {{ $skill->title }}
                </p>

                <form
                    method="POST"
                    action="{{ route('sesi.store', ['current_team' => request()->route('current_team'), 'skill' => $skill->id]) }}"
                    class="mt-6 space-y-4"
                >
                    @csrf

                    <div>
                        <label for="jadwal_mulai" class="mb-2 block text-sm font-medium">
                            Jadwal Mulai
                        </label>
                        <input
                            type="datetime-local"
                            name="jadwal_mulai"
                            id="jadwal_mulai"
                            value="{{ old('jadwal_mulai') }}"
                            class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-900"
                            required
                        >
                        @error('jadwal_mulai')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="durasi_jam" class="mb-2 block text-sm font-medium">
                            Durasi (Jam)
                        </label>
                        <input
                            type="number"
                            name="durasi_jam"
                            id="durasi_jam"
                            min="1"
                            value="{{ old('durasi_jam') }}"
                            class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-900"
                            required
                        >
                        @error('durasi_jam')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lokasi" class="mb-2 block text-sm font-medium">
                            Lokasi
                        </label>
                        <input
                            type="text"
                            name="lokasi"
                            id="lokasi"
                            value="{{ old('lokasi') }}"
                            class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-900"
                            required
                        >
                        @error('lokasi')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan" class="mb-2 block text-sm font-medium">
                            Catatan (Opsional)
                        </label>
                        <textarea
                            name="catatan"
                            id="catatan"
                            rows="4"
                            class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-900"
                        >{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <flux:button type="submit" variant="primary">
                            Ajukan Sesi
                        </flux:button>
                    </div>
                </form>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>

<x-layouts::app.sidebar :title="'Detail Skill'">
    <flux:main>
        <div class="mx-auto max-w-3xl space-y-6">
            <div>
                <flux:button :href="route('katalog.index')" variant="ghost" icon="arrow-left">
                    Kembali ke Katalog
                </flux:button>
            </div>

            <div class="rounded-xl border border-zinc-200 p-6 dark:border-zinc-700">
                @if ($skill->photo)
                    <img src="{{ asset('storage/' . $skill->photo) }}" alt="{{ $skill->title }}"
                        class="mb-6 h-64 w-full rounded-lg object-cover">
                @endif

                <div class="space-y-4">
                    <flux:heading size="xl">{{ $skill->title }}</flux:heading>

                    <div class="flex flex-wrap gap-2">
                        <flux:badge>{{ $skill->kategori->nama }}</flux:badge>
                        <flux:badge color="blue">{{ ucfirst($skill->level) }}</flux:badge>
                    </div>

                    <div>
                        <flux:heading size="lg">Deskripsi Skill</flux:heading>
                        <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                            {{ $skill->description }}
                        </p>
                    </div>

                    <flux:separator />

                    <div>
                        <flux:heading size="lg">Pemilik Skill</flux:heading>
                        <p class="mt-2">{{ $skill->user->name }}</p>
                        @include('ulasan.rating', ['user' => $skill->user])

                        @if ($skill->user_id !== auth()->id() && $skill->is_aktif)
                            <flux:button
                                :href="route('sesi.create', ['current_team' => request()->route('current_team'), 'skill' => $skill->id])"
                                variant="primary">
                                Ajukan Sesi
                            </flux:button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>

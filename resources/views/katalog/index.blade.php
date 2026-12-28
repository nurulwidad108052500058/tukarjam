<x-layouts::app.sidebar :title="'Katalog Skill'">
    <flux:main>
        <div class="space-y-6">
            <div>
                <flux:heading size="xl">Katalog Skill</flux:heading>
                <flux:subheading>Temukan skill menarik dari pengguna TukarJam.</flux:subheading>
            </div>

            {{-- Form Pencarian dan Filter --}}
            <form method="GET" action="{{ route('katalog.index') }}"
                class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <flux:input
                    name="q"
                    placeholder="Cari skill..."
                    value="{{ request('q') }}"
                />

                <flux:select name="kategori" placeholder="Semua Kategori">
                    <flux:select.option value="">Semua Kategori</flux:select.option>
                    @foreach ($kategori as $item)
                        <flux:select.option value="{{ $item->id }}"
                            :selected="request('kategori') == $item->id">
                            {{ $item->nama }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select name="level" placeholder="Semua Level">
                    <flux:select.option value="">Semua Level</flux:select.option>
                    <flux:select.option value="pemula">Pemula</flux:select.option>
                    <flux:select.option value="menengah">Menengah</flux:select.option>
                    <flux:select.option value="mahir">Mahir</flux:select.option>
                </flux:select>

                <flux:button type="submit" variant="primary">
                    Cari
                </flux:button>
            </form>

            {{-- Daftar Skill --}}
            @if ($skills->count())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($skills as $skill)
                        <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                            @if ($skill->photo)
                                <img
                                    src="{{ asset('storage/' . $skill->photo) }}"
                                    alt="{{ $skill->title }}"
                                    class="mb-4 h-40 w-full rounded-lg object-cover"
                                >
                            @endif

                            <div class="space-y-2">
                                <flux:heading size="lg">
                                    {{ $skill->title }}
                                </flux:heading>

                                <flux:badge>{{ $skill->kategori->nama }}</flux:badge>
                                <flux:badge color="blue">{{ ucfirst($skill->level) }}</flux:badge>

                                <p class="text-sm text-zinc-600 dark:text-zinc-300">
                                    {{ Str::limit($skill->description, 100) }}
                                </p>

                                <p class="text-sm">
                                    Pemilik: <strong>{{ $skill->user->name }}</strong>
                                </p>

                                @include('ulasan.rating', ['user' => $skill->user])

                                <flux:button
                                    :href="route('katalog.show', $skill->id)"
                                    variant="outline"
                                    size="sm"
                                >
                                    Lihat Detail
                                </flux:button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    {{ $skills->links() }}
                </div>
            @else
                <div class="rounded-xl border border-dashed p-8 text-center">
                    <flux:heading size="lg">Skill tidak ditemukan</flux:heading>
                    <p class="mt-2 text-sm text-zinc-500">
                        Coba gunakan kata kunci atau filter lainnya.
                    </p>
                </div>
            @endif
        </div>
    </flux:main>
</x-layouts::app.sidebar>

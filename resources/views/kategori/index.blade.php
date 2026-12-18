<x-layouts::app.sidebar>
    <flux:main>
        <div class="flex flex-col gap-6">
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading size="xl">Kategori Skill</flux:heading>
                    <flux:subheading>
                        Kelola kategori skill yang tersedia.
                    </flux:subheading>
                </div>

                <flux:button variant="primary" icon="plus" :href="route('kategori.create')">
                    Tambah Kategori
                </flux:button>
            </div>

            @if (session('success'))
                <flux:badge color="green">
                    {{ session('success') }}
                </flux:badge>
            @endif

            <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-100 dark:bg-zinc-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Kategori</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kategori as $item)
                            <tr class="border-t border-zinc-200 dark:border-zinc-700">
                                <td class="px-4 py-3">
                                    {{ $kategori->firstItem() + $loop->index }}
                                </td>
                                <td class="px-4 py-3">{{ $item->nama }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <flux:button size="sm" variant="filled" :href="route('kategori.edit', $item->id)">
                                            Edit
                                        </flux:button>

                                        <form action="{{ route('kategori.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <flux:button size="sm" variant="danger" type="submit">
                                                Hapus
                                            </flux:button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-zinc-500">
                                    Belum ada kategori skill.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $kategori->links() }}
        </div>
    </flux:main>
</x-layouts::app.sidebar>

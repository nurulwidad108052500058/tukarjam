<x-layouts::app.sidebar>
    <flux:main>
        <div class="flex flex-col gap-6">
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading size="xl">Skill Saya</flux:heading>
                    <flux:subheading>
                        Kelola skill dan portofolio yang kamu miliki.
                    </flux:subheading>
                </div>

                <flux:button variant="primary" icon="plus" :href="route('skill.create')">
                    Tambah Skill
                </flux:button>
            </div>

            @if (session('success'))
                <flux:badge color="green">
                    {{ session('success') }}
                </flux:badge>
            @endif

            <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
                <table class="datatable w-full text-sm text-left">
                    <thead class="bg-zinc-100 dark:bg-zinc-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Skill</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Level</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($skills as $skill)
                            <tr class="border-t border-zinc-200 dark:border-zinc-700">
                                <td class="px-4 py-3">
                                    {{ $skills->firstItem() + $loop->index }}
                                </td>
                                <td class="px-4 py-3">{{ $skill->title }}</td>
                                <td class="px-4 py-3">
                                    {{ $skill->kategori->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ ucfirst($skill->level) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <flux:button size="sm" variant="filled" :href="route('skill.edit', $skill->id)">
                                            Edit
                                        </flux:button>

                                        <form action="{{ route('skill.destroy', $skill->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus skill ini?')">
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
                                <td colspan="5" class="px-4 py-6 text-center text-zinc-500">
                                    Kamu belum memiliki skill.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $skills->links() }}
        </div>
    </flux:main>
</x-layouts::app.sidebar>

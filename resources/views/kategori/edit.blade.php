<x-layouts::app.sidebar>
    <flux:main>
        <div class="flex flex-col gap-6 max-w-2xl">
            <div>
                <flux:heading size="xl">Edit Kategori Skill</flux:heading>
                <flux:subheading>
                    Perbarui nama kategori skill.
                </flux:subheading>
            </div>

            <form action="{{ route('kategori.update', $kategori->id) }}"
                method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <flux:input
                    name="nama"
                    label="Nama Kategori"
                    value="{{ old('nama', $kategori->nama) }}"
                    required
                />

                @error('nama')
                    <flux:text color="red">{{ $message }}</flux:text>
                @enderror

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">
                        Simpan Perubahan
                    </flux:button>

                    <flux:button
                        href="{{ route('kategori.index') }}"
                        variant="ghost">
                        Batal
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:main>
</x-layouts::app.sidebar>

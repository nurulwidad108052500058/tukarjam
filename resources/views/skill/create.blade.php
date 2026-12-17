<x-layouts::app.sidebar>
    <flux:main>
        <div class="flex flex-col gap-6 max-w-2xl">
            <div>
                <flux:heading size="xl">Tambah Skill</flux:heading>
                <flux:subheading>
                    Tambahkan kemampuan dan portofolio yang kamu miliki.
                </flux:subheading>
            </div>

            <form action="{{ route('skill.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="flex flex-col gap-4">

                @csrf

                <flux:input
                    name="title"
                    label="Nama Skill"
                    placeholder="Contoh: Desain Grafis"
                    value="{{ old('title') }}"
                    required
                />
                @error('title')
                    <flux:text color="red">{{ $message }}</flux:text>
                @enderror

                <flux:field>
                    <flux:label>Kategori Skill</flux:label>
                    <flux:select name="kategori_skill_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}"
                                @selected(old('kategori_skill_id') == $item->id)>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </flux:select>
                    @error('kategori_skill_id')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Deskripsi</flux:label>
                    <flux:textarea
                        name="description"
                        placeholder="Ceritakan kemampuan dan pengalamanmu..."
                        required
                    >{{ old('description') }}</flux:textarea>
                    @error('description')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Level Kemampuan</flux:label>
                    <flux:select name="level" required>
                        <option value="">Pilih level</option>
                        <option value="pemula" @selected(old('level') == 'pemula')>Pemula</option>
                        <option value="menengah" @selected(old('level') == 'menengah')>Menengah</option>
                        <option value="mahir" @selected(old('level') == 'mahir')>Mahir</option>
                    </flux:select>
                    @error('level')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Foto Portofolio (Opsional)</flux:label>
                    <input
                        type="file"
                        name="photo"
                        accept="image/*"
                        class="block w-full text-sm"
                    >
                    <flux:description>
                        Format gambar, maksimal 2 MB.
                    </flux:description>
                    @error('photo')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">
                        Simpan Skill
                    </flux:button>

                    <flux:button href="{{ route('skill.index') }}" variant="ghost">
                        Batal
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:main>
</x-layouts::app.sidebar>

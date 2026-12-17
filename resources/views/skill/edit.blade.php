<x-layouts::app.sidebar>
    <flux:main>
        <div class="flex flex-col gap-6 max-w-2xl">
            <div>
                <flux:heading size="xl">Edit Skill</flux:heading>
                <flux:subheading>
                    Perbarui informasi skill dan portofoliomu.
                </flux:subheading>
            </div>

            <form action="{{ route('skill.update', $skill->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="flex flex-col gap-4">

                @csrf
                @method('PUT')

                <flux:input
                    name="title"
                    label="Nama Skill"
                    value="{{ old('title', $skill->title) }}"
                    required
                />
                @error('title')
                    <flux:error>{{ $message }}</flux:error>
                @enderror

                <flux:field>
                    <flux:label>Kategori Skill</flux:label>
                    <flux:select name="kategori_skill_id" required>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}"
                                @selected(old('kategori_skill_id', $skill->kategori_skill_id) == $item->id)>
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
                    <flux:textarea name="description" required>{{ old('description', $skill->description) }}</flux:textarea>
                    @error('description')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Level Kemampuan</flux:label>
                    <flux:select name="level" required>
                        <option value="pemula" @selected(old('level', $skill->level) == 'pemula')>Pemula</option>
                        <option value="menengah" @selected(old('level', $skill->level) == 'menengah')>Menengah</option>
                        <option value="mahir" @selected(old('level', $skill->level) == 'mahir')>Mahir</option>
                    </flux:select>
                    @error('level')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Foto Portofolio</flux:label>

                    @if ($skill->photo)
                        <img
                            src="{{ asset('storage/' . $skill->photo) }}"
                            alt="Foto portofolio"
                            class="w-32 h-32 object-cover rounded-lg mb-2"
                        >
                    @endif

                    <input
                        type="file"
                        name="photo"
                        accept="image/*"
                        class="block w-full text-sm"
                    >

                    <flux:description>
                        Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                    </flux:description>

                    @error('photo')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">
                        Simpan Perubahan
                    </flux:button>

                    <flux:button href="{{ route('skill.index') }}" variant="ghost">
                        Batal
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:main>
</x-layouts::app.sidebar>

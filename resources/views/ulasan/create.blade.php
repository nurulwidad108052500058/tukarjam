<x-layouts::app :title="'Beri Ulasan'">
    <form method="POST" class="max-w-lg space-y-4"
        action="{{ route('ulasan.store', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}">
        @csrf
        <h1 class="text-xl font-semibold">Ulasan: {{ $sesi->skill->title }}</h1>

        <label class="block">Rating (1-5)
            <input type="number" name="rating" min="1" max="5" value="{{ old('rating') }}" required
                class="w-full rounded-lg border p-2">
        </label>
        @error('rating') <p class="text-red-500">{{ $message }}</p> @enderror

        <label class="block">Komentar
            <textarea name="komentar" rows="4" class="w-full rounded-lg border p-2">{{ old('komentar') }}</textarea>
        </label>

        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-white">Kirim</button>
    </form>
</x-layouts::app>

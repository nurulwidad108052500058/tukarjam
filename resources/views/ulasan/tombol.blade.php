@if ($sesi->status === 'selesai')
    @if ($sesi->ulasans->contains('reviewer_id', auth()->id()))
        <p class="self-center text-sm text-green-600">Ulasan sudah dikirim.</p>
    @else
        <a href="{{ route('ulasan.create', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
            class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white">Beri Ulasan</a>
    @endif
@endif

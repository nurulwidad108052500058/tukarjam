<p class="text-sm text-yellow-600">
    @if ($user->ulasans_diterima_avg_rating)
        ★ {{ number_format((float) $user->ulasans_diterima_avg_rating, 1) }} / 5
    @else
        Belum ada rating
    @endif
</p>

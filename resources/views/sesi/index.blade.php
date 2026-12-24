<x-layouts::app.sidebar :title="'Sesi Saya'">
    <flux:main>
        <div class="mx-auto max-w-5xl space-y-6">
            <h1 class="text-2xl font-semibold">Sesi Saya</h1>

            <div class="space-y-6">
                <section>
                    <h2 class="mb-4 text-lg font-semibold">Sesi Masuk</h2>

                    @forelse ($sesiSebagaiPemberi as $sesi)
                        <div class="mb-4 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                            <h3 class="font-semibold">{{ $sesi->skill->title }}</h3>
                            <p>Pemohon: {{ $sesi->penerima->name }}</p>
                            <p>Jadwal: {{ $sesi->jadwal_mulai }}</p>
                            <p>Durasi: {{ $sesi->durasi_jam }} jam</p>
                            <p>Lokasi: {{ $sesi->lokasi }}</p>
                            <p>Status: {{ ucfirst($sesi->status) }}</p>

                            @if ($sesi->status !== 'selesai' && $sesi->status !== 'dibatalkan')
                                <form method="POST"
                                    action="{{ route('sesi.batalkan', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                    class="mt-4"
                                    data-confirm
                                    data-confirm-title="Batalkan sesi?"
                                    data-confirm-text="Sesi ini akan dibatalkan.">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-white">
                                        Batalkan Sesi
                                    </button>
                                </form>
                            @endif

                            @if ($sesi->status === 'diajukan')
                                <div class="mt-4 flex gap-2">
                                    <form method="POST"
                                        action="{{ route('sesi.terima', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                        data-confirm
                                        data-confirm-title="Terima sesi?"
                                        data-confirm-text="Kamu yakin ingin menerima pengajuan sesi ini?">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-white">
                                            Terima
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('sesi.tolak', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                        data-confirm
                                        data-confirm-title="Tolak sesi?"
                                        data-confirm-text="Pengajuan sesi ini akan ditolak.">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-white">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @endif

                            @if ($sesi->status === 'diterima' && !$sesi->konfirmasi_pemberi)
                                <form method="POST"
                                    action="{{ route('sesi.konfirmasiSelesai', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                    class="mt-4"
                                    data-confirm
                                    data-confirm-title="Konfirmasi sesi selesai?"
                                    data-confirm-text="Pastikan sesi sudah selesai sebelum mengonfirmasi.">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-white">
                                        Konfirmasi Selesai
                                    </button>
                                </form>
                            @elseif ($sesi->konfirmasi_pemberi)
                                <p class="mt-4 text-sm text-green-600">Kamu sudah mengonfirmasi penyelesaian.</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-zinc-500">Belum ada sesi masuk.</p>
                    @endforelse
                </section>

                <section>
                    <h2 class="mb-4 text-lg font-semibold">Sesi Diajukan</h2>

                    @forelse ($sesiSebagaiPenerima as $sesi)
                        <div class="mb-4 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                            <h3 class="font-semibold">{{ $sesi->skill->title }}</h3>
                            <p>Pemberi: {{ $sesi->pemberi->name }}</p>
                            <p>Jadwal: {{ $sesi->jadwal_mulai }}</p>
                            <p>Durasi: {{ $sesi->durasi_jam }} jam</p>
                            <p>Lokasi: {{ $sesi->lokasi }}</p>
                            <p>Status: {{ ucfirst($sesi->status) }}</p>

                            @if ($sesi->status !== 'selesai' && $sesi->status !== 'dibatalkan')
                                <form method="POST"
                                    action="{{ route('sesi.batalkan', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                    class="mt-4"
                                    data-confirm
                                    data-confirm-title="Batalkan sesi?"
                                    data-confirm-text="Sesi ini akan dibatalkan.">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-white">
                                        Batalkan Sesi
                                    </button>
                                </form>
                            @endif

                            @if ($sesi->status === 'diterima' && !$sesi->konfirmasi_penerima)
                                <form method="POST"
                                    action="{{ route('sesi.konfirmasiSelesai', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                    class="mt-4"
                                    data-confirm
                                    data-confirm-title="Konfirmasi sesi selesai?"
                                    data-confirm-text="Pastikan sesi sudah selesai sebelum mengonfirmasi.">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-white">
                                        Konfirmasi Selesai
                                    </button>
                                </form>
                            @elseif ($sesi->konfirmasi_penerima)
                                <p class="mt-4 text-sm text-green-600">Kamu sudah mengonfirmasi penyelesaian.</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-zinc-500">Belum ada sesi yang diajukan.</p>
                    @endforelse
                </section>
            </div>
        </div>
    </flux:main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[data-confirm]').forEach(function (form) {
                form.addEventListener('submit', async function (event) {
                    event.preventDefault();

                    const result = await Swal.fire({
                        title: form.dataset.confirmTitle,
                        text: form.dataset.confirmText,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, lanjutkan',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                    });

                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-layouts::app.sidebar>
```

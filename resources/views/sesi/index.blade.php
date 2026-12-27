<x-layouts::app.sidebar :title="'Sesi Saya'">
    <flux:main>
        <div class="mx-auto max-w-5xl space-y-6">
            <div>
                <h1 class="text-2xl font-semibold">Sesi Saya</h1>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Kelola sesi pertukaran skill kamu.
                </p>
            </div>

            <div>
                <div class="flex gap-2 border-b border-zinc-200 dark:border-zinc-700">
                    <button type="button" data-tab="masuk"
                        class="session-tab border-b-2 border-blue-600 px-4 py-3 text-sm font-semibold text-blue-600">
                        Sesi Masuk ({{ $sesiSebagaiPemberi->count() }})
                    </button>

                    <button type="button" data-tab="diajukan"
                        class="session-tab border-b-2 border-transparent px-4 py-3 text-sm font-semibold text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200">
                        Sesi Diajukan ({{ $sesiSebagaiPenerima->count() }})
                    </button>
                </div>

                {{-- Sesi Masuk --}}
                <div id="tab-masuk" class="session-panel mt-6 space-y-4">
                    @forelse ($sesiSebagaiPemberi as $sesi)
                        @php
                            $statusClass = match ($sesi->status) {
                                'diajukan'
                                    => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300',
                                'diterima' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
                                'ditolak' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
                                'dibatalkan' => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300',
                                'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
                                default => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300',
                            };
                        @endphp

                        <div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-semibold">{{ $sesi->skill->title }}</h3>
                                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                                        Pemohon: {{ $sesi->penerima->name }}
                                    </p>
                                </div>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($sesi->status) }}
                                </span>
                            </div>

                            <div class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                                <p><span class="text-zinc-500">Jadwal:</span> {{ $sesi->jadwal_mulai }}</p>
                                <p><span class="text-zinc-500">Durasi:</span> {{ $sesi->durasi_jam }} jam</p>
                                <p><span class="text-zinc-500">Lokasi:</span> {{ $sesi->lokasi }}</p>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2">
                                @include('ulasan.tombol')
                                @if ($sesi->status === 'diajukan')
                                    <form method="POST"
                                        action="{{ route('sesi.terima', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                        data-confirm data-confirm-title="Terima sesi?"
                                        data-confirm-text="Kamu yakin ingin menerima pengajuan sesi ini?">
                                        @csrf
                                        <button type="submit"
                                            class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                                            Terima
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('sesi.tolak', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                        data-confirm data-confirm-title="Tolak sesi?"
                                        data-confirm-text="Pengajuan sesi ini akan ditolak.">
                                        @csrf
                                        <button type="submit"
                                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                                            Tolak
                                        </button>
                                    </form>
                                @endif

                                @if ($sesi->status === 'diterima' && !$sesi->konfirmasi_pemberi)
                                    <form method="POST"
                                        action="{{ route('sesi.konfirmasiSelesai', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                        data-confirm data-confirm-title="Konfirmasi sesi selesai?"
                                        data-confirm-text="Pastikan sesi sudah selesai sebelum mengonfirmasi.">
                                        @csrf
                                        <button type="submit"
                                            class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                                            Konfirmasi Selesai
                                        </button>
                                    </form>
                                @elseif ($sesi->konfirmasi_pemberi)
                                    <p class="self-center text-sm text-green-600">
                                        Kamu sudah mengonfirmasi penyelesaian.
                                    </p>
                                @endif

                                @if (in_array($sesi->status, ['diajukan', 'diterima']))
                                    <form method="POST"
                                        action="{{ route('sesi.batalkan', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                        data-confirm data-confirm-title="Batalkan sesi?"
                                        data-confirm-text="Sesi ini akan dibatalkan.">
                                        @csrf
                                        <button type="submit"
                                            class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:hover:bg-red-950">
                                            Batalkan Sesi
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div
                            class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">
                            <p class="text-sm text-zinc-500">Belum ada sesi masuk.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Sesi Diajukan --}}
                <div id="tab-diajukan" class="session-panel mt-6 space-y-4" style="display: none;">
                    @forelse ($sesiSebagaiPenerima as $sesi)
                        @php
                            $statusClass = match ($sesi->status) {
                                'diajukan'
                                    => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300',
                                'diterima' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
                                'ditolak' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
                                'dibatalkan' => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300',
                                'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
                                default => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300',
                            };
                        @endphp

                        <div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-semibold">{{ $sesi->skill->title }}</h3>
                                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                                        Pemberi: {{ $sesi->pemberi->name }}
                                    </p>
                                </div>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($sesi->status) }}
                                </span>
                            </div>

                            <div class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                                <p><span class="text-zinc-500">Jadwal:</span> {{ $sesi->jadwal_mulai }}</p>
                                <p><span class="text-zinc-500">Durasi:</span> {{ $sesi->durasi_jam }} jam</p>
                                <p><span class="text-zinc-500">Lokasi:</span> {{ $sesi->lokasi }}</p>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2">
                                @include('ulasan.tombol')
                                @if ($sesi->status === 'diterima' && !$sesi->konfirmasi_penerima)
                                    <form method="POST"
                                        action="{{ route('sesi.konfirmasiSelesai', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                        data-confirm data-confirm-title="Konfirmasi sesi selesai?"
                                        data-confirm-text="Pastikan sesi sudah selesai sebelum mengonfirmasi.">
                                        @csrf
                                        <button type="submit"
                                            class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                                            Konfirmasi Selesai
                                        </button>
                                    </form>
                                @elseif ($sesi->konfirmasi_penerima)
                                    <p class="self-center text-sm text-green-600">
                                        Kamu sudah mengonfirmasi penyelesaian.
                                    </p>
                                @endif

                                @if (in_array($sesi->status, ['diajukan', 'diterima']))
                                    <form method="POST"
                                        action="{{ route('sesi.batalkan', ['current_team' => request()->route('current_team'), 'sesi' => $sesi->id]) }}"
                                        data-confirm data-confirm-title="Batalkan sesi?"
                                        data-confirm-text="Sesi ini akan dibatalkan.">
                                        @csrf
                                        <button type="submit"
                                            class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:hover:bg-red-950">
                                            Batalkan Sesi
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div
                            class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">
                            <p class="text-sm text-zinc-500">Belum ada sesi yang diajukan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </flux:main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.session-tab');
            const panels = document.querySelectorAll('.session-panel');

            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    const target = tab.dataset.tab;

                    tabs.forEach(function(item) {
                        item.classList.remove('border-blue-600', 'text-blue-600');
                        item.classList.add('border-transparent', 'text-zinc-500');
                    });

                    tab.classList.add('border-blue-600', 'text-blue-600');
                    tab.classList.remove('border-transparent', 'text-zinc-500');

                    panels.forEach(function(panel) {
                        panel.style.display = 'none';
                    });

                    document.getElementById('tab-' + target).style.display = 'block';
                });
            });

            document.querySelectorAll('form[data-confirm]').forEach(function(form) {
                form.addEventListener('submit', async function(event) {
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

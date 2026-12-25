<x-layouts::app.sidebar :title="'Riwayat Transaksi'">
    <flux:main>
        <div class="mx-auto max-w-5xl space-y-6">
            <div>
                <h1 class="text-2xl font-semibold">Riwayat Transaksi Kredit</h1>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Lihat semua aktivitas perubahan saldo kredit kamu.
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-100 dark:bg-zinc-800">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-4 py-3 text-left font-semibold">Keterangan</th>
                            <th class="px-4 py-3 text-left font-semibold">Tipe</th>
                            <th class="whitespace-nowrap px-4 py-3 text-right font-semibold">Jumlah</th>
                            <th class="whitespace-nowrap px-4 py-3 text-right font-semibold">Saldo Setelah</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($transaksi as $item)
                            @php
                                $tipeClass = match ($item->tipe) {
                                    'debit' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
                                    'kredit' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'bonus_awal' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                    default => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300',
                                };

                                $tipeLabel = match ($item->tipe) {
                                    'bonus_awal' => 'Bonus Awal',
                                    'kredit' => 'Kredit',
                                    'debit' => 'Debit',
                                    default => ucfirst($item->tipe),
                                };
                            @endphp

                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="whitespace-nowrap px-4 py-3">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $item->keterangan ?? 'Transaksi sesi' }}
                                </td>

                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $tipeClass }}">
                                        {{ $tipeLabel }}
                                    </span>
                                </td>

                                <td
                                    class="whitespace-nowrap px-4 py-3 text-right font-medium {{ $item->tipe === 'debit' ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}">
                                    {{ $item->tipe === 'debit' ? '-' : '+' }}{{ $item->jumlah_jam }} jam
                                </td>

                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    {{ $item->saldo_setelah }} jam
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-zinc-500">
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>

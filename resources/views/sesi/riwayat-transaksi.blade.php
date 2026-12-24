
<x-layouts::app.sidebar :title="'Riwayat Transaksi'">
    <flux:main>
        <div class="mx-auto max-w-5xl space-y-6">
            <h1 class="text-2xl font-semibold">Riwayat Transaksi Kredit</h1>

            <div class="overflow-x-auto rounded-xl border">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-100 dark:bg-zinc-800">
                        <tr>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Keterangan</th>
                            <th class="px-4 py-3 text-left">Tipe</th>
                            <th class="px-4 py-3 text-right">Jumlah</th>
                            <th class="px-4 py-3 text-right">Saldo Setelah</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transaksi as $item)
                            <tr class="border-t">
                                <td class="px-4 py-3">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $item->keterangan ?? 'Transaksi sesi' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ ucfirst($item->tipe) }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    {{ $item->tipe === 'debit' ? '-' : '+' }}{{ $item->jumlah_jam }} jam
                                </td>
                                <td class="px-4 py-3 text-right">
                                    {{ $item->saldo_setelah }} jam
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-zinc-500">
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

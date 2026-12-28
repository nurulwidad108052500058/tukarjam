<?php

namespace App\Exports;

use App\Models\Sesi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SesiExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function __construct(private int $userId) {}

    /** @return Collection<int, covariant array<int, mixed>> */
    public function collection(): Collection
    {
        return Sesi::with(['skill', 'pemberi', 'penerima'])
            ->where('pemberi_id', $this->userId)
            ->orWhere('penerima_id', $this->userId)
            ->get()
            ->toBase()
            ->map(fn (Sesi $sesi) => [
                $sesi->skill->title,
                $sesi->pemberi->name,
                $sesi->penerima->name,
                (string) $sesi->jadwal_mulai,
                $sesi->durasi_jam,
                $sesi->status,
            ]);
    }

    /** @return array<int, string> */
    public function headings(): array
    {
        return ['Skill', 'Pemberi', 'Penerima', 'Jadwal', 'Durasi (jam)', 'Status'];
    }
}

<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EventsExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles
{
    /**
     * Mengambil data event.
     */
    public function collection()
    {
        return Event::with('kategori')
            ->orderBy('tanggal_waktu', 'asc')
            ->get()
            ->map(function ($event) {

                return [

                    $event->id,

                    $event->judul,

                    $event->kategori->nama ?? '-',

                    optional($event->tanggal_waktu)->format('d-m-Y H:i'),

                    $event->lokasi,

                    $event->status,

                    strip_tags($event->deskripsi),

                ];
            });
    }

    /**
     * Header Excel.
     */
    public function headings(): array
    {
        return [

            'ID',

            'Judul Event',

            'Kategori',

            'Tanggal Event',

            'Lokasi',

            'Status',

            'Deskripsi',

        ];
    }

    /**
     * Styling Header.
     */
    public function styles(Worksheet $sheet)
    {
        return [

            1 => [

                'font' => [

                    'bold' => true,

                    'size' => 12,

                ],

            ],

        ];
    }
}
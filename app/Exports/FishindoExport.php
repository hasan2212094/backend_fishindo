<?php

namespace App\Exports;

use App\Models\Fishindo;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class FishindoExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithEvents,
    WithCustomStartCell,
    WithTitle
{
    /**
     * Ambil data
     */
    public function collection()
    {
        return Fishindo::with(['jenisikan', 'userBy'])->orderBy('date', 'desc')->get();
    }

    /**
     * Mulai tabel dari cell A5
     */
    public function startCell(): string
    {
        return 'A5';
    }

    /**
     * Header tabel
     */
    public function headings(): array
    {
        return [
            'Tanggal',
            'Lokasi',
            'Nelayan',
            'Timbangan (Kg)',
            'Harga (Rp)',
            'Jenis Ikan',
            'Input Oleh',
        ];
    }

    /**
     * Mapping data ke kolom
     */
    public function map($row): array
    {
        return [
            optional($row->date)->format('d-m-Y'),
            $row->lokasi,
            $row->nelayan,
            $row->timbangan,
            $row->harga,
            $row->jenisikan?->name ?? '-',
            $row->userBy?->name ?? '-',
        ];
    }

    /**
     * Nama Sheet
     */
    public function title(): string
    {
        return 'Laporan Fishindo';
    }

    /**
     * Styling Excel
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                // Judul utama
                $event->sheet->mergeCells('A1:F1');
                $event->sheet->setCellValue('A1', 'LAPORAN DATA PENANGKAPAN IKAN');

                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                // Sub judul
                $event->sheet->mergeCells('A2:F2');
                $event->sheet->setCellValue(
                    'A2',
                    'Tanggal Cetak: ' . now()->format('d-m-Y H:i')
                );

                $event->sheet->getStyle('A2')->applyFromArray([
                    'alignment' => [
                        'horizontal' => 'center',
                    ],
                ]);

                // Header tabel
                $event->sheet->getStyle('A5:F5')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                        ],
                    ],
                ]);

                // Border seluruh data
                $lastRow = $event->sheet->getHighestRow();
                $event->sheet->getStyle("A5:F{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                        ],
                    ],
                ]);

                // Auto width kolom
                foreach (range('A', 'F') as $column) {
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }
}

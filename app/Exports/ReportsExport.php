<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportsExport implements FromArray, WithHeadings, WithTitle, WithStyles
{
    protected $data;
    protected $title;

    public function __construct(array $data, string $title)
    {
        $this->data  = $data;
        $this->title = $title;
    }

    public function array(): array
    {
        return $this->data ?: [];
    }

    public function headings(): array
    {
        if (empty($this->data)) return [];
        return array_keys($this->data[0]);
    }

    public function title(): string
    {
        return $this->title;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '4CAF50']
            ]]
        ];
    }
}

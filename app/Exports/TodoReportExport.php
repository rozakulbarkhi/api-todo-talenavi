<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TodoReportExport implements FromView, WithColumnWidths, WithStyles
{
    protected $todos;
    protected $totalCount;
    protected $totalTimeTracked;

    public function __construct($todos)
    {
        $this->todos = $todos;
        $this->totalCount = $todos->count();
        $this->totalTimeTracked = $todos->sum('time_tracked');
    }

    public function view(): View
    {
        return view('exports.todo-report', [
            'todos' => $this->todos,
            'totalCount' => $this->totalCount,
            'totalTimeTracked' => $this->totalTimeTracked,
        ]);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 20,
            'C' => 15,
            'D' => 15,
            'E' => 15,
            'F' => 12,
        ];
    }


    public function styles(Worksheet $sheet)
    {
        $lastRow = $this->todos->count() + 3;

        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF']],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],

            ($lastRow - 1) . ':' . $lastRow => [
                'font' => [
                    'bold' => true,
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F2F2F2'],
                ],
                'borders' => [
                    'top' => [
                        'borderStyle' => Border::BORDER_THICK,
                    ],
                ],
            ],

            'A1:F' . $lastRow => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ],

            'A2:F' . ($lastRow - 2) => [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],

            'C:F' => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }
}

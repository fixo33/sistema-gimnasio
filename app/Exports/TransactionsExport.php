<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TransactionsExport implements FromView, ShouldAutoSize, WithStyles
{
    public function __construct($fechaInicial, $fechaFinal, $sucursales)
    {
        $this->fechaInicial = $fechaInicial;
        $this->fechaFinal = $fechaFinal;
        $this->sucursales = $sucursales;
    }
    // public function collection()
    // {
    //     return Transaction::all();
    // }

    public function view(): View
    {
        $sucursales = $this->sucursales;
        $reports = Transaction::whereBetween('admission_date',[$this->fechaInicial , $this->fechaFinal])
        ->where(function($query) use ($sucursales) {
            foreach ($sucursales as $idSuc) {
            $query = $query->orWhere('sucursal_id', $idSuc);
            }
        })->get();
        $this->rowTotal = count($reports);
        return view('excel.reports', [
            'reports' => $reports
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $rowStyle = $this->rowTotal + 6;
        $formatStyles1 = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => Color::COLOR_WHITE]
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['argb' => Color::COLOR_BLACK],
            ]
        ];
        return [
            // Style the first row as bold text.
            1    => $formatStyles1,
            'E' . $rowStyle => $formatStyles1,
            'F' . $rowStyle => $formatStyles1,
            'G' . $rowStyle => $formatStyles1,

            // Styling a specific cell by coordinate.
            // 'B2' => ['font' => ['italic' => true]],

            // Styling an entire column.
            // 'C'  => ['font' => ['size' => 16]],
        ];
    }
}

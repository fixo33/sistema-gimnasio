<?php

namespace App\Exports;

use App\Models\Operation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class OperationsExport implements FromView, ShouldAutoSize, WithStyles
{
    public function __construct($budget_id)
    {
        $this->budget_id = $budget_id;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     return Operation::where('budget_id', $this->budget_id)->get();
    // }

    public function view(): View
    {
        $operations = Operation::where('budget_id', $this->budget_id)->get();
        $this->rowTotal = count($operations);
        return view('excel.budgets', [
            'operations' => $operations
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $rowStyle = $this->rowTotal + 5;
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
            1    => $formatStyles1,
            'D' . $rowStyle => $formatStyles1,
        ];
    }
}

<?php

namespace App\Exports;

use App\Models\Transaction;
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

    public function view(): View
    {
        $sucursales = $this->sucursales;
        $before = array(
            'ingreso' => 0,
            'egreso' => 0
        );
        foreach ($before as $key => $value) {
            $before[$key] = Transaction::
                where('admission_date', '<', $this->fechaInicial)
                ->whereType($key)
                ->where(function($query) use ($sucursales) {
                    foreach ($sucursales as $idSuc) {
                        $query = $query->orWhere('sucursal_name', $idSuc);
                    }
                })
                ->sum('amount');
        }

        $utilidadAtrasada = $before['ingreso'] - $before['egreso'];

        $reports = Transaction::whereBetween('admission_date',[$this->fechaInicial , $this->fechaFinal])
        ->where(function($query) use ($sucursales) {
            foreach ($sucursales as $idSuc) {
                $query = $query->orWhere('sucursal_name', $idSuc);
            }
        })->get();

        $reportsIncome = $reports->filter(function($value) {
            return $value['type'] == "ingreso";
        });
        $reportsExpense = $reports->filter(function($value) {
            return $value['type'] == "egreso";
        });

        $this->rowTotal = count($reports);
        $this->rowIncome = count($reportsIncome);
        $this->rowExpense = count($reportsExpense);
        return view('excel.reports', compact('reportsIncome', 'reportsExpense', 'utilidadAtrasada'));
    }

    public function styles(Worksheet $sheet)
    {
        $rowStyle1 = $this->rowTotal + 8;
        $rowStyle2 = $rowStyle1 + 4;
        $rowStyle3 = $rowStyle1 + 1;
        $rowStyle4 = $rowStyle2 + 1;
        $rowIncome = $this->rowIncome + 3;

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
        $formatStylesGreen = [
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['argb' => Color::COLOR_GREEN],
            ]
        ];
        $formatStylesRed = [
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['argb' => Color::COLOR_RED],
            ]
        ];
        $formatStylesCyan = [
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
            'startColor' => ['argb' => Color::COLOR_CYAN],
            ]
        ];
        $styles = [
            // Style the first row as bold text.
            1    => $formatStyles1,
            $rowIncome => $formatStyles1,
            'E' . $rowStyle1 => $formatStyles1,
            'F' . $rowStyle1 => $formatStyles1,
            'G' . $rowStyle1 => $formatStyles1,
            'F' . $rowStyle2 => $formatStyles1,
            'G' . $rowStyle2 => $formatStyles1,
            // utilidad actual
            'E' . $rowStyle3 => $formatStylesGreen,
            'F' . $rowStyle3 => $formatStylesRed,
            'G' . $rowStyle3 => $formatStylesCyan,
            // utilidad neta
            'F' . $rowStyle4 => $formatStylesCyan,
        ];

        $sizeIncome = $this->rowIncome + 1;
        for ($i=2; $i <= $sizeIncome; $i++) {
            $styles['H'.$i] = $formatStylesGreen;
        }
        $sizeExpense = $this->rowExpense + $this->rowIncome + 3;
        $startExpense = $sizeIncome + 3;
        for ($i=$startExpense; $i <= $sizeExpense; $i++) {
            $styles['H'.$i] = $formatStylesRed;
        }

        return $styles;
    }
}

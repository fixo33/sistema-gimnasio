<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    public function export(Request $request)
    {
        $data = $request->all();
        $sucursal_ids = explode(',', $data['sucursales']);
        return Excel::download(
            new TransactionsExport(
                $data['fecha_inicial'],
                $data['fecha_final'],
                $sucursal_ids
            ), 'reporte-'.$data['fecha_inicial'].'-a-'.$data['fecha_final'].'.xlsx');
    }
}

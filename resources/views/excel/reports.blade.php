@php
    $totalIngresos = 0;
    $totalEgresos = 0;
@endphp
<table>
    <thead>
    <tr>
        <th>Sucursal</th>
        <th>Fecha</th>
        <th>Turno</th>
        <th>Tipo de registro</th>
        <th>Nombre Ingreso</th>
        <th>Descripcion</th>
        <th>Nombre del usuario</th>
        <th>Monto</th>
    </tr>
    </thead>
    <tbody>
    @foreach($reportsIncome as $report)
        <tr>
            <td>{{ $report->sucursal_name }}</td>
            <td>{{ $report->admission_date }}</td>
            <td>{{ Str::ucfirst($report->shift) }}</td>
            <td>{{ Str::ucfirst($report->type) }}</td>
            <td>{{ Str::upper($report->transaction_description) }}</td>
            <td>{{ $report->general_description }}</td>
            <td>{{ $report->username }}</td>
            <td>{{ $report->amount }}</td>
            @php $totalIngresos += $report->amount; @endphp
        </tr>
    @endforeach
    @for ($i = 0; $i < 1; $i++)
        <tr>
            @for ($j = 0; $j < 7; $j++)
                <td></td>
            @endfor
        </tr>
    @endfor
    <tr>
        <th>Sucursal</th>
        <th>Fecha</th>
        <th>Turno</th>
        <th>Tipo de registro</th>
        <th>Nombre Egreso</th>
        <th>Descripcion</th>
        <th>Nombre del usuario</th>
        <th>Monto</th>
    </tr>
    @foreach($reportsExpense as $report)
        <tr>
            <td>{{ $report->sucursal_name }}</td>
            <td>{{ $report->admission_date }}</td>
            <td>{{ Str::ucfirst($report->shift) }}</td>
            <td>{{ Str::ucfirst($report->type) }}</td>
            <td>{{ $report->transaction_description }}</td>
            <td>{{ $report->general_description }}</td>
            <td>{{ $report->username }}</td>
            <td>{{ $report->amount }}</td>
            @php $totalEgresos += $report->amount; @endphp
        </tr>
    @endforeach
    @for ($i = 0; $i < 4; $i++)
        <tr>
            @for ($j = 0; $j < 7; $j++)
                <td></td>
            @endfor
        </tr>
    @endfor
    </tbody>
    <tfoot>
        <tr>
            @for ($p = 0; $p < 4; $p++)
                <td></td>
            @endfor
            <th>Total Ingresos</th>
            <th>Total Egresos</th>
            <th>Utilidad Actual</th>
        </tr>
        <tr>
            @for ($p = 0; $p < 4; $p++)
                <td></td>
            @endfor
            @php $utilidadActual = $totalIngresos - $totalEgresos; @endphp
            <td>{{$totalIngresos}}</td>
            <td>{{$totalEgresos}}</td>
            <td>{{$utilidadActual}}</td>
        </tr>
        @for ($i = 0; $i < 2; $i++)
        <tr>
            @for ($j = 0; $j < 7; $j++)
                <td></td>
            @endfor
        </tr>
        @endfor
        <tr>
            @for ($p = 0; $p < 5; $p++)
                <td></td>
            @endfor
            <th>Utilidad Atrasada</th>
            <th>Utilidad Neta</th>
        </tr>
        <tr>
            @for ($p = 0; $p < 5; $p++)
                <td></td>
            @endfor
            @php $utilidadNeta = $utilidadAtrasada + $utilidadActual; @endphp
            <td>{{$utilidadAtrasada}}</td>
            <td>{{$utilidadNeta}}</td>
        </tr>
    </tfoot>
</table>

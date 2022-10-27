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
        <th>Descripcion</th>
        <th>Nombre del usuario</th>
        <th>Monto</th>
    </tr>
    </thead>
    <tbody>
    @foreach($reports as $report)
        <tr>
            <td>{{ $report->sucursal->name }}</td>
            <td>{{ $report->admission_date }}</td>
            <td>{{ Str::ucfirst($report->shift) }}</td>
            <td>{{ Str::ucfirst($report->type) }}</td>
            @if ($report->type == 'ingreso')
                <td>{{ Str::upper($report->income_description) }}</td>
                @php $totalIngresos += $report->amount; @endphp
            @else
                <td>{{ $report->expense->name }}</td>
                @php $totalEgresos += $report->amount; @endphp
            @endif
            <td>{{ $report->user->name }}</td>
            <td>{{ $report->amount }}</td>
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
            <th>Utilidad</th>
        </tr>
        <tr>
            @for ($p = 0; $p < 4; $p++)
                <td></td>
            @endfor
            @php $utilidad = $totalIngresos - $totalEgresos; @endphp
            <td>{{$totalIngresos}}</td>
            <td>{{$totalEgresos}}</td>
            <td>{{$utilidad}}</td>
        </tr>
    </tfoot>
</table>

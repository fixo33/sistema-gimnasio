@php
    $total = 0;
@endphp
<table>
    <thead>
    <tr>
        <th>Sucursal</th>
        <th>Tipo de Gasto</th>
        <th>Descripcion</th>
        <th>Monto</th>
    </tr>
    </thead>
    <tbody>
    @foreach($operations as $operation)
        <tr>
            <td>{{ $operation->sucursal->name }}</td>
            <td>{{ Str::ucfirst($operation->payment->type) }}</td>
            <td>{{ Str::ucfirst($operation->payment->name) }}</td>
            <td>{{ $operation->amount }}</td>
        </tr>
        @php $total += $operation->amount; @endphp
    @endforeach
    @for ($i = 0; $i < 3; $i++)
        <tr>
            @for ($j = 0; $j < 4; $j++)
                <td></td>
            @endfor
        </tr>
    @endfor
    </tbody>
    <tfoot>
        <tr>
            @for ($p = 0; $p < 3; $p++)
                <td></td>
            @endfor
            <th>Presupuesto</th>
        </tr>
        <tr>
            @for ($p = 0; $p < 3; $p++)
                <td></td>
            @endfor
            <td>{{$total}}</td>
        </tr>
    </tfoot>
</table>

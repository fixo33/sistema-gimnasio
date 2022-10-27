@extends('layouts.app')

@section('content')

<section class="card card-body">
    <div class="m-5">
        <div class="container-fluid">
            <form>
                <div class="mb-3">
                    <h2>Reportes</h2>
                </div>
                <div class="mb-3">
                    <label for="fecha_inicio" class="form-label">Fecha inicial</label>
                    <input id="fecha_inicio" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="fecha_final" class="form-label">Fecha final</label>
                    <input id="fecha_final" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="sucursal" class="form-label">Seleccionar sucursal</label>
                    <select id="list_sucursal" class="form-control">
                        <option value="sucursal1">sucursal 1</option>
                        <option value="sucursal2">sucursal 2</option>
                        <option value="sucursal3">sucursal 3</option>
                    </select>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary" type="submit">Generar</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

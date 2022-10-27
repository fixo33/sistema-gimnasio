@extends('layouts.app')

@section('content')

<section class="card card-body">
    <div class="m-5">
        <div class="container-fluid">
            <form>
                <div class="mb-3">
                    <h2>Corte de Caja</h2>
                </div>
                <div class="mb-3">
                    <label for="sucursal" class="form-label">Sucursal</label>
                    <select id="sucursal" class="form-control">
                        <option value="sucursal1">Sucursal 1</option>
                        <option value="sucursal2">Sucursal 2</option>
                        <option value="sucursal3">Sucursal 3</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input id="fecha" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="turno" class="form-label">Turno</label>
                    <select id="turno" class="form-control">
                        <option value="matutino">Matutino</option>
                        <option value="vespertino">Vespertino</option>
                    </select>
                </div>
                <div class="mb-3">
                    <h4>Ingresos</h4>
                </div>
                <div class="mb-3">
                    <label for="amount_subscription" class="form-label">Venta de suscripciones</label>
                    <input id="amount_subscription" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="amount_product" class="form-label">Venta de productos</label>
                    <input id="amount_product" type="text" class="form-control">
                </div>
                <div class="mb-3"><h4>Egresos</h4></div>
                <div class="mb-3">
                    <label for="amout_egreso" class="form-label">Monto</label>
                    <input id="amout_egreso" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="list_egresos" class="form-label">Lista de egresos</label>
                    <select id="list_egresos" class="form-control">
                        <option value="egresos1">Egresos 1</option>
                        <option value="egresos2">Egresos 2</option>
                        <option value="egresos3">Egresos 3</option>
                    </select>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary" type="submit">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

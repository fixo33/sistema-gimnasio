@extends('layouts.app')

@section('content')

<section class="card card-body">
    <div class="m-5">
        <div class="container-fluid">
            <form>
                <div class="mb-3">
                    <label for="name" class="form-label">Email</label>
                    <input id="name" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input id="password" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Rol</label>
                    <select id="role" class="form-control">
                        <option value="employee">Empleado</option>
                        <option value="admin">Administrador</option>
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

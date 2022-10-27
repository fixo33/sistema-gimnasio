@extends('layouts.app')

@section('content')

<section class="card card-body">
    <div class="m-5">
        <div class="container-fluid">
            <form>
                <div class="mb-3">
                    <label for="name" class="form-label">Descripción</label>
                    <input id="name" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary" type="submit">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

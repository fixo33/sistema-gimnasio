@extends('layouts.app')

@section('content')

<div class="container">
    <panel-component></panel-component>
    {{--
    <div class="panel bg-white p-5 border rounded-1">
        <div class="panel-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><input type="checkbox" class="check-all"></th>
                        <th>Email</th>
                        <th>Role </th>
                        <th width="120px"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (\App\Models\User::all() as $user)
                        <tr>
                            <td><input type="checkbox" name="ids[]" class="check-item" value="25459"></td>
                            <td class="email">{{ $user->email }}</td>
                            <td class="role">{{ $user->type }}</td>
                            <td class="d-flex justify-content-between">
                                <a href="#" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Edit</a>
                                <a href="#" class="btn btn-danger btn-sm"><i class="fa fa-edit"></i> Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
     --}}
</div>
@endsection

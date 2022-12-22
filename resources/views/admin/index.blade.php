@extends('layouts.app')

@section('title', $page)

@section('content')

<div class="container-xxl">
    <div class="content-header">
        <div class="container-fluid mb-4">
            @if(Auth::check()) <h1>@yield('title') @endif</h1>
        </div>
    </div>
    <panel-component></panel-component>
</div>
@endsection

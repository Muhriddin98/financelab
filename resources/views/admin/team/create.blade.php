@extends('adminlte::page')

@section('title', 'Jamoa a’zosini qo‘shish')

@section('content_header')
    <h1>Jamoa a’zosini qo‘shish</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card"><div class="card-body">
        <form action="{{ route('admin.team.store') }}" method="post" enctype="multipart/form-data">
            @include('admin.team._form')
        </form>
    </div></div>
@stop

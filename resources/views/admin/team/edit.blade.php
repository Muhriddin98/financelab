@extends('adminlte::page')

@section('title', 'Jamoa a’zosini tahrirlash')

@section('content_header')
    <h1>Jamoa a’zosini tahrirlash</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card"><div class="card-body">
        <form action="{{ route('admin.team.update', $member) }}" method="post" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.team._form')
        </form>
    </div></div>
@stop

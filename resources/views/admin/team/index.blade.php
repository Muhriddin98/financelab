@extends('adminlte::page')

@section('title', 'Jamoa')

@section('content_header')
    <h1>Jamoa</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.team.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Qo‘shish</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr><th>Rasm</th><th>Ism familiya</th><th>Mutaxassislik</th><th>Turi</th><th>Til</th><th>Tartib</th><th>Holat</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($members as $m)
                    <tr>
                        <td>
                            @if($m->photo_url)
                            <img src="{{ $m->photo_url }}" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:6px">
                            @else
                            <span style="display:inline-flex;width:44px;height:44px;border-radius:6px;background:#e9eef5;color:#7d8fa6;align-items:center;justify-content:center"><i class="fas fa-user"></i></span>
                            @endif
                        </td>
                        <td><strong>{{ $m->name }}</strong></td>
                        <td>{{ $m->role ?? '—' }}</td>
                        <td>
                            @if($m->type === 'founder')<span class="badge badge-primary">Founder</span>
                            @elseif($m->type === 'emerging')<span class="badge badge-success">Emerging</span>
                            @else<span class="badge badge-info">Advisor</span>@endif
                        </td>
                        <td><span class="badge badge-secondary">{{ strtoupper($m->locale) }}</span></td>
                        <td>{{ $m->sort_order }}</td>
                        <td>
                            @if($m->is_published)<span class="badge badge-success">Nashrda</span>
                            @else<span class="badge badge-secondary">Qoralama</span>@endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.team.edit', $m) }}" class="btn btn-xs btn-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.team.destroy', $m) }}" method="post" class="d-inline" onsubmit="return confirm('O‘chirilsinmi?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center">Hozircha bo‘sh.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

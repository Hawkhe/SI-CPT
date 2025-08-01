@extends('layouts.app')

@section('template_title')
    Usuarios
@endsection

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-sm-12">
            <div class="card shadow-lg border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span id="card_title">{{ __('Usuarios') }}</span>
                    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle me-2"></i>{{ __('Crear nuevo') }}
                    </a>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">
                        <p>{{ $message }}</p>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead">
                            <tr>
                                <th>{{ __('#') }}</th>
                                <th>{{ __('Nombre') }}</th>
                                <th>{{ __('Correo Electrónico') }}</th>
                                <th>{{ __('Rol') }}</th>
                                <th>{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @php
                                            // Obtener el primer rol del usuario
                                            $role = $user->getRoleNames()->first();
                                        @endphp
                                        @if($role)
                                            <span class="badge bg-success text-white">{{ $role }}</span> 
                                        @else
                                            <span class="badge bg-secondary">{{ __('Sin rol') }}</span> 
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a class="btn btn-sm btn-info" href="{{ route('users.show', $user->id) }}">
                                                <i class="fas fa-eye mr-2"></i> {{ __('Ver') }}
                                            </a>
                                            <a class="btn btn-sm btn-warning" href="{{ route('users.edit', $user->id) }}">
                                                <i class="fas fa-edit mr-2"></i> {{ __('Editar') }}
                                            </a>
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('{{ __('¿Seguro que deseas eliminar este usuario?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash mr-2"></i> {{ __('Eliminar') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {!! $users->links() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

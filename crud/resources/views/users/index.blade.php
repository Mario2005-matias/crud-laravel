@extends('master')
@section('titulo', 'Lista de Usuários')
@section('content')
    <ul>
        @foreach ($users as $user)
            <li class="text-red-500">
                {{ $user->firstName }}
                <a href="{{ route('users.edit', ['user' => $user->id]) }}">Editar</a>
                <a href="{{ route('users.destroy', ['user', $user->id]) }}">Deletar</a>
            </li>
        @endforeach
    </ul>
@endsection

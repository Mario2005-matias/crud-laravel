@extends('master')
@section('titulo', 'Lista de Usuários')
@section('content')

    <h1>Lista de usuários</h1>

    <ul>
        @foreach ($users as $user)
            <li class="text-red-500" style="margin: 10px 0">
                <p style="font-weight: 500"> {{ $user->firstName }} {{ $user->lastName }}</p>
                <p> {{ $user->email }} </p>
                <a href="{{ route('users.edit', ['user' => $user->id]) }}">Editar</a>
                <a href="{{ route('users.destroy', ['user', $user->id]) }}">Deletar</a>
            </li>
        @endforeach
    </ul>
@endsection

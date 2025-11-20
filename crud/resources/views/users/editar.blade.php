@extends('master')
@section('titulo', 'Editar Usuário')
@section('content')

    <h2>Editar usuário</h2>

    <form action="{{ route('users.update', ['user', $user->id]) }}" method="POST">
        @csrf
        <input type="hidden" name="_method" value="PUT">
        <div class="div_label">
            <label for="name">Nome</label>
            <input type="text" name="firstName" id="name" value="{{ $user->firstName }}">
        </div>
        <div class="div_label">
            <label for="sobrenome">Sobrenome</label>
            <input type="text" name="firstName" id="sobrenome" value="{{ $user->lastName }}">
        </div>
        <div class="div_label">
            <label for="email">Email</label>
            <input type="text" name="firstName" id="email" value="{{ $user->email }}">
        </div>
        <button type="submit">Actualizar</button>
    </form>

@endsection

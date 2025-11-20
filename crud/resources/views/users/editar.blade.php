@extends('master')
@section('titulo', 'Editar Usuário')
@section('content')

    <h2>Editar usuário</h2>
    <a href="{{ route('users.index') }}">Voltar</a><br>
    @if (session()->has('message'))
        {{ session()->get('message') }}
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        <input type="hidden" name="_method" value="PUT">
        <div class="div_label">
            <label for="firstName">Nome</label>
            <input type="text" name="firstName" id="firstName" value="{{ $user->firstName }}">
        </div>
        <div class="div_label">
            <label for="lastName">Sobrenome</label>
            <input type="text" name="lastName" id="lastName" value="{{ $user->lastName }}">
        </div>
        <div class="div_label">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ $user->email }}">
        </div>
        <button type="submit">Actualizar</button>
    </form>

@endsection

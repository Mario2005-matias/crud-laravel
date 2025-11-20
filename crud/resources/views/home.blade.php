@extends('master')
@section('titulo', 'Home')
@section('content')


    <h1>Home</h1>
    <a href="{{ route('users.index') }}">Ver usuários</a>


@endsection

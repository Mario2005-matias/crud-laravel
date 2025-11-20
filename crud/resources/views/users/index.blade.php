@extends('master')
@section('content')
    <ul>
        @foreach ($users as $user)
            <li> {{ $user->firstName }} </li>
        @endforeach
    </ul>
@endsection


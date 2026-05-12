@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div style="
    min-height: 80vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
">

    <div>

        <h1 class="page-title" style="font-size:42px;">
            Sistem Manajemen Gym 💪
        </h1>

        <p class="page-subtitle" style="
            margin-top:10px;
            max-width:600px;
        ">
            Aplikasi untuk mengelola data member gym dengan mudah,
            cepat, dan modern.
        </p>

        <div style="margin-top:30px;">

            <a href="{{ route('members.index') }}"
               class="btn btn-primary">
               Masuk ke Data Member
            </a>

        </div>

    </div>

</div>

@endsection
@extends('layouts.user')

@section('head')
<link rel="stylesheet" href="{{ asset('css/userpage.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endsection

@section('content')
<div class="main-container">
    {{-- Sidebar --}}
    <div class="sidebar">
        @include('layouts.partials.sidebar')
    </div>

    {{-- Nội dung trang --}}
    <div class="content">
        @yield('user-content')
    </div>
</div>
@endsection

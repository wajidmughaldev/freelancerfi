@extends('layouts.app')

@section('content')
@include('partials.header')

<div class="flex h-screen bg-background-light dark:bg-background-dark text-text-main-light dark:text-text-main-dark">

<x-sidebar :active="$active ?? ''"/>
<main   class="w-full ml-0 md:ml-72 flex-1 px-6 py-8 bg-background-light dark:bg-background-dark">
    @yield('dashboard-content')
</main>
{{-- @include('partials.footer') --}}
</div>
@endsection
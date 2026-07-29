@extends('layouts.default')

@section('titre')Homepage @endsection

@section('header')
<h1>This is the header page</h1> <br>
<a href={{ route('formulaire') }}>Form Test    </a>
<a href={{ route('testpage') }}>Test</a>
@include('partials.sidemenu')

@endsection


@section('maincontent')
<h3>This is the main content of the page it is the home page!</h3>
@role('admin')
    <p>Admin-only content</p>
    <p>DEBUG: {{ auth()->user()?->matricule }} - {{ auth()->user()?->role?->name }}</p>
@endrole
<img src="{{ asset('images/imagery.webp') }}" alt="imagery">
@endsection

@section('footer')
<h4>This is the footer of the page</h4>
@endsection
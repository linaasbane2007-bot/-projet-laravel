@extends('default')
@section('titre','hello')
@section('contenu')
@isset($nom)
    
        <h1>Hello {{ $nom }}</h1>
   
@else
    <h1>HELLO</h1>
@endisset
@endsection
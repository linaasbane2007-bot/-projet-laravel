

@extends('default')
@section('contenu')
   <h1 class="text-info text-center">Listes des utilisateurs</h1>
   <table class="table table-striped">

           <tr>
               <th>id</th>
               <th>Nom</th>
               <th>Email</th>

           </tr>

           @foreach ($users as $user)
           <tr>
               <td>{{$user->id}}</td>
               <td>{{$user->name}}</td>
               <td>{{$user->email}}</td>

           </tr>
           @endforeach

@endsection

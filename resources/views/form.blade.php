@extends('default')

@section('contenu')
    <div class="container mt-4">
        <h1>Ajout produit</h1>
        <form action="/store" method="POST">
            @csrf
           <div class="mb-3">
             <label for="titre" class="form-label">Titre</label>
                <input type="text" name="titre" id="titre" class="form-control">
            </div>
            <div class="mb-3">
                <label for="prix" class="form-label">Prix</label>
                <input type="number" name="prix" id="prix" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </div>
@endsection

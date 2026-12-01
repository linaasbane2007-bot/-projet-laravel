

@extends('default')
@section('title', $product->titre)
@section('contenu')
<nav aria-label="Fil d'Ariane" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">{{ $product->titre }}</li>
    </ol>
</nav>

<article class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <p class="text-uppercase text-secondary small mb-2">Détails du produit</p>
                <h1 class="h2 mb-3">{{ $product->titre }}</h1>
            </div>
            <div class="col-lg-4 text-lg-end">
                <p class="text-secondary mb-1">Prix</p>
                <p class="h3 text-primary mb-4">{{ ($product->prix) }} DH</p>

            </div>
        </div>
    </div>
</article>
@endsection

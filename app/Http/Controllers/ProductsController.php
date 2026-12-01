<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductsController extends Controller
{
    function Prodlistes(){
        $prods =Product::all();
        return View('listes-products',compact('prods'));

    }
  function product($id){
    $product = Product::find($id);
    return view('produit', compact('product'));
}
  function add(){
        return View('form');
    }

    function store(Request $form){
        //dd($form->input('titre'));
        Product::create([
            "titre"=>$form->input('titre'),
             "prix"=>$form->input('prix'),
        ]);
        return redirect(route('products'))->with('success','produit ajouter
         avec success');  ;
    }
       function edit($id){
        $product = Product::findOrFail($id);
        return view('edit', compact('product'));
    }

    function update(Request $r){
        $id=$r->input('id');
        $product = Product::find($id);
        $product->update([
            "titre"=>$r->input('titre'),
            "prix"=>$r->input('prix'),
        ]);
        return redirect(route('products'))->with('success','produit modifier avec success');

    }

    function delite($id){
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect(route('products'))->with('success','produit supprimer avec success');
    }



}



// operation crud
// ssr:serve side  rendering (bien pour seo):google

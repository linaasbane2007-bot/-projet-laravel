<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    function HelloGender($genre,$nom) {
    if($genre=='h'){$nom ='Mr '.$nom;}
    elseif($genre=='f'){$nom ='Miss '.$nom;}
    else{$nom =$nom;}
    return view('hello',compact('genre','nom'));
}
function HelloNom($nom) {
    return view('hello',compact('nom'));
}
 function Hello() {
    return view('hello');
}
function About() {
    return view('about');
}
function Home() {
    return view('home');
}
function listes() {
 $users = User::all();
    return view('listes-users', compact('users') );
}
function listesproducts() {
 $pro = Product::all();
    return view('listes-products', compact('products') );
}

}


@extends('welcome')
@section ('content')
@foreach (($categorie as $cat))
<div>{{ $cat->libelle }}</div>
     @endforeach
     
@endsection



@extends('layouts.app')

@section('title', 'Produk Lokal — Tanoh Nanggroe')

@section('content')
    @include('sections.deals', ['products' => $products, 'search' => $search])
@endsection

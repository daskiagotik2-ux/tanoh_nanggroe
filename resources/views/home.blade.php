@extends('layouts.app')

@section('title', 'Tanoh Nanggroe — Produk Asli UMKM Pidie')

@section('content')
    @include('sections.hero')
    @include('sections.benefits')
    @include('sections.categories')
    @include('sections.deals', ['products' => $products])
    @include('sections.merchants')
    @include('sections.how-it-works')
    @include('sections.cta')
@endsection

@extends('layouts.app')

@section('title', $shop->name . ' — Tanoh Nanggroe')

@section('content')
    @include('sections.deals', [
        'products' => $products,
        'search' => '',
        'sectionEyebrow' => 'Etalase toko',
        'sectionTitle' => $shop->name,
        'sectionDescription' => 'Halaman ini hanya menampilkan produk milik ' . $shop->name . '.',
        'sectionLink' => route('merchants'),
        'sectionLinkText' => 'Lihat toko lain',
    ])
@endsection

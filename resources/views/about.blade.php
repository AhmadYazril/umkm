@extends('layouts.app')

@section('title', ($brand['name'] ?? 'Nucomu Cafe') . ' (Nucomu) — Coffee & Dessert Tulungagung | Cerita Kami')
@section('meta_description', ($brand['name'] ?? 'Nucomu Cafe') . ' — ' . ($brand['cafe_story_headline'] ?? 'Berawal dari Rasa, Kembali karena Rindu.') . ' ' . ($brand['cafe_story_p1'] ?? ''))
@section('hide_footer', '1')

@push('seo_schema')
    @include('home.partials.seo-schema')
@endpush

@section('content')
    @include('home.sections.about')
@endsection

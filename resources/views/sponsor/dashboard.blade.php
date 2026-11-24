@extends('layouts.app')
@section('title', 'Ringkasan Sponsor')
@section('content')
    @include('dashboards.content', [
        'heading' => 'Ringkasan kemitraan',
        'description' => 'Temukan ruang untuk mendukung ide dan kegiatan mahasiswa.',
    ])
@endsection

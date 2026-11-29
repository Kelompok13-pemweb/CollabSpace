@extends('layouts.app')
@section('title', 'Ringkasan Ormawa')
@section('content')
    @include('dashboards.content', [
        'heading' => 'Ruang kolaborasi Anda',
        'description' => 'Kelola perjalanan organisasi menuju kemitraan yang berdampak.',
        'headingKey' => 'ormawa_dashboard_heading',
        'descriptionKey' => 'ormawa_dashboard_description',
    ])
@endsection

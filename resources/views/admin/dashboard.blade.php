@extends('layouts.app')
@section('title', 'Ringkasan Admin')
@section('content')
    @include('dashboards.content', [
        'heading' => 'Ringkasan platform',
        'description' => 'Pantau kesehatan workspace, akses pengguna, dan aktivitas kolaborasi dari satu tempat.',
        'headingKey' => 'admin_dashboard_heading',
        'descriptionKey' => 'admin_dashboard_description',
    ])
@endsection

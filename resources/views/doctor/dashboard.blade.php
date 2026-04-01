{{-- resources/views/dashboard.blade.php --}}

@extends('layouts.doctor')

@section('title', 'Dashboard — MyApp')
@section('page-title', 'Dashboard')
@section('breadcrumb') 'Welcome back, Dr. {{ Auth::user()->name }} 👋' 
@endsection

@section('content')

    {{-- Alert Example --}}
   

    {{-- Two Column Layout --}}

     



  

        {{-- Quick Actions Panel --}}
        

@endsection

@push('scripts')
    <script>
        // Your page-specific JS here
        console.log('Dashboard loaded');
    </script>
@endpush
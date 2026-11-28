@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
    <div class="container text-center">
        <h1>Page not found</h1>

        <p>The shoe page you are looking for does not exist.</p>

        <a href="{{ route('shoe.index') }}" class="btn btn-primary">
            Back to Shoe List
        </a>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
    <div class="container text-center">
        <h1>Something went wrong</h1>

        <p>We could not load the shoe collection right now. Please try again later.</p>

        <a href="{{ route('shoe.index') }}" class="btn btn-primary">
            Back to Shoe List
        </a>
    </div>
@endsection
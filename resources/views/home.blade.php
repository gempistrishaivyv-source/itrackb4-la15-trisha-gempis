@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="text-center py-5">
        <h2>Find and Explore Shoe Collections</h2>

        <p>
            Browse the available shoes, view their details,
            and explore different shoe categories in one place.
        </p>

        <div class="my-4">
            <h4>Total Shoes: {{ $shoeCount }}</h4>

            <h4>Total Categories: {{ $categoryCount }}</h4>
        </div>

        <div class="row justify-content-center align-items-center mt-5">
            <div class="col-md-3">
                <img
                    src="{{ asset('images/trisha.png') }}"
                    alt="Trisha Ivy Gempis"
                    class="img-fluid rounded"
                    style="max-width: 200px;">
            </div>

            <div class="col-md-5 text-md-start mt-3 mt-md-0">
                <h4>Student Information</h4>

                <p><strong>Name:</strong> Trisha Ivy Gempis</p>
                <p><strong>Course:</strong> BS Information Technology</p>
                <p><strong>Year:</strong> 4th Year</p>
                <p><strong>Block:</strong> C</p>
            </div>
        </div>

        <a href="{{ route('shoe.index') }}" class="btn btn-primary mt-4">
            View Shoe Collection
        </a>
    </div>
@endsection

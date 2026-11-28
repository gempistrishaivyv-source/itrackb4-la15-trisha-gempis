@extends('layouts.app')

@section('title', 'Shoe Collection')

@section('content')
<h2>Shoe List</h2>

@can('create', App\Models\Shoe::class)
    <p>
        <a href="{{ route('shoe.create') }}" class="btn btn-primary">+ Add Shoe</a>
    </p>
@endcan

@cannot('create', App\Models\Shoe::class)
    <p class="text-muted small">You are viewing this list in read-only mode.</p>
@endcannot

<p>
    <strong>Number of Queries: {{ $queryCount }}</strong>
</p>

<form method="GET" action="{{ route('shoe.index') }}" class="mb-4">

    <div class="mb-3">
        <label for="search" class="form-label">Search Shoe</label>
        <input
            type="text"
            name="search"
            id="search"
            class="form-control"
            placeholder="Enter shoe name"
            value="{{ request('search') }}">
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">Category</label>
        <select name="category" id="category" class="form-select">
            <option value="all">All Categories</option>

            @foreach ($categories as $item)
                <option value="{{ $item->id }}"
                    @selected(request('category', 'all') == $item->id)>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="brand" class="form-label">Brand</label>
        <select name="brand" id="brand" class="form-select">
            <option value="all">All Brands</option>
            <option value="Nike" @selected(request('brand') === 'Nike')>Nike</option>
            <option value="Converse" @selected(request('brand') === 'Converse')>Converse</option>
            <option value="Puma" @selected(request('brand') === 'Puma')>Puma</option>
            <option value="Vans" @selected(request('brand') === 'Vans')>Vans</option>
            <option value="ASICS" @selected(request('brand') === 'ASICS')>ASICS</option>
            <option value="New Balance" @selected(request('brand') === 'New Balance')>New Balance</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="is_featured" class="form-label">Featured Shoe</label>
        <select name="is_featured" id="is_featured" class="form-select">
            <option value="">Any</option>
            <option value="1" @selected(request('is_featured') === '1')>Yes</option>
            <option value="0" @selected(request('is_featured') === '0')>No</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="sort" class="form-label">Sort By</label>
        <select name="sort" id="sort" class="form-select">
            <option value="name" @selected(request('sort', 'name') === 'name')>
                Shoe Name
            </option>
            <option value="price" @selected(request('sort') === 'price')>
                Price
            </option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Apply Filters</button>

    <a href="{{ route('shoe.index') }}" class="btn btn-secondary">
        Clear
    </a>

</form>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No.</th>
            <th>ID</th>
            <th>Shoe</th>
            <th>Brand</th>
            <th>Category</th>
            <th>Price</th>
            @can('create', App\Models\Shoe::class)
                <th>Action</th>
            @endcan
        </tr>
    </thead>

    <tbody>
        @forelse ($shoes as $item)
            <tr>
                <td>{{ $shoes->firstItem() + $loop->index }}</td>
                <td>{{ $item->id }}</td>
                <td>
                    <a href="{{ route('shoe.show', $item->id) }}">
                        {{ $item->name }}
                    </a>
                </td>
                <td>{{ $item->brand }}</td>
                <td>{{ $item->category->name }}</td>
                <td>
                    ₱{{ $item->price }}

                    @if ($item->price >= 8000)
                        <span class="badge bg-primary">Premium</span>
                    @endif
                </td>
                @canany(['update', 'delete'], $item)
                <td>
                @can('update', $item)
                    <a href="{{ route('shoe.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                @endcan

                @can('delete', $item)
                    <form action="{{ route('shoe.destroy', $item) }}" method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Delete this record?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                @endcan
    </td>
@endcanany
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()?->can('create', App\Models\Shoe::class) ? 7 : 6 }}"></td>
                    No shoes are available in the collection.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $shoes->links() }}

@endsection

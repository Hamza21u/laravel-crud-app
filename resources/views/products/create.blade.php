@extends('layout')

@section('content')

<h2>Add New Product</h2>


<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control">
         @error('name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
         @error('description')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control">
         @error('price')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
    </div>

    <button type="submit" class="btn btn-success">
        Save Product
    </button>
</form>

@endsection
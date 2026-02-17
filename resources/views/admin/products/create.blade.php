@extends('admin.layouts.app')
@section('title', 'Products')
@section('content')
    <div class="wrapper">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h3 mb-0 text-gray-800">Add Product</h3>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
        </div>
        
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="pname" class="form-label">Product Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="pname" name="name" value="{{ old('name') }}" data-action="create">
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="sku" class="form-label">SKU</label>
                <input type="text" class="form-control sku-input @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku') }}" readonly>
                @error('sku') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}">
                @error('price') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Quantity Status</label>
                <select class="form-select @error('quantity_status') is-invalid @enderror" id="quantity_status" name="quantity_status">
                    <option value="no" {{ old('quantity_status') == 'no' ? 'selected' : '' }}>No</option>
                    <option value="yes" {{ old('quantity_status') == 'yes' ? 'selected' : '' }}>Yes</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="stock_quantity" class="form-label">Stock Quantity</label>
                <input type="text" class="form-control @error('stock_quantity') is-invalid @enderror" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity') }}">
                @error('stock_quantity') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="is_active" class="form-label">Is Active</label>
                <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="discount_status" class="form-label">Discount Status</label>
                <select class="form-select @error('discount_status') is-invalid @enderror" id="discount_status" name="discount_status">
                    <option value="no" {{ old('discount_status') == 'no' ? 'selected' : '' }}>No</option>
                    <option value="yes" {{ old('discount_status') == 'yes' ? 'selected' : '' }}>Yes</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="discount_type" class="form-label">Discount Type</label>
                <select class="form-select @error('discount_type') is-invalid @enderror" id="discount_type" name="discount_type">
                    <option value="" selected>Select Type</option>
                    <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>Fixed</option>
                    <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="discount_value" class="form-label">Discount Value</label>
                <input type="text" class="form-control @error('discount_value') is-invalid @enderror" id="discount_value" name="discount_value" value="{{ old('discount_value') }}">
                @error('discount_value') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="file" class="form-label">Product Image</label>
                <input class="form-control @error('file') is-invalid @enderror" id="file" type="file" name="file">
                @error('file') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Create</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection
@extends('admin.layouts.app')
@section('title', 'Products')
@section('content')

    <div class="wrapper">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h3 mb-0 text-gray-800">Edit Product</h3>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
        </div>
        
        <form method="POST" action="{{ route('admin.products.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="pname" class="form-label">Product Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="pname" name="name" value="{{ $product->name ? $product->name : old('name') }}" data-action="edit">
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="sku" class="form-label">SKU</label>
                <input type="text" class="form-control sku-input @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ $product->sku ? $product->sku : old('sku') }}" readonly>
                @error('sku') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ $product->description ? $product->description : old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ $product->price ? $product->price : old('price') }}">
                @error('price') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Quantity Status</label>
                <select class="form-select @error('quantity_status') is-invalid @enderror" id="quantity_status" name="quantity_status">
                    <option value="no" {{ old('quantity_status', $product->quantity_status) == 'no' ? 'selected' : '' }}>No</option>
                    <option value="yes" {{ old('quantity_status', $product->quantity_status) == 'yes' ? 'selected' : '' }}>Yes</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="stock_quantity" class="form-label">Stock Quantity</label>
                <input type="text" class="form-control @error('stock_quantity') is-invalid @enderror" id="stock_quantity" name="stock_quantity" value="{{ $product->stock_quantity ? $product->stock_quantity : old('stock_quantity') }}">
                @error('stock_quantity') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="is_active" class="form-label">Is Active</label>
                <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                    <option value="yes" {{ old('is_active', $product->is_active) == 'yes' ? 'selected' : '' }}>Yes</option>
                    <option value="no" {{ old('is_active', $product->is_active) == 'no' ? 'selected' : '' }}>No</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="discount_status" class="form-label">Discount Status</label>
                <select class="form-select @error('discount_status') is-invalid @enderror" id="discount_status" name="discount_status">
                    <option value="no" {{ old('discount_status', $product->discount_status) == 'no' ? 'selected' : '' }}>No</option>
                    <option value="yes" {{ old('discount_status', $product->discount_status) == 'yes' ? 'selected' : '' }}>Yes</option>
                </select>
            </div>
            @php
                $discountStatus = '';
                if(old('discount_status')){
                    $discountStatus = old('discount_status');
                }
                else{
                    $discountStatus = $product->discount_status;
                }
            @endphp
            <div id="discount-wrap" class="{{ $discountStatus == 'no' ? 'd-none' : '' }}">
                <div class="mb-3">
                    <label for="discount_type" class="form-label">Discount Type</label>
                    <select class="form-select @error('discount_type') is-invalid @enderror" id="discount_type" name="discount_type">
                        <option value="">Select Type</option>
                        <option value="fixed" {{ old('discount_type', $product->discount_type) == 'fixed' ? 'selected' : '' }}>Fixed</option>
                        <option value="percentage" {{ old('discount_type', $product->discount_type) == 'percentage' ? 'selected' : '' }}>Percentage</option>
                    </select>
                    @error('discount_type') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="discount_value" class="form-label">Discount Value</label>
                    <input type="text" class="form-control @error('discount_value') is-invalid @enderror" id="discount_value" name="discount_value" value="{{ $product->discount_value ? $product->discount_value : old('discount_value') }}">
                    @error('discount_value') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-3">
                @if($product->image)
                    <div class="pb-2">
                        <div id="old-image" class="pb-2">
                            <img src="{{ asset('storage/image_uploads/'. $product->image) }}" alt="Product Image" width="150" />
                        </div>
                        <div>
                            <button type="button" class="btn btn-danger btn-sm" id="removeImg">Remove</button>
                            <button type="button" class="btn btn-success btn-sm" id="undoImg" disabled>Undo</button>
                        </div>
                    </div>
                @endif
                <label for="file" class="form-label">@if($product->image) Update Image @else Image @endif</label>
                <input class="form-control @error('file') is-invalid @enderror" type="file" id="file" name="file">
                @error('file') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <input type="hidden" name="product_id" value="{{encrypt_data($product->id)}}">
            <input type="hidden" name="remove_image" value="false">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>

@endsection
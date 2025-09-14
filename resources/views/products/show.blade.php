@extends('layouts.app')

@section('title', 'Show Product')
@section('content')
  <h1 class="mb-0">Detail Product</h1>
  <hr />
  <div class="row">
  <div class="col mb-3">
              <label class="form-lable">Title</label>
              <input type="text" name="title" class="form-control" placeholder="Title" value="{{$product->title}}" readonly>
          </div>

          <div class="col mb-3">
            <label class="form-lable">Price</label>
            <input type="text" name="price" class="form-control" placeholder="Price" value="{{$product->price}}" readonly>
        </div>

  <div class="col mb-3">
              <label class="form-lable">product_code</label>
              <input type="text" name="product_code" class="form-control" placeholder="product Code" value="{{$product->product_code}}" readonly>
          </div>

          <div class="col mb-3">
            <label class="form-lable">Description</label>
            <textarea type="text" name="description" class="form-control" placeholder="description" value="{{$product->description}}" readonly></textarea>
        </div>
  </div>
<div class="row">
    <div class="col mb-3">
        <label class="form-lable">Crated At</label>
        <input type="text" name="created_at" class="form-control" placeholder="Crated At" value="{{$product->created_at}}" readonly>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-lable">Updated At</label>
            <input type="text" name="updated_at" class="form-control" placeholder="Updated At" value="{{$product->updated_at}}" readonly>
        </div>
    </div>
@endsection
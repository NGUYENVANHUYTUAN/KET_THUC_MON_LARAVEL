@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Product <small>Edit</small></h1>
            </div>
            <div class="col-lg-7" style="padding-bottom:120px">
                @if(count($errors) > 0)
                    <div class="alert alert-danger">@foreach($errors->all() as $err) {{$err}}<br> @endforeach</div>
                @endif
                <form action="{{ route('admin.product.edit', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Name</label> <input class="form-control" name="name" value="{{$product->name}}" required/>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="id_type">
                            @foreach($types as $t) <option value="{{$t->id}}" {{ $product->id_type==$t->id ? 'selected' : '' }}>{{$t->name}}</option> @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Description</label> <textarea class="form-control" rows="3" name="description">{{$product->description}}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Price</label> <input class="form-control" name="unit_price" value="{{$product->unit_price}}" required/>
                    </div>
                    <div class="form-group">
                        <label>Promotion Price</label> <input class="form-control" name="promotion_price" value="{{$product->promotion_price}}" />
                    </div>
                    <div class="form-group">
                        <label>Image</label> <input type="file" name="image" class="form-control">
                        @if($product->image) <img src="/source/image/product/{{$product->image}}" width="100px"> @endif
                    </div>
                     <div class="form-group">
                        <label>Unit</label> <input class="form-control" name="unit" value="{{$product->unit}}" />
                    </div>
                    <div class="form-group">
                        <label>New</label> <select name="new" class="form-control"><option value="1" {{$product->new==1?'selected':''}}>New</option><option value="0" {{$product->new==0?'selected':''}}>Old</option></select>
                    </div>
                    <button type="submit" class="btn btn-default">Product Edit</button>
                    <button type="reset" class="btn btn-default">Reset</button>
                <form>
            </div>
        </div>
    </div>
</div>
@endsection

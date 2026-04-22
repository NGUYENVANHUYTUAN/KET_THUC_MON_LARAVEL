@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Bill <small>Detail (ID: {{$bill->id}})</small></h1>
            </div>
            <div class="col-lg-12">
                <h3>Customer Information</h3>
                <p><strong>Name:</strong> {{$bill->full_name}}</p>
                <p><strong>Email:</strong> {{$bill->email}}</p>
                <p><strong>Phone:</strong> {{$bill->phone}}</p>
                <p><strong>Address:</strong> {{$bill->address}}</p>
                <p><strong>Date Order:</strong> {{$bill->date_order}}</p>
                <p><strong>Note:</strong> {{$bill->note}}</p>
                <p><strong>Total:</strong> {{number_format($bill->total)}}</p>
                
                <h3>Products</h3>
                <table class="table table-striped table-bordered table-hover">
                    <thead><tr align="center"><th>Product ID</th><th>Name</th><th>Image</th><th>Quantity</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($details as $d)
                        <tr class="odd gradeX" align="center">
                            <td>{{ $d->id_product }}</td><td>{{ $d->product_name }}</td>
                            <td><img src="/source/image/product/{{$d->image}}" width="50px"></td>
                            <td>{{ $d->quantity }}</td><td>{{ number_format($d->unit_price) }}</td><td>{{ number_format($d->unit_price * $d->quantity) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

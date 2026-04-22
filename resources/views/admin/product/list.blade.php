@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Product <small>List</small></h1>
            </div>
            @if(Session::has('thongbao'))
                <div class="alert alert-success">{{ Session::get('thongbao') }}</div>
            @endif
            <table class="table table-striped table-bordered table-hover">
                <thead><tr align="center"><th>ID</th><th>Name</th><th>Type</th><th>Price</th><th>Promo Price</th><th>Delete</th><th>Edit</th></tr></thead>
                <tbody>
                    @foreach($products as $p)
                    <tr class="odd gradeX" align="center">
                        <td>{{ $p->id }}</td><td>{{ $p->name }}</td><td>{{ $p->type_name }}</td><td>{{ $p->unit_price }}</td><td>{{ $p->promotion_price }}</td>
                        <td class="center"><i class="fa fa-trash-o fa-fw"></i><a href="{{ route('admin.product.delete', $p->id) }}"> Delete</a></td>
                        <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{{ route('admin.product.edit', $p->id) }}">Edit</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

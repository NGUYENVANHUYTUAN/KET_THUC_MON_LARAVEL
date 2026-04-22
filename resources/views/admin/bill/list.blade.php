@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Bill <small>List</small></h1>
            </div>
            @if(Session::has('thongbao'))
                <div class="alert alert-success">{{ Session::get('thongbao') }}</div>
            @endif
            <table class="table table-striped table-bordered table-hover">
                <thead><tr align="center"><th>ID</th><th>Customer</th><th>Phone</th><th>Date</th><th>Total</th><th>Payment</th><th>Delete</th><th>Detail</th></tr></thead>
                <tbody>
                    @foreach($bills as $b)
                    <tr class="odd gradeX" align="center">
                        <td>{{ $b->id }}</td><td>{{ $b->full_name }}</td><td>{{ $b->phone }}</td><td>{{ $b->date_order }}</td><td>{{ number_format($b->total) }}</td><td>{{ $b->payment }}</td>
                        <td class="center"><i class="fa fa-trash-o fa-fw"></i><a href="{{ route('admin.bill.delete', $b->id) }}"> Delete</a></td>
                        <td class="center"><i class="fa fa-info fa-fw"></i> <a href="{{ route('admin.bill.detail', $b->id) }}">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

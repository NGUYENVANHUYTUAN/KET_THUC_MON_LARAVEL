@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">User <small>List</small></h1>
            </div>
            @if(Session::has('thongbao'))
                <div class="alert alert-success">{{ Session::get('thongbao') }}</div>
            @endif
            <table class="table table-striped table-bordered table-hover">
                <thead><tr align="center"><th>ID</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Level</th><th>Delete</th><th>Edit</th></tr></thead>
                <tbody>
                    @foreach($users as $u)
                    <tr class="odd gradeX" align="center">
                        <td>{{ $u->id }}</td><td>{{ $u->full_name }}</td><td>{{ $u->email }}</td><td>{{ $u->phone }}</td>
                        <td>{{ $u->level == 1 ? 'Admin' : ($u->level == 2 ? 'Kỹ Thuật' : 'Khách Hàng') }}</td>
                        <td class="center"><i class="fa fa-trash-o fa-fw"></i><a href="{{ route('admin.user.delete', $u->id) }}"> Delete</a></td>
                        <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{{ route('admin.user.edit', $u->id) }}">Edit</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

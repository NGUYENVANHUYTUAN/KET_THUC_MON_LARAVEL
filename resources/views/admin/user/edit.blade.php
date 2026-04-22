@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">User <small>Edit</small></h1>
            </div>
            <div class="col-lg-7" style="padding-bottom:120px">
                @if(count($errors) > 0)
                    <div class="alert alert-danger">@foreach($errors->all() as $err) {{$err}}<br> @endforeach</div>
                @endif
                <form action="{{ route('admin.user.edit', $user->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Full Name</label> <input class="form-control" name="full_name" value="{{$user->full_name}}" required/>
                    </div>
                    <div class="form-group">
                        <label>Email (Cannot change)</label> <input type="email" class="form-control" value="{{$user->email}}" readonly/>
                    </div>
                    <div class="form-group">
                        <label>Password (Leave blank to keep current)</label> <input type="password" class="form-control" name="password"/>
                    </div>
                    <div class="form-group">
                        <label>Phone</label> <input class="form-control" name="phone" value="{{$user->phone}}"/>
                    </div>
                    <div class="form-group">
                        <label>Address</label> <input class="form-control" name="address" value="{{$user->address}}"/>
                    </div>
                    <div class="form-group">
                        <label>Level</label> 
                        <select name="level" class="form-control">
                            <option value="3" {{$user->level==3?'selected':''}}>Khách Hàng</option>
                            <option value="2" {{$user->level==2?'selected':''}}>Kỹ Thuật</option>
                            <option value="1" {{$user->level==1?'selected':''}}>Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-default">User Edit</button>
                    <button type="reset" class="btn btn-default">Reset</button>
                <form>
            </div>
        </div>
    </div>
</div>
@endsection

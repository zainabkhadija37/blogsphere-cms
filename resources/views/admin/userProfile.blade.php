@extends('admin.layout.master')
@section('content')
<main class="app-content">
  <div class="row">
    <div class="col-md-8">
      <div class="tile">
        <div class="row">
          <div class="col-lg-6">
            <h1><i class="fa fa-edit"></i>Update Record</h1>
            <p>Admin can update record here!</p>
            <br>
            <form action="{{ route('admin.update.registration', ['userId' => $admin->id]) }}" method="post" enctype="multipart/form-data">
              @csrf
              @method('POST')
              <div class="form-group">
                <label for="exampleInputEmail1">Name</label>
                <input class="form-control" id="name" type="text" name="name" value="{{ old('name', $admin->name) }}" aria-describedby="emailHelp" placeholder="Enter Category Name">
                @if ($errors->has('name'))
                <span class="text-danger">{{ $errors->first('name') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label>Email</label>
                <input class="form-control" type="text" id="email" value="{{ old('email', $admin->email) }}" name="email" required>
                @if ($errors->has('email'))
                <span class="text-danger">{{ $errors->first('email') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label>Password</label>
                <input class="form-control" type="text" id="password" value="{{ old('password') }}" name="password" required>
                @if ($errors->has('password'))
                <span class="text-danger">{{ $errors->first('password') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="exampleInputFile">Select Image:</label>
                <input class="form-control-file" id="image" name="image" type="file" aria-describedby="fileHelp"><br>
                @if($admin)
                <img class="user-img" src="{{ asset('website/') }}/{{$admin->image ?? 'no_avatar.jpg'}}" style="max-width: 100px;">
                @endif
                @if ($errors->has('image'))
                <span class="text-danger">{{ $errors->first('image') }}</span>
                @endif
              </div>
              <div class="tile-footer">
                <button class="btn btn-primary" type="submit">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-1"></div>
    <div class="row user">
      <div class="col-md-2">
        <div class="profile">
          <div class="info">
            @if($admin)
            <img class="user-img" src="{{ asset('website/') }}/{{$admin->image ?? 'no_avatar.jpg'}}">
            <h4>@if(auth()->user()->roles == 'admin')
              <p class="lead">{{ $admin->name }}</p>
              @else
              <p class="lead">Welcome, Guest!</p>
              @endif
            </h4>
            <h4>@if(auth()->user()->roles == 'admin')
              <p class="lead">{{ $admin->email }}</p>
              @else
              <p class="lead">Welcome, Guest!</p>
              @endif
            </h4>
            <p>ADMIN</p>
            @endif
          </div>
          <div class="cover-image"></div>
        </div>
      </div>
    </div>
</main>
@endsection
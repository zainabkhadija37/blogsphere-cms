@extends('admin.layout.master')
@section('content')
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-edit"></i>Add Categories</h1>
      <p>You may add more categories here!</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item">Categories</li>
      <li class="breadcrumb-item"><a href="{{route('categories.index')}}">View Categories</a></li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <div class="row">
          <div class="col-lg-6">
            <form action="{{route('seo.update',$seo->id)}}" method="post" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="form-group">
                <label for="exampleInputEmail1">Title</label>
                <input class="form-control" id="meta_title" type="text" name="meta_title" value="{{$seo->meta_title}}" aria-describedby="emailHelp" placeholder="Enter Category Name">
                @if ($errors->has('meta_title'))
                <span class="text-danger">{{ $errors->first('meta_title') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Keyword</label>
                <input class="form-control" id="meta_keyword" type="text" name="meta_keyword" value="{{$seo->meta_keyword}}" aria-describedby="emailHelp" placeholder="Enter Category Name">
                @if ($errors->has('meta_keyword'))
                <span class="text-danger">{{ $errors->first('meta_keyword') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="Description">Description</label>
                <textarea class="form-control" id="meta_description" name="meta_description" rows="3">{{$seo->meta_description}}</textarea>
                @if ($errors->has('meta_description'))
                <span class="text-danger">{{ $errors->first('meta_description') }}</span>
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
  </div>
</main>
@endsection
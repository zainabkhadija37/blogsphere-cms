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
            <form action="{{route('categories.update',$category->id)}}" method="post" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="form-group">
                <label for="exampleInputEmail1">Category Name</label>
                <input class="form-control" id="name" type="text" name="name" value="{{$category->name}}" aria-describedby="emailHelp" placeholder="Enter Category Name">
                @if ($errors->has('name'))
                <span class="text-danger">{{ $errors->first('name') }}</span>
                @endif
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-check">
                    <br><br>
                    <input class="form-check-input" type="checkbox" id="popular" name="popular" value="1" {{ old('popular', $category->popular) ? 'checked' : '' }}>
                    <label class="form-check-label" for="popular">Popular Category</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="status">Status:</label>
                    <select class="form-control" id="status" name="status">
                      <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>
                        Published</option>
                      <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>
                        Unpublished</option>
                    </select>
                  </div>
                </div>
              </div>
              <br>
              <div class="form-group">
                <label for="Description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{$category->description}}</textarea>
                @if ($errors->has('description'))
                <span class="text-danger">{{ $errors->first('description') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="exampleInputFile">File input</label>
                <input class="form-control-file" id="image" name="image" type="file" aria-describedby="fileHelp">
                <img src="{{ asset('website/' . $category->image) }}" alt="Category Image" style="max-width: 100px;">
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
  </div>
</main>
@endsection
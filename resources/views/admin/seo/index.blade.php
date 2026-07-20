@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-edit"></i>SEO Content</h1>
      <p>You may handle seo content here!</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item">SEO Content</li>
      <li class="breadcrumb-item"><a href="{{route('seo.index')}}">View SEO</a></li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <div class="row">
          <div class="col-lg-6">
            <form action="{{ route('seo.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label for="exampleInputEmail1">Meta-Title:</label>
                <input class="form-control" id="meta_title" type="text" name="meta_title" aria-describedby="emailHelp" placeholder="Enter Title">
                @if ($errors->has('meta_title'))
                <span class="text-danger">{{ $errors->first('meta_title') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Meta-Keyword:</label>
                <input class="form-control" id="meta_keyword" type="text" name="meta_keyword" aria-describedby="emailHelp" placeholder="Enter Keyword">
                @if ($errors->has('meta_keyword'))
                <span class="text-danger">{{ $errors->first('meta_keyword') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Meta-Description:</label>
                <input class="form-control" id="meta_description" type="text" name="meta_description" aria-describedby="emailHelp" placeholder="Enter Description">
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
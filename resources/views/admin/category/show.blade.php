@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="col-md-6">
    <div class="tile">
      <h3 class="tile-title" style="text-align:center;">Category</h3>
      @if ($category)
      <div class="fs-15 bold tile-body">
        <div class="row">
          <div class="col-md-3" style="font-weight: bold;">Name :</div>
          <div class="col-md-9"><span class="right text-uppercase">{{ $category->name }}</span></div>
        </div>
        <div class="row">
          <div class="col-md-3" style="font-weight: bold;">Description :</div>
          <div class="col-md-9 col-sm-12" style="word-wrap: break-word;"><span class="right">{!!$category->description!!}</span></div>
        </div>
        <div class="row">
          <div class="col-md-3" style="font-weight: bold;">Image :</div>
          <div class="col-md-9"><span class="right">@if ($category->image )
              <img src="{{ asset('website/' . $category->image) }}" alt="Category Image" style="width: 100px; height: 80px;">
              @else
              No image
              @endif</span></div>
        </div>
      </div>
      <div class="tile-footer"><a class="btn btn-primary" href="{{ route('categories.index') }}">Back</a></div>
      @else
      <p>Category not found</p>
      @endif
    </div>
  </div>
</main>
@endsection
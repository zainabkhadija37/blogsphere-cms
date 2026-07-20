@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="col-md-6">
    <div class="tile">
      <h3 class="tile-title" style="text-align:center;">SEO Content</h3>
      @if ($seo)
      <div class="fs-15 bold tile-body">
        <div class="row">
          <div class="col-md-3" style="font-weight: bold;">Title :</div>
          <div class="col-md-9"><span class="right text-uppercase">{{ $seo->meta_title }}</span></div>
        </div>
        <div class="row">
          <div class="col-md-3" style="font-weight: bold;">Keyword :</div>
          <div class="col-md-9 col-sm-12" style="word-wrap: break-word;"><span class="right">{!!$seo->meta_keyword!!}</span></div>
        </div>
        <div class="row">
          <div class="col-md-3" style="font-weight: bold;">Description :</div>
          <div class="col-md-9 col-sm-12" style="word-wrap: break-word;"><span class="right">{!!$seo->meta_description!!}</span></div>
        </div>
      </div>
      <div class="tile-footer"><a class="btn btn-primary" href="{{ route('seo.index') }}">Back</a></div>
      @else
      <p>SEO not found</p>
      @endif
    </div>
  </div>
</main>
@endsection
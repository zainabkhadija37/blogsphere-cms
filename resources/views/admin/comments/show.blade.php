@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="col-md-12">
    <div class="tile">
      <h3 class="tile-title" style="text-align:center;">Comment Details</h3>
      @if ($comment)
      <div class="fs-15 bold tile-body">
        <div class="row">
          <div class="col-md-3" style="font-weight: bold;">User :</div>
          <div class="col-md-9 col-sm-12"><span class="right ">{{ $comment->users->name }}</span></div>
        </div>
        <div class="row">
          <div class="col-md-3" style="font-weight: bold;">Blog Title :</div>
          <div class="col-md-9 col-sm-12"><span class="right">{{ optional($comment->blog)->title }}</span></div>
        </div>
        <div class="row mt-4">
        <div class="col-md-12">
        <h4>Comments</h4>
        <div class="card mb-3">
                <div class="card-body">
          </h5>{{ $comment->users->name }} :</h5>
          <p class="card-text">{!! $comment->comments !!}</p>
        </div>
        </div>
        </div>
        </div>
        <div class="row mt-4">
          <div class="col-md-12">
            <h4>Replies</h4>
            @forelse ($comment->replies as $reply)
              <div class="card mb-3">
                <div class="card-body">
                </h5>{{ $reply->users->name }} replied:</h5>
                  <p class="card-text">{{ $reply->reply }}</p>
                </div>
              </div>
            @empty
              <p>No replies yet.</p>
            @endforelse
          </div>
        </div>

      </div>
      <div class="d-flex justify-content-center tile-footer"><a class="btn btn-primary mx-auto" href="{{ route('comments.index') }}">Back</a></div>
      @else
      <p>Comment not found</p>
      @endif
    </div>
  </div>
</main>
@endsection

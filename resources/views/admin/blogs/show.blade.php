@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="col-md-12">
    <div class="tile">
      <h3 class="tile-title" style="text-align:center;">Blog Details</h3>
      <div class="container-fluid">
        <!-- .row -->
        <div class="row">
          <div class="col-sm-12">
            <div class="white-box">
              @if ($blog)
              <div class="clearfix"></div>
              <div class="table-responsive">
                <table class="table table">
                  <tbody>
                    <tr>
                      <th> Title : </th>
                      <td>{{ $blog->title }}</td>
                    </tr>
                    <tr>
                      <th> Category : </th>
                      <td> {{ optional($blog->category)->name }}</td>
                    </tr>
                    <tr>
                      <th> Meta Title : </th>
                      <td>{!! $blog->meta_title !!}</td>
                    </tr>
                    <tr>
                      <th> Meta Keyword : </th>
                      <td> {!! $blog->meta_keyword !!}</td>
                    </tr>
                    <tr>
                      <th> Meta Description : </th>
                      <td> {!! $blog->meta_description !!}</td>
                    </tr>
                    <tr>
                      <th> Media Type : </th>
                      <td style="text-transform: capitalize;">{{ $blog->media_type}}</td>
                    </tr>
                    <tr>
                      <th>Media : </th>
                      <td>
                        <div id="medialider" class="carousel slide" data-ride="carousel">
                          <div class="carousel-inner">
                            @foreach ($blog->media as $key => $media)
                            @if ($media->media_type == 'video')
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                              <video controls style="width: 300px; height: 200px;">
                                <source src="{{ asset('website/' . $media->media) }}" type="video/mp4">
                                Your browser does not support the video tag.
                              </video>
                            </div>
                            @elseif($media->media_type == 'image')
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                              <img src="{{ asset('website/' . $media->media) }}" alt="Blog Media" style="width: 200px; height: 100px;">
                            </div>
                            @else
                            <iframe width="200" height="100" src="https://www.youtube.com/embed/{{$media->media}}?si={{$media->media}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; 
                            gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            @endif
                            @endforeach
                          </div>
                          <a class="carousel-control-prev" href="#medialider" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                          </a>
                          <a class="carousel-control-next" href="#medialider" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                          </a>
                        </div>
                      </td>
                    <tr>
                      @if($blog_details->likes->count() > 0)
                      <th>Likes :</th>
                      <td>
                        <div class="row">
                          @foreach($blog_details->likes as $index => $like)
                          <div class="col-md-2">
                            {{ $like->user->name }}
                          </div>
                          <div class="col-md-2">
                            <span style="color: red;">&#10084;</span>
                            <!-- <a href="javascript:void(0);" class="delete-like" data-like-id="{{ $like->id }}" onclick="deleteLike({{ $like->id }})">
                              <i class="fas fa-trash-alt"></i>
                            </a> -->
                            <a href="{{url('/admin/delete-like/'.$like->id)}}">
                              <i class="fas fa-trash-alt"></i>
                            </a>
                          </div>
                          <br>
                          @if(($index + 1) % 3 == 0)
                        </div>
                        <div class="row">
                          @endif
                          @endforeach
                        </div>
                      </td>
                      @endif
                    </tr>
                    <tr>
                      <th>Likes Count :</th>
                      @if($blog_details->likes->count() > 0)
                      <td>{{ $blog_details->likes_count ?? 0 }}</td>
                      @endif
                    </tr>
                    <tr>
                      <th> Comment And Replies : </th>
                      <td>
                        @if($blog->comments->count() > 0)
                        <ul>
                          @foreach($blog->comments as $comment)
                          <li>
                            <strong>{{ $comment->users->name }}:</strong> {{ $comment->comments }}
                            <a href="javascript:void(0);" onclick="deleteComment('{{ $blog->id }}', '{{ $comment->id }}', $(this).closest('li'))">
                              <i style="height:20px;width:20px;" class="fa fa-trash"></i>
                            </a>
                            @if($comment->replies->count() > 0)
                            <ul>
                              @foreach($comment->replies as $reply)
                              <li>
                                <strong>{{ $reply->users->name }}:</strong> {{ $reply->reply }}
                                <a href="javascript:void(0);" onclick="deleteReply('{{ $blog->id }}', '{{ $comment->id }}', '{{ $reply->id }}', $(this).closest('li'))">
                                  <i style="height:20px;width:20px;" class="fa fa-trash"></i>
                                </a>
                              </li>
                              @endforeach
                            </ul>
                            @endif
                          </li>
                          @endforeach
                        </ul>
                        @else
                        No comments available.
                        @endif
                      </td>
                    </tr>
                    </tr>
                    <tr>
                      <th> Content : </th>
                      <td> {!! $blog->content !!}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
@push('js')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
  function deleteComment(blogId, commentId, commentElement) {
    if (confirm('Are you sure you want to delete this comment?')) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: `/blogs/${blogId}/comments/${commentId}`,
        type: 'DELETE',
        dataType: 'json',
        success: function(response) {
          console.log(response);
          if (response.hasOwnProperty('message')) {
            commentElement.remove();
          }
        },
        error: function(error) {
          console.error(error);
        }
      });
    }
  }

  function deleteReply(blogId, commentId, replyId, replyElement) {
    if (confirm('Are you sure you want to delete this reply?')) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: `/blogs/${blogId}/comments/${commentId}/replies/${replyId}`,
        type: 'DELETE',
        dataType: 'json',
        success: function(response) {
          console.log(response);
          if (response.hasOwnProperty('message')) {
            replyElement.remove();
          }
        },
        error: function(error) {
          console.error(error);
        }
      });
    }
  }
</script>
<script>
  function deleteLike(likeId, replyLike) {
    if (confirm('Are you sure you want to delete this like?')) {
      var csrfToken = $('meta[name="csrf-token"]').attr('content');
      $.ajax({
        type: 'DELETE',
        url: '{{ route("admin.likes.delete", ":likeId") }}'.replace(':likeId', likeId),
        headers: {
          'X-CSRF-TOKEN': csrfToken
        },
        success: function(response) {
          console.log('jhhuih');
          console.log(response.message);

          // $('#like-' + likeId).remove();
          if (response.hasOwnProperty('message')) {
            replyLike.remove();
          }
        location.reload();

        },
        error: function(error) {
          console.error('Error deleting like:', error);
        }
      });
    }
  }
</script>

@endpush
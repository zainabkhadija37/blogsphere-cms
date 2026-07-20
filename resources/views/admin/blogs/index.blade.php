@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i>Blogs Table</h1>
      <p>All the categories that are present into the database are here.</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item">
        <button type="button" class="btn btn-info btn-sm" onclick="window.location='{{url('/')}}'">
          <i class="fa fa-home fa-lg"></i>
        </button>
      </li>
      <li class="breadcrumb-item active">
        <button type="button" class="btn btn-info btn-sm" onclick="window.location='{{route('blogs.create')}}'">
          <i class="fas fa-plus fa-lg"></i>
        </button>
      </li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <div class="tile-body">
          <div class="table-responsive">
            <table class="table table-hover table-bordered" id="sampleTable">
              <thead>
                <tr>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">#</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Title</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Media Type</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Media</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Content</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Category</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Popular</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Status</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($blogs as $blog)
                <tr>
                  <td class="text-center" style="vertical-align: middle;">{{ $loop->iteration }}</td>
                  <td class="text-center text-uppercase" style="vertical-align: middle;">{{ Str::limit($blog->title, 12, '...' ) }}</td>
                  <td class="text-center text-uppercase" style="vertical-align: middle;">
                    @if ($blog->media->isNotEmpty())
                    {{ $blog->media->first()->media_type }}
                    @endif
                  </td>
                  <td class="text-center" style="vertical-align: middle;">
                    @if ($blog->media->isNotEmpty())
                    @php
                    $firstMedia = $blog->media->first();
                    @endphp
                    @if ($firstMedia->media_type == 'video')
                    <video width="100" height="80" controls>
                      <source src="{{ asset('website/' . $firstMedia->media) }}" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
                    @elseif ($firstMedia->media_type == 'image')
                    <img src="{{ asset('website/' . $firstMedia->media) }}" alt="Blog Image" style="width: 100px; height: 80px;">
                    @else
                    <iframe width="100" height="80" src="https://www.youtube.com/embed/{{$firstMedia->media}}?si={{$firstMedia->media}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                    @endif
                    @else
                    No media
                    @endif
                  </td>
                  <td class="text-center" style="vertical-align: middle;">{!! Str::limit($blog->content, 14, '...') !!}</td>
                  <td class="text-center" style="vertical-align: middle;">{{ optional($blog->category)->name }}</td>
                  <td class="text-center" style="vertical-align: middle;">
                    <input class="form-check-input" type="checkbox" id="popular" name="popular" value="1" data-blog-id="{{ $blog->id }}" {{ old('popular', $blog->popular) ? 'checked' : '' }}>
                  </td>
                  <td class="text-center" style="vertical-align: middle;">
                    <input class="form-check-input" type="checkbox" id="status" name="status" value="0" data-blog-id="{{ $blog->id }}" {{ old('status', $blog->status)  ? 'checked' : '' }}>
                  </td>
                  <td class="text-center" style="vertical-align: middle;">
                    <a href="{{ url('blogs/'.$blog->id.'/edit')}}">
                      <button type="submit" class="btn btn-info btn-sm">
                        <i class="fas fa-edit"></i>
                      </button>
                    </a>
                    <a href="{{ url('blogs/'.$blog->id.'/')}}">
                      <button type="button" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i>
                      </button>
                    </a>
                    <form method="POST" action="{{ route('blogs.destroy', $blog->id) }}" accept-charset="UTF-8" style="display:inline">
                      {{ method_field('DELETE') }}
                      {{ csrf_field() }}
                      <button type="button" class="btn btn-info btn-sm" title="Delete" onclick="confirmDelete(this.form)">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <p>Showing {{ $blogs->firstItem() }} to {{ $blogs->lastItem() }} of {{ $blogs->total() }} results</p>
  <div class="d-flex justify-content-center">
    <ul class="pagination">
      @if ($blogs->onFirstPage())
      <li class="page-item disabled"><span class="page-link">Previous</span></li>
      @else
      <li class="page-item"><a class="page-link" href="{{ $blogs->previousPageUrl() }}" rel="prev">Previous</a></li>
      @endif
      @if ($blogs->hasMorePages())
      <li class="page-item"><a class="page-link" href="{{ $blogs->nextPageUrl() }}" rel="next">Next</a></li>
      @else
      <li class="page-item disabled"><span class="page-link">Next</span></li>
      @endif
    </ul>
  </div>
</main>
@endsection

@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
  $(document).ready(function() {
    $('input[name="status"]').change(function() {
      var blogId = $(this).data('blog-id');
      var status = $(this).prop('checked') ? 1 : 0;
      updateStatus(blogId, status);
    });
    $('input[name="popular"]').change(function() {
      var blogId = $(this).data('blog-id');
      var popular = $(this).prop('checked') ? 1 : 0;
      updatePopularity(blogId, popular);
    });
    function updateStatus(blogId, status) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: "{{ route('blogs.update-status') }}",
        type: "POST",
        data: {
          blogId: blogId,
          status: status
        },
        success: function(response) {
          console.log(response);
          if (status === 1) {
            showAlert('Published', 'success');
          } else {
            showAlert('Unpublished', 'success');
          }
        },
        error: function(error) {
          console.error(error);
          showAlert('Error updating status', 'error');
        }
      });
    }
    function updatePopularity(blogId, popular) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: "{{ route('blogs.update-popularity') }}",
        type: "POST",
        data: {
          blogId: blogId,
          popular: popular
        },
        success: function(response) {
          console.log(response);
          if (popular === 1) {
            showAlert('Popular Blog', 'success');
          } else {
            showAlert('Unpopular Blog', 'success');
          }
        },
        error: function(error) {
          console.error(error);
          showAlert('Error updating popularity', 'error');
        }
      });
    }
    function showAlert(message, type) {
      Swal.fire({
        icon: type,
        title: message,
        showConfirmButton: false,
        timer: 1500
      });
    }
  });
</script>
@endpush
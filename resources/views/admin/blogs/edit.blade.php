@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-edit"></i>Update Blogs</h1>
      <p>You may add more blogs against categories here!</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item">Blogs</li>
      <li class="breadcrumb-item"><a href="{{route('blogs.index')}}">View Blogs</a></li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <div class="row">
          <div class="col-lg-6">
            <form action="{{route('blogs.update',$blogs->id)}}" method="post" enctype="multipart/form-data">
              @csrf
              @method('PUT')
              <div class="form-group">
                <label for="exampleInputEmail1">Blog Title</label>
                <input class="form-control" id="title" type="text" name="title" value="{{$blogs->title}}" aria-describedby="emailHelp" placeholder="Enter Blog Title">
                @if ($errors->has('title'))
                <span class="text-danger">{{ $errors->first('title') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="category_id">Category</label>
                <select class="form-control" id="category_id" name="category_id">
                  @foreach($categories as $category)
                  <option value="{{ $category->id }}" {{ $category->id == $blogs->category_id ? 'selected' : '' }}>
                    {{ $category->name }}
                  </option>
                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <label for="media_type">Media Type</label>
                <select class="form-control" id="media_type" name="media_type">
                  @php
                  $mediaTypes = ['image', 'video', 'youtube'];
                  @endphp
                  @foreach ($mediaTypes as $mediatype)
                  <option value="{{ $mediatype }}" {{ $mediatype == $blogs->media_type ? 'selected' : '' }}>
                    {{ ucfirst($mediatype) }}
                  </option>
                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <div class="form-group">
                  <label for="media">Update media:</label>
                  <input class="form-control-file" id="media" name="media[]" type="file" aria-describedby="fileHelp" multiple>
                  @if ($errors->has('media'))
                  <span class="text-danger">{{ $errors->first('media') }}</span>
                  @endif
                </div>
                <div class="form-group youtube-links-container" id="youtube-links-section" style="display: none;">
                  <label ffor="exampleInputEmail1">YouTube Links:</label>
                  <div>
                    <input class="form-control" type="text" id="youtube-links" name="youtube[]" placeholder="Enter YouTube link" multiple>
                    <button type="button" class="btn btn-sm btn-success add-youtube-link">+</button>
                    <button type="button" class="btn btn-sm btn-danger remove-youtube-link">-</button>
                  </div>
                  @if ($errors->has('youtube'))
                  <span class="text-danger">{{ $errors->first('youtube') }}</span>
                  @endif
                </div>
                <div class="row">
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="media">Preview</label>
                    </div>
                  </div>
                  <div class="col-md-9">
                    <div class="row">
                      @foreach ($blogs->media as $index => $media)
                      @if($index > 0 && $index % 2 == 0)
                    </div>
                    <div class="row mt-2">
                      @endif
                      <div class="col-md-6" data-media-id="{{ $media->id }}">
                        @if ($media->media_type == 'video')
                        <video width="100" height="80" controls>
                          <source src="{{ asset('website/' . $media->media) }}" alt="Blog Video" type="video/mp4">
                          Your browser does not support the video tag.
                        </video>
                        @elseif ($media->media_type == 'image')
                        <img src="{{ asset('website/' . $media->media) }}" alt="Blog Image" style="width: 100px; height: 80px;">
                        @else
                        <iframe width="100" height="80" src="https://www.youtube.com/embed/{{$media->media}}?si={{$media->media}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                        @endif
                        &nbsp;&nbsp;
                        <a href="javascript:void(0);" onclick="deleteMedia({{ $blogs->id }}, {{ $media->id }})">X</a>
                        <br>
                        <div>
                          <input type="checkbox" name="existing_media[]" id="mediaCheckbox" value="{{ $media->id }}" checked>
                          &nbsp;&nbsp;<label id="mediaStatusLabel" class="media-status-label">Selected</label>
                        </div>
                      </div>
                      @endforeach
                    </div>
                  </div>
                </div>
                <input type="hidden" name="remaining_media" id="remaining_media" value="">
                <br>
                <div class="form-group">
                  <label for="Content">Content</label>
                  <textarea class="form-control" id="content" name="content" rows="3">{{$blogs->content}}</textarea>
                  @if ($errors->has('content'))
                  <span class="text-danger">{{ $errors->first('content') }}</span>
                  @endif
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Meta Title</label>
                  <input class="form-control" id="meta_title" type="text" name="meta_title" value="{{$blogs->meta_title}}" aria-describedby="emailHelp" placeholder="Enter Meta Title">
                  @if ($errors->has('meta_title'))
                  <span class="text-danger">{{ $errors->first('meta_title') }}</span>
                  @endif
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Meta Keyword</label>
                  <input class="form-control" id="meta_keyword" type="text" name="meta_keyword" value="{{$blogs->meta_keyword}}" aria-describedby="emailHelp" placeholder="Enter Meta Keyword">
                  @if ($errors->has('meta_keyword'))
                  <span class="text-danger">{{ $errors->first('meta_keyword') }}</span>
                  @endif
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Meta Description</label>
                  <textarea class="form-control" id="meta_description" name="meta_description" rows="5">{{$blogs->meta_description}}</textarea>
                  @if ($errors->has('meta_description'))
                  <span class="text-danger">{{ $errors->first('meta_description') }}</span>
                  @endif
                </div>
                <div class="row">
                  <!-- <div class="col-md-4">
                    <div class="form-check">
                      <br><br>
                      <input class="form-check-input" type="checkbox" id="popular" name="popular" value="1" {{ old('popular', $blogs->popular) ? 'checked' : '' }}>
                      <label class="form-check-label" for="popular">Popular Blog</label>
                    </div>
                  </div> -->
                  <div class="col-md-4">
                    <div class="form-group">
                      <!-- <label for="status">Status:</label> -->
                      Status: <select class="form-control" id="status" name="status">
                        <option value="0" {{ old('status', $blogs->status) == 1 ? 'selected' : '' }}>Published</option>
                        <option value="1" {{ old('status', $blogs->status) == 0 ? 'selected' : '' }}>Unpublished</option>
                      </select>
                    </div>
                  </div>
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
@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
  function deleteMedia(blogId, mediaId) {
    if (confirm('Are you sure you want to delete this media?')) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: `/blogs/${blogId}/media/${mediaId}/delete`,
        type: 'DELETE',
        dataType: 'json',
        success: function(response) {
          console.log(response);
          if (response.hasOwnProperty('remainingMedia')) {
            var mediaElement = $(`[data-media-id="${mediaId}"]`);
            if (mediaElement.length) {
              mediaElement.remove();
            }
          } else {
            console.error('Unexpected response format.');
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
  document.addEventListener('DOMContentLoaded', function() {
    var mediaTypeDropdown = document.getElementById('media_type');
    var mediaSection = document.getElementById('media');
    var youtubeLinksContainers = document.querySelectorAll('.youtube-links-container');
    var previousMediaType = "{{ $blogs->media->first()->media_type ?? 'image' }}";
    mediaTypeDropdown.value = previousMediaType;
    if (previousMediaType === 'youtube') {
      mediaSection.style.display = 'none';
      youtubeLinksContainers.forEach(function(youtubeLinksContainer) {
        youtubeLinksContainer.style.display = 'block';
      });
    } else {
      mediaSection.style.display = 'block';
      youtubeLinksContainers.forEach(function(youtubeLinksContainer) {
        youtubeLinksContainer.style.display = 'none';
      });
    }
    mediaTypeDropdown.addEventListener('change', function() {
      var selectedValue = this.value;
      if (selectedValue === 'youtube') {
        mediaSection.style.display = 'none';
        youtubeLinksContainers.forEach(function(youtubeLinksContainer) {
          youtubeLinksContainer.style.display = 'block';
        });
      } else {
        mediaSection.style.display = 'block';
        youtubeLinksContainers.forEach(function(youtubeLinksContainer) {
          youtubeLinksContainer.style.display = 'none';
        });
      }
    });
    youtubeLinksContainers.forEach(function(youtubeLinksContainer) {
      youtubeLinksContainer.addEventListener('click', function(event) {
        var target = event.target;
        if (target.classList.contains('add-youtube-link')) {
          var newInput = document.createElement('div');
          newInput.className = 'form-group';
          newInput.innerHTML = '<input class="form-control" type="text" name="youtube[]" placeholder="Enter YouTube link">' +
            '<button type="button" class="btn btn-sm btn-success add-youtube-link">+</button>' +
            '<button type="button" class="btn btn-sm btn-danger remove-youtube-link">-</button>';
          youtubeLinksContainer.appendChild(newInput);
        } else if (target.classList.contains('remove-youtube-link')) {
          var parentInputGroup = target.parentNode;
          var inputFields = youtubeLinksContainer.getElementsByClassName('form-group');
          if (inputFields.length >= 1) {
            youtubeLinksContainer.removeChild(parentInputGroup);
          } else {
            alert('At least one YouTube link is required.');
          }
        }
      });
    });
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var mediaCheckbox = document.getElementById('mediaCheckbox');
    var mediaStatusLabel = document.getElementById('mediaStatusLabel');
    var defaultLabel = mediaCheckbox.checked ? 'Selected' : 'Unselected';
    mediaStatusLabel.innerHTML = defaultLabel;
    mediaCheckbox.addEventListener('change', function() {
      var label = this.checked ? 'Selected' : 'Unselected';
      mediaStatusLabel.innerHTML = label;
    });
  });
</script>
@endpush
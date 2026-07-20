@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-edit"></i>Add Blogs</h1>
      <p>You may add many blogs against their categories here!</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item">Blogs</li>
      <li class="breadcrumb-item"><a href="{{route('blogs.index')}}">View Blogs</a></li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="tile" >
        <div class="row">
          <div class="col-lg-8">
            <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label for="exampleInputEmail1">Title:</label>
                <input class="form-control" id="title" type="text" name="title" aria-describedby="emailHelp" placeholder="Enter Title">
                @if ($errors->has('title'))
                <span class="text-danger">{{ $errors->first('title') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="category_id">Category:</label>
                <select class="form-control" id="category_id" name="category_id">
                  @foreach($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <label for="media_type">Media Type:</label>
                <select class="form-control" id="media_type" name="media_type">
                  <option value="image">Image</option>
                  <option value="video">Video</option>
                  <option value="youtube">YouTube</option>
                </select>
              </div>
              <div class="form-group">
                <label for="media">Select media:</label>
                <input class="form-control-file" id="media" name="media[]" type="file" aria-describedby="fileHelp" multiple>
                @if ($errors->has('media'))
                <span class="text-danger">{{ $errors->first('media') }}</span>
                @endif
              </div>
              <div class="form-group" id="youtube-links-section" style="display: none;">
                <label for="exampleInputEmail1">YouTube Links:</label>
                <div id="youtube-links-container">
                  <div class="form-group">
                    <input class="form-control" type="text" name="youtube[]" placeholder="Enter YouTube link" multiple>
                    <button type="button" class="btn btn-sm btn-success add-youtube-link">+</button>
                  </div>
                </div>
                @if ($errors->has('youtube'))
                <span class="text-danger">{{ $errors->first('youtube') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="content">Content:</label>
                <textarea class="form-control" id="content" name="content" rows="8"></textarea>
                @if ($errors->has('content'))
                <span class="text-danger">{{ $errors->first('content') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Meta Title:</label>
                <input class="form-control" id="meta_title" type="text" name="meta_title" aria-describedby="emailHelp" placeholder="Enter Meta Title">
                @if ($errors->has('meta_title'))
                <span class="text-danger">{{ $errors->first('meta_title') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Meta Keyword:</label>
                <input class="form-control" id="meta_keyword" type="text" name="meta_keyword" aria-describedby="emailHelp" placeholder="Enter Meta Keyword">
                @if ($errors->has('meta_keyword'))
                <span class="text-danger">{{ $errors->first('meta_keyword') }}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Meta Description:</label>
                <textarea class="form-control" id="meta_description" name="meta_description" rows="5"></textarea>
                @if ($errors->has('meta_description'))
                <span class="text-danger">{{ $errors->first('meta_description') }}</span>
                @endif
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-check">
                    <br>
                    <input class="form-check-input" type="checkbox" id="popular" name="popular" value="1">
                    <label class="form-check-label" for="popular">Popular Blog</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="status">Status:</label>
                    <select class="form-control" id="status" name="status">
                      <option value="1">Published</option>
                      <option value="0">Unpublished</option>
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
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var mediaTypeDropdown = document.getElementById('media_type');
    var mediaSection = document.getElementById('media');
    var youtubeLinksSection = document.getElementById('youtube-links-section');
    if (mediaTypeDropdown && mediaSection && youtubeLinksSection) {
      mediaTypeDropdown.addEventListener('change', function() {
        var selectedValue = this.value;
        if (selectedValue === 'youtube') {
          mediaSection.style.display = 'none';
          youtubeLinksSection.style.display = 'block';
          var youtubeInput = document.querySelector('input[name="youtube[]"]');
          if (youtubeInput) {
            youtubeInput.setAttribute('required', 'required');
          }
          var otherMediaInput = document.querySelector('input[name="media[]"]');
          if (otherMediaInput) {
            otherMediaInput.removeAttribute('required');
          }
        } else {
          mediaSection.style.display = 'block';
          youtubeLinksSection.style.display = 'none';
          var youtubeInput = document.querySelector('input[name="youtube[]"]');
          if (youtubeInput) {
            youtubeInput.removeAttribute('required');
          }
          var otherMediaInput = document.querySelector('input[name="media[]"]');
          if (otherMediaInput) {
            otherMediaInput.setAttribute('required', 'required');
          }
        }
      });
    }
    var youtubeLinksContainer = document.getElementById('youtube-links-container');
    youtubeLinksContainer.addEventListener('click', function(event) {
      var target = event.target;

      if (target.classList.contains('add-youtube-link')) {
        var newInput = document.createElement('div');
        newInput.className = 'form-group';
        newInput.innerHTML =
          '<input class="form-control" type="text" name="youtube[]" placeholder="Enter YouTube link" required>' +
          '<button type="button" class="btn btn-sm btn-success add-youtube-link">+</button>' +
          '<button type="button" class="btn btn-sm btn-danger remove-youtube-link">-</button>';
        youtubeLinksContainer.appendChild(newInput);
      } else if (target.classList.contains('remove-youtube-link')) {
        var parentInputGroup = target.parentNode;
        if (youtubeLinksContainer.childElementCount > 1) {
          youtubeLinksContainer.removeChild(parentInputGroup);
        }
      }
    });
  });
</script>
@endpush
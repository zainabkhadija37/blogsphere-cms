@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i>Categories</h1>
      <p>All the categories that are present into database are here. </p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item"><button type="button" class="btn btn-info btn-sm" onclick="window.location='{{url('/')}}'">
          <i class="fa fa-home fa-lg"></i>
        </button></li>
      <li class="breadcrumb-item active"><button type="button" class="btn btn-info btn-sm" onclick="window.location='{{route('categories.create')}}'">
          <i class="fas fa-plus fa-lg"></i>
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
                  <th class="text-center" style="vertical-align: middle;">#</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Name</th>
                  <th class="text-center  text-uppercase" style="vertical-align: middle;">Image</th>
                  <th class="text-center  text-uppercase" style="vertical-align: middle;">Description</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Popular</th>
                  <th class="text-center text-uppercase" style="vertical-align: middle;">Status</th>
                  <th class="text-center  text-uppercase" style="vertical-align: middle;">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($categories as $category)
                <tr>
                  <td class="text-center" style="vertical-align: middle;">{{ $loop->iteration }}</td>
                  <td class="text-center  text-uppercase" style="vertical-align: middle;">{{ Str::limit($category->name,'12','...') }}</td>
                  <td class="text-center  text-uppercase" style="vertical-align: middle;" style="vertical-align: middle;" class="justify-content-center">
                    @if ($category->image )
                    <img src="{{ asset('website/' . $category->image) }}" alt="Category Image" style="width: 100px; height: 80px;">
                    @else
                    No image
                    @endif
                  </td>
                  <td class="text-center" style="vertical-align: middle;">{!! Str::limit($category->description,'14','...') !!}</td>
                  <td class="text-center" style="vertical-align: middle;">
                    <input class="form-check-input" type="checkbox" id="popular" name="popular" value="1" data-category-id="{{ $category->id }}" {{ old('popular', $category->popular) ? 'checked' : '' }}>
                  </td>
                  <td class="text-center" style="vertical-align: middle;">
                    <input class="form-check-input" type="checkbox" id="status" name="status" value="0" data-category-id="{{ $category->id }}" {{ old('status', $category->status)  ? 'checked' : '' }}>
                  </td>
                  <td class="text-center  text-uppercase" style="vertical-align: middle;">
                    <!-- <a href="{{ route('categories.edit', $category->id) }}"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp; -->
                    <button type="button" class="btn btn-info btn-sm" onclick="window.location='{{ route('categories.edit', $category->id) }}'">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-info btn-sm" onclick="window.location='{{ route('categories.show', $category->id) }}'">
                      <i class="fas fa-eye"></i>
                    </button>
                    <form method="POST" action="{{ route('categories.destroy', $category->id) }}" accept-charset="UTF-8" style="display:inline">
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
  <p>Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} results</p>
  <div class="d-flex justify-content-center">
    <ul class="pagination">
      @if ($categories->onFirstPage())
      <li class="page-item disabled"><span class="page-link">Previous</span></li>
      @else
      <li class="page-item"><a class="page-link" href="{{ $categories->previousPageUrl() }}" rel="prev">Previous</a></li>
      @endif
      @if ($categories->hasMorePages())
      <li class="page-item"><a class="page-link" href="{{ $categories->nextPageUrl() }}" rel="next">Next</a></li>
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
      var categoryId = $(this).data('category-id');
      var status = $(this).prop('checked') ? 1 : 0;
      updateCategoryStatus(categoryId, status);
    });
    $('input[name="popular"]').change(function() {
      var categoryId = $(this).data('category-id');
      var popular = $(this).prop('checked') ? 1 : 0;
      updateCategoryPopularity(categoryId, popular);
    });
    function updateCategoryStatus(categoryId, status) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: "{{ route('categories.update-status') }}",
        type: "POST",
        data: {
          categoryId: categoryId,
          status: status
        },
        success: function(response) {
          console.log(response);
          if (status === 1) {
            showAlert('Category Enabled', 'success');
          } else {
            showAlert('Category Disabled', 'error');
          }
        },
        error: function(error) {
          console.error(error);
          showAlert('Error updating category status', 'error');
        }
      });
    }
    function updateCategoryPopularity(categoryId, popular) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: "{{ route('categories.update-popularity') }}",
        type: "POST",
        data: {
          categoryId: categoryId,
          popular: popular
        },
        success: function(response) {
          console.log(response);
          if (popular === 1) {
            showAlert('Category Marked Popular', 'success');
          } else {
            showAlert('Category Unmarked Popular', 'error');
          }
        },
        error: function(error) {
          console.error(error);
          showAlert('Error updating category popularity', 'error');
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
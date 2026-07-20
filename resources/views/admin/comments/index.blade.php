@extends('Admin.layout.master')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> Comments Table</h1>
            <p>All the comments against the categories are here.</p>
        </div>
        <ul class="app-breadcrumb breadcrumb side">
            <li class="breadcrumb-item">
                <button type="button" class="btn btn-info btn-sm" onclick="window.location='{{ url('/') }}'">
                    <i class="fa fa-home fa-lg"></i>
                </button>
            </li>
            <li class="breadcrumb-item active">
                <button type="button" class="btn btn-info btn-sm" onclick="window.location='{{ route('blogs.create') }}'">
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
                                    <th class="text-center text-uppercase" style="vertical-align: middle;">Blog Title</th>
                                    <th class="text-center text-uppercase" style="vertical-align: middle;">User Name</th>
                                    <th class="text-center text-uppercase" style="vertical-align: middle;">Comment</th>
                                    <th class="text-center text-uppercase" style="vertical-align: middle;">Reply</th>
                                    <th class="text-center text-uppercase" style="vertical-align: middle;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($comments as $comment)
                                <tr>
                                    <td class="text-center" style="vertical-align: middle;">{{ $loop->iteration }}</td>
                                    <td class="text-center text-uppercase" style="vertical-align: middle;">
                                        @if ($comment->blog)
                                        {{ Str::limit($comment->blog->title, 20, '...') }}
                                        @else
                                        N/A
                                        @endif
                                    </td>
                                    <td class="text-center text-uppercase" style="vertical-align: middle;">
                                        @if ($comment->users)
                                        {{ $comment->users->name }}
                                        @else
                                        Annonymous
                                        @endif
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">{!! Str::limit($comment->comments, 20, '...') !!}</td>
                                    <td class="text-center" style="vertical-align: middle;">
                                    @foreach($comment->replies as $reply)
                                            {{ Str::limit($reply->reply,20, '...') }} <br>
                                        @endforeach
                                </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        <!-- Add your action buttons here -->
                                        <a href="{{ url('comments/'.$comment->id.'/')}}">
                                            <button type="button" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </a>
                                        <form method="POST" action="{{ route('comments.destroy', $comment->id) }}" accept-charset="UTF-8" style="display:inline">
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
    <p>Showing {{ $comments->firstItem() }} to {{ $comments->lastItem() }} of {{ $comments->total() }} results</p>
    <div class="d-flex justify-content-center">
        <ul class="pagination">
            @if ($comments->onFirstPage())
            <li class="page-item disabled"><span class="page-link">Previous</span></li>
            @else
            <li class="page-item"><a class="page-link" href="{{ $comments->previousPageUrl() }}" rel="prev">Previous</a></li>
            @endif
            @if ($comments->hasMorePages())
            <li class="page-item"><a class="page-link" href="{{ $comments->nextPageUrl() }}" rel="next">Next</a></li>
            @else
            <li class="page-item disabled"><span class="page-link">Next</span></li>
            @endif
        </ul>
    </div>
</main>
@endsection
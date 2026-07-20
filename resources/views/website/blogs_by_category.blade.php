@extends('website.layout.master')
@section('meta_content')
@foreach($blogs as $blog)
<title>{{ $blog->meta_title }}</title>
<meta name="keywords" content="{{ $blog->meta_keyword }}">
<meta name="description" content="{{ $blog->meta_description }}.">
<meta name="author" content="Admin">
<link rel="shortcut icon" href="{{asset('website')}}/images/favicon.ico" type="image/x-icon" />
<link rel="apple-touch-icon" href="{{asset('website')}}/images/apple-touch-icon.png">
@endforeach
@endsection
@push('css')
<style>
    select.form-control {
        appearance: auto;
    }
    .comment-box {
        margin-top: 20px;
        border-top: 1px solid #e5e5e5;
        padding-top: 20px;
    }
    .comment-box textarea {
        min-height: 90px;
    }
    .comment-item {
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0f0f0;
    }
    .comment-meta {
        font-size: 0.9rem;
        color: #6c757d;
        margin-bottom: 8px;
    }
    .comment-user {
        font-weight: 700;
        margin-right: 8px;
    }
    .reply-toggle {
        cursor: pointer;
        color: #1877f2;
        text-decoration: none;
        font-size: 0.9rem;
    }
    .nested-reply {
        margin-left: 36px;
        margin-top: 14px;
        padding-left: 14px;
        border-left: 2px solid #f0f0f0;
    }
    .nested-reply .comment-item {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 12px;
    }
</style>
@endpush
@section('content')
<div class="page-title db" style="margin-top: 10px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h2> Blog <small class="hidden-xs-down hidden-sm-down">You will see all blogs here</small></h2>
                @if (!empty($selectedCategory))
                    <p class="text-muted">Category: {{ $selectedCategory->name }}</p>
                @endif
            </div><!-- end col -->
            <div class="col-lg-4 col-md-4 col-sm-12 hidden-xs-down hidden-sm-down">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                    <li class="breadcrumb-item active">Blog</li>
                </ol>
            </div><!-- end col -->
        </div><!-- end row -->
    </div><!-- end container -->
</div><!-- end page-title -->
<section class="section lb">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="page-wrapper">
                    <div class="blog-custom-build">
                        @foreach($blogs as $blog)
                        <div class="blog-box wow fadeIn">
                            <div class="post-media">
                                <a href="{{ route('blogDetail', ['id' => $blog->id, 'slug' => $blog->slug]) }}" title="">
                                    @if ($blog->media->isNotEmpty())
                                    <div id="medialider" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner">
                                            @foreach ($blog->media as $key => $media)
                                            @if ($media->media_type == 'video')
                                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                <video style="height: 600px; width:1000px;" controls autoplay>
                                                    <source src="{{ asset('website/' . $media->media) }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            </div>
                                            @elseif($media->media_type == 'image')
                                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                <img src="{{ asset('website/' . $media->media) }}" alt="Blog Media" style="height: 600px; width:1000px;">
                                            </div>
                                            @else
                                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                <div class="embed-responsive embed-responsive-16by9">
                                                    <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/{{$media->media}}?rel=0&autoplay=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                </div>
                                            </div>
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
                                    @endif
                                    <div class="hovereffect">
                                        <span></span>
                                    </div>
                                    <!-- end hover -->
                                </a>
                            </div>
                            <!-- end media -->
                            <div class="blog-meta big-meta text-center" style="margin-top: 0px;">
                                <div class="post-sharing">
                                    <ul class="list-inline">
                                        <li><a href="javascript:void(0);" class="fb-button btn btn-primary"><i class="fa fa-facebook"></i> <span class="down-mobile">Share on Facebook</span></a></li>
                                        <li><a href="javascript:void(0);" class="tw-button btn btn-primary"><i class="fa fa-twitter"></i> <span class="down-mobile">Tweet on Twitter</span></a></li>
                                        <li><a href="javascript:void(0);" class="gp-button btn btn-primary"><i class="fa fa-google-plus"></i></a></li>
                                    </ul>
                                </div><!-- end post-sharing -->
                                <h4><a href="{{ route('blogDetail', ['id' => $blog->id, 'slug' => $blog->slug]) }}" title="" style="word-wrap: break-word;" class="text-uppercase">{{ $blog->title }}</a></h4>
                                <p style="word-wrap: break-word;">{!! $blog->content !!}</p>
                                <small><a href="javascript:void(0);" title="" class="text-uppercase">{{ optional($blog->category)->name }}</a></small>
                                <small><a href="javascript:void(0);" title="">{{ \Carbon\Carbon::parse($blog->created_at)->format('d F, Y') }}</a></small>
                                <small><a href="javascript:void(0);" title="">{{$media->media_type}}</a></small>
                                <small>
                                    @auth
                                    <form method="post" action="{{ route('blogs.like', ['blog' => $blog->id]) }}" style="display:inline;" class="ajax-like-form" data-blog-id="{{ $blog->id }}">
                                        @csrf
                                        <a href="javascript:void(0);" onclick="this.closest('form').submit();" style="text-decoration:none; color: {{ $blog->isLikedByUser() ? 'red' : 'inherit' }};" class="ajax-like-button">
                                            <i class="fa fa-thumbs-up"></i>&nbsp;Likes
                                        </a>
                                    </form>
                                    @else
                                    <a href="{{ route('login') }}" style="text-decoration:none; color: inherit;"><i class="fa fa-thumbs-up"></i>&nbsp;Likes</a>
                                    @endauth
                                </small>
                            </div><!-- end meta -->
                            <div class="comment-box text-left">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Comments ({{ $blog->comments->count() }})</h5>
                                    <a href="{{ route('blogDetail', ['id' => $blog->id, 'slug' => $blog->slug]) }}" class="text-primary">View all</a>
                                </div>
                                @auth
                                <form method="post" action="{{ route('comment.store', ['blogId' => $blog->id]) }}">
                                    @csrf
                                    <div class="form-group mb-2">
                                        <textarea name="comments" class="form-control" placeholder="Write a comment..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary">Post Comment</button>
                                </form>
                                @else
                                <p><a href="{{ route('login') }}">Log in</a> to add a comment.</p>
                                @endauth
                                <div class="comments-list mt-4">
                                    @if($blog->comments->count() > 0)
                                        @foreach($blog->comments->take(3) as $comment)
                                            <div class="comment-item">
                                                <div class="comment-meta">
                                                    <span class="comment-user">{{ optional($comment->users)->name ?? 'Anonymous' }}</span>
                                                    <span>{{ $comment->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p>{{ $comment->comments }}</p>
                                                <a href="javascript:void(0);" class="reply-toggle" onclick="toggleReplyForm('{{ $comment->id }}')">Reply</a>
                                                <div id="replyForm_{{ $comment->id }}" class="mt-2" style="display:none;">
                                                    @auth
                                                    <form action="{{ route('replies.store', ['blogId' => $blog->id, 'commentId' => $comment->id]) }}" method="post">
                                                        @csrf
                                                        <div class="form-group">
                                                            <textarea name="reply" class="form-control" placeholder="Write a reply..." required></textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-sm btn-secondary mt-2">Post Reply</button>
                                                    </form>
                                                    @else
                                                    <p><a href="{{ route('login') }}">Log in</a> to reply.</p>
                                                    @endauth
                                                </div>
                                                @if($comment->replies->count() > 0)
                                                    <div class="nested-reply">
                                                        @foreach($comment->replies as $reply)
                                                            <div class="comment-item">
                                                                <div class="comment-meta">
                                                                    <span class="comment-user">{{ optional($reply->users)->name ?? 'Anonymous' }}</span>
                                                                    <span>{{ $reply->created_at->diffForHumans() }}</span>
                                                                </div>
                                                                <p>{{ $reply->reply }}</p>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="text-muted">No comments yet. Be the first to comment.</p>
                                    @endif
                                </div>
                            </div>
                        </div><!-- end blog-box -->
                        <hr class="invis">
                        @endforeach
                    </div>
                </div>
                <hr class="invis">
                <div class="row">
                    <div class="col-md-12">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                @if ($blogs->currentPage() > 1)
                                <li class="page-item"><a class="page-link" href="{{ $blogs->previousPageUrl() }}">Previous</a></li>
                                @endif
                                @for ($i = 1; $i <= $blogs->lastPage(); $i++)
                                    <li class="page-item {{ ($blogs->currentPage() == $i) ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $blogs->url($i) }}">{{ $i }}</a>
                                    </li>
                                    @endfor
                                    @if ($blogs->currentPage() < $blogs->lastPage())
                                        <li class="page-item"><a class="page-link" href="{{ $blogs->nextPageUrl() }}">Next</a></li>
                                        @endif
                            </ul>
                        </nav>
                    </div><!-- end col -->
                </div><!-- end row -->
            </div><!-- end col -->
        </div><!-- end row -->
    </div><!-- end container -->
</section>
@endsection
@push('js')
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
    $(document).ready(function() {
        $('.image-slider').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            dots: true,
            autoplay: true,
            autoplaySpeed: 5000 // Adjust the speed as needed
        });
    });
    function toggleReplyForm(commentId) {
        var form = document.getElementById('replyForm_' + commentId);
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }
</script>
@endpush
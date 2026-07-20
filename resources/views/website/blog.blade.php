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
@section('content')
<div class="page-title db" style="margin-top: 10px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" >
                <h2> Blog <small class="hidden-xs-down hidden-sm-down">You will see all blogs here</small></h2>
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
            <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                <div class="page-wrapper">
                    <div class="blog-custom-build">
                        @foreach($blogs as $blog)
                        <div class="blog-box wow fadeIn">
                            <div class="post-media">
                                @if ($blog->media->isNotEmpty())
                                <div id="medialider" class="carousel slide" data-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach ($blog->media as $key => $media)
                                        @if ($media->media_type == 'video')
                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                            <video style="height: 450px; width:600px;" controls autoplay>
                                                <source src="{{ asset('website/' . $media->media) }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>
                                        @elseif($media->media_type == 'image')
                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                            <img src="{{ asset('website/' . $media->media) }}" alt="Blog Media" style="height: 500px; width:600px;">
                                        </div>
                                        @else
                                        @php
                                        $youtubeVideoId = $media->media;
                                        @endphp
                                        @if ($youtubeVideoId)
                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                            <iframe style="height: 450px; width:600px;" src="https://www.youtube.com/embed/{{$youtubeVideoId}}?si={{$youtubeVideoId}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                        </div>
                                        @else
                                        <p>Invalid YouTube link</p>
                                        @endif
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
                                <!-- end hover -->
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
                                <small><a href="" title="" class="text-uppercase">{{ optional($blog->category)->name }}</a></small>
                                <small><a href="javascript:void(0);" title="">{{ \Carbon\Carbon::parse($blog->created_at)->format('d F, Y') }}</a></small>
                                <small><a href="javascript:void(0);" title="">{{$media->media_type}}</a></small>
                                <small>
                                    @auth
                                    <form method="post" action="{{ route('blogs.like', ['blog' => $blog->id]) }}" style="display: inline;" class="ajax-like-form" data-blog-id="{{ $blog->id }}">
                                        @csrf
                                        <a href="javascript:void(0);" onclick="this.closest('form').submit();" style="text-decoration:none; color: {{ $blog->isLikedByUser() ? 'red' : 'inherit' }};" class="ajax-like-button">
                                            <i class="fa fa-thumbs-up"></i>&nbsp;Likes
                                        </a>
                                    </form>
                                    @else
                                    <a href="{{ url('login') }}" style="text-decoration:none; color: inherit;"><i class="fa fa-thumbs-up"></i>&nbsp;Likes</a>
                                    @endauth
                                </small>
                            </div><!-- end meta -->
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
            <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
                <div class="sidebar">
                    <div class="widget">
                        <h2 class="widget-title" style="text-align:center;">Recent Posts</h2>
                        <div class="blog-list-widget">
                            <div class="list-group">
                                @foreach($recentBlogs as $blog)
                                <a href="{{ route('blogDetail', ['id' => $blog->id, 'slug' => $blog->slug]) }}" class="list-group-item list-group-item-action flex-column align-items-start">
                                    <div class="w-100 justify-content-between">
                                        @if ($blog->media->isNotEmpty())
                                        @php
                                        $firstMedia = $blog->media->first();
                                        @endphp
                                        @if ($firstMedia->media_type == 'video')
                                        <video style="height:75px; width:55px;" class="img-fluid float-left" controls autoplay>
                                            <source src="{{ asset('website/' . $firstMedia->media) }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        @elseif ($firstMedia->media_type == 'image')
                                        <img src="{{ asset('website/' . $firstMedia->media) }}" alt="Blog Image" class="img-fluid float-left">
                                        @else
                                        @php
                                        $youtubeVideoId = $firstMedia->media;
                                        @endphp
                                        @if ($youtubeVideoId)
                                        <iframe width="55" height="55" src="https://www.youtube.com/embed/{{$youtubeVideoId}}?si={{$youtubeVideoId}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                        @else
                                        <div class="gallery-item">
                                            <img src="{{ asset('website/no_avatar.jpg') }}" alt="Default Image" class="img-fluid">
                                        </div>
                                        @endif
                                        @endif
                                        @else
                                        No media
                                        @endif
                                        <h5 class="mb-1">{!! $blog->title !!}</h5>
                                        <small>{{ \Carbon\Carbon::parse($blog->created_at)->format('d F, Y') }}</small>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        </div><!-- end blog-list -->
                    </div><!-- end widget -->

                    <div class="widget">
                        <h2 class="widget-title" style="text-align:center;">Categories By Image</h2>
                        <div class="instagram-wrapper clearfix">
                            @foreach($categoriesDescending as $category)
                            <a href="{{ route('blogsByCategory', ['category_id' => $category->id]) }}">
                                <img src="{{ asset('website/') }}/{{$category->image??'no_avatar.jpg'}}" alt="Category Image" style="height:75px; width:85px;" class="img-fluid"></a>
                            @endforeach
                        </div><!-- end Instagram wrapper -->
                    </div><!-- end widget -->
                    <div class="widget">
                        <h2 class="widget-title" style="text-align:center;">Categories Name</h2>
                        <div class="link-widget">
                            <ul>
                                @foreach($categoriesAscending as $category)
                                <li><a href="{{ route('blogsByCategory', ['category_id' => $category->id]) }}">{{ $category->name }}<span></span></a></li>
                                @endforeach
                            </ul>
                        </div><!-- end link-widget -->
                    </div><!-- end widget -->
                    <div class="widget">
                        <h2 class="widget-title" style="text-align:center;">Blogs By Media Type</h2>
                        <div class="link-widget">
                            <ul>
                                <li><a href="javascript:void(0);" data-media-type="image">Images</a></li>
                                <li><a href="javascript:void(0);" data-media-type="video">Videos</a></li>
                                <li><a href="javascript:void(0);" data-media-type="youtube">YouTube</a></li>
                            </ul>
                        </div><!-- end link-widget -->
                    </div><!-- end widget -->
                    <div class="widget">
                            <h2 class="widget-title" style="text-align:center;">Popular Categories</h2>
                            <div class="blog-list-widget">
                                <div class="list-group">
                                    @foreach($popCategories as $categoryn)
                                    <a href="{{url('popCategories')}}" class="list-group-item list-group-item-action flex-column align-items-start">
                                        <div class="w-100 justify-content-between">
                                            @if ($categoryn->image )
                                            <img src="{{ asset('website/' . $categoryn->image) }}" alt="Category Image" class="img-fluid float-left">
                                            @else
                                            No image
                                            @endif
                                            <h5 class="mb-1">{!! $categoryn->name !!}</h5>
                                            <small>{{ \Carbon\Carbon::parse($categoryn->created_at)->format('d F, Y') }}</small>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div><!-- end blog-list -->
                    <div class="widget">
                        <h2 class="widget-title" style="text-align:center;">Popular Blogs</h2>
                        <div class="blog-list-widget">
                            <div class="list-group">
                                @foreach($popBlogs as $blog)
                                <a href="{{ route('blogDetail', ['id' => $blog->id, 'slug' => $blog->slug]) }}" class="list-group-item list-group-item-action flex-column align-items-start">
                                    <div class="w-100 justify-content-between">
                                        @if ($blog->media->isNotEmpty())
                                        @php
                                        $firstMedia = $blog->media->first();
                                        @endphp
                                        @if ($firstMedia->media_type == 'video')
                                        <video style="height:75px; width:55px;" class="img-fluid float-left" controls autoplay>
                                            <source src="{{ asset('website/' . $firstMedia->media) }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        @elseif ($firstMedia->media_type == 'image')
                                        <img src="{{ asset('website/' . $firstMedia->media) }}" alt="Blog Image" class="img-fluid float-left">
                                        @else
                                        @php
                                        $youtubeVideoId = $firstMedia->media;
                                        @endphp
                                        @if ($youtubeVideoId)
                                        <iframe width="55" height="55" src="https://www.youtube.com/embed/{{$youtubeVideoId}}?si={{$youtubeVideoId}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                        @else
                                        <div class="gallery-item">
                                            <img src="{{ asset('website/no_avatar.jpg') }}" alt="Default Image" class="img-fluid">
                                        </div>
                                        @endif
                                        @endif
                                        @else
                                        No media
                                        @endif
                                        <h5 class="mb-1">{!! $blog->title !!}</h5>
                                        <small>{{ \Carbon\Carbon::parse($blog->created_at)->format('d F, Y') }}</small>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        </div><!-- end blog-list -->
                    </div><!-- end widget -->
                </div><!-- end sidebar -->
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
            autoplaySpeed: 200000
        });
    });
</script>
@endpush
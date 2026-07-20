@extends('website.layout.master')
@section('meta_content')
<title>Popular Categories</title>
<meta name="keywords" content="Popular Category Page">
<meta name="description" content="It is the page where all categories are present.">
<meta name="author" content="Admin">
<link rel="shortcut icon" href="{{asset('website')}}/images/favicon.ico" type="image/x-icon" />
<link rel="apple-touch-icon" href="{{asset('website')}}/images/apple-touch-icon.png">
@endsection
@section('content')
<div class="page-title db" style="margin-top: 10px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                <h2>Category<small class="hidden-xs-down hidden-sm-down">These are the categories.</small></h2>
            </div><!-- end col -->
            <div class="col-lg-4 col-md-4 col-sm-12 hidden-xs-down hidden-sm-down">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{url('main')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('blog') }}">Blog</a></li>
                    <li class="breadcrumb-item active">Categories</li>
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
                        @foreach($popularCategories as $category)
                        <div class="blog-box wow fadeIn">
                            <div class="post-media">
                                <img src="{{ asset('website/') }}/{{$category->image??'no_avatar.jpg'}}" alt="Category Image" class="img-fluid">
                                <div class="hovereffect">
                                    <span></span>
                                </div>
                                <!-- end hover -->
                                </a>
                            </div>
                            <!-- end media -->
                            <div class="blog-meta big-meta text-center">
                                <div class="post-sharing">
                                    <ul class="list-inline">
                                        <li><a href="javascript:void(0);" class="fb-button btn btn-primary"><i class="fa fa-facebook"></i> <span class="down-mobile">Share on Facebook</span></a></li>
                                        <li><a href="javascript:void(0);" class="tw-button btn btn-primary"><i class="fa fa-twitter"></i> <span class="down-mobile">Tweet on Twitter</span></a></li>
                                        <li><a href="javascript:void(0);" class="gp-button btn btn-primary"><i class="fa fa-google-plus"></i></a></li>
                                    </ul>
                                </div><!-- end post-sharing -->
                                <h4><a href="{{ route('blogsByCategory', ['category_id' => $category->id]) }}" title="" style="word-wrap: break-word;" class="text-uppercase">{{ $category->name }}</a></h4>
                                <p style="word-wrap: break-word;">{!! $category->description !!}</p>
                                <small><a href="javascript:void(0);" title="">{{ \Carbon\Carbon::parse($category->created_at)->format('d F, Y') }}</a></small>
                                <small><a href="javascript:void(0);" title="">Category</a></small>
                                <small><a href="javascript:void(0);" title="">No of Blogs : {{$blogsCount}}</a></small>
                            </div><!-- end meta -->
                        </div><!-- end blog-box -->
                        <hr class="invis">
                        @endforeach
                    </div>
                </div>
                <hr class="invis">
                <div class="row">
                    <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                @if ($popularCategories->currentPage() > 1)
                                <li class="page-item"><a class="page-link" href="{{ $popularCategories->previousPageUrl() }}">Previous</a></li>
                                @endif
                                @for ($i = 1; $i <= $popularCategories->lastPage(); $i++)
                                    <li class="page-item {{ ($popularCategories->currentPage() == $i) ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $popularCategories->url($i) }}">{{ $i }}</a>
                                    </li>
                                    @endfor
                                    @if ($popularCategories->currentPage() < $popularCategories->lastPage())
                                        <li class="page-item"><a class="page-link" href="{{ $popularCategories->nextPageUrl() }}">Next</a></li>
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
                                <li><a href="#" data-media-type="image">Images</a></li>
                                <li><a href="#" data-media-type="video">Videos</a></li>
                                <li><a href="#" data-media-type="youtube">YouTube</a></li>
                            </ul>
                        </div><!-- end link-widget -->
                    </div><!-- end widget -->
                    <div class="widget">
                            <h2 class="widget-title" style="text-align:center;">Popular Categories</h2>
                            <div class="blog-list-widget">
                                <div class="list-group">
                                    @foreach($popCategories as $categoryn)
                                    <a href="" class="list-group-item list-group-item-action flex-column align-items-start">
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
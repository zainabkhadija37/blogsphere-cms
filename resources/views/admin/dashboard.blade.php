@extends('Admin.layout.master')
@section('content')
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-dashboard"></i>Blog Management System</h1>
      <p>Blogs can be saved against Category</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><a href="/"><i class="fa fa-home fa-lg"></i></a></li>
      <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-6 col-lg-3">
      <div class="widget-small primary coloured-icon"><i class="icon fa fa-users fa-3x"></i>
        <div class="info">
          <h4>Users</h4>
          <p><b>{{$userCounts}}</b></p>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="widget-small info coloured-icon"><i class="icon fa fa-thumbs-o-up fa-3x"></i>
        <div class="info">
          <h4>Likes</h4>
          <p><b>{{ $totalLikes }}</b></p>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="widget-small warning coloured-icon"><i class="icon fa fa-files-o fa-3x"></i>
        <div class="info">
          <h4>Categories</h4>
          <p><b>{{ $categoryCount}}</b></p>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="widget-small danger coloured-icon"><i class="icon fa fa-star fa-3x"></i>
        <div class="info">
          <h4>Blogs</h4>
          <p><b>{{$blogsCount}}</b></p>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-6">
      <div class="tile">
        <h3 class="tile-title">Blog Details</h3>
        <div class="embed-responsive embed-responsive-16by9">
          <canvas class="embed-responsive-item" id="overviewChart"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6 ">
      <div class="tile ">
        <h3 class="tile-title">Category Details</h3>
        <div class="embed-responsive embed-responsive-16by9 offset-md-3" >
          <canvas class="embed-responsive-item" id="categoryBlogData"></canvas>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="text/javascript">
  var data = {
    labels: ["Likes", "Comments", "Blogs"],
    datasets: [{
      label: "Data View",
      fillColor: "rgba(220,220,220,0.2)",
      strokeColor: "rgba(220,220,220,1)",
      pointColor: "rgba(220,220,220,1)",
      pointStrokeColor: "#fff",
      pointHighlightFill: "#fff",
      pointHighlightStroke: "rgba(220,220,220,1)",
      data: @json(array_values($chartData))
    }]
  };
  var ctx = $("#overviewChart").get(0).getContext("2d");
  var overviewChart = new Chart(ctx, {
    type: 'bar', // Specify the chart type as 'bar'
    data: data,
    options: {
      // Add any additional options if needed
    }
  });
</script>
<script type="text/javascript">
  var categoryData = {
    labels: @json($categoryBlogData[0]), 
    datasets: [{
      data: @json($categoryBlogData[1]), // Array of blog counts
      backgroundColor: [
        'rgba(255, 193, 7, 1)',
        'rgba(32, 201, 151, 1)',
        'rgba(220, 53, 69, 1)',
        'rgba(111, 66, 193, 1)',
        'rgba(52, 58, 64, 1)',
        'rgba(232, 62, 140, 1)',
        'rgba(40, 167, 69, 1)',
        'rgba(253, 126, 20, 1)',
        // Add more colors as needed
      ],
      borderColor: [
        'rgba(255, 193, 7, 1)',
        'rgba(32, 201, 151, 1)',
        'rgba(220, 53, 69, 1)',
        'rgba(111, 66, 193, 1)',
        'rgba(52, 58, 64, 1)',
        'rgba(232, 62, 140, 1)',
        'rgba(40, 167, 69, 1)',
        'rgba(253, 126, 20, 1)',
        // Add more colors as needed
      ],
      borderWidth: 2
    }]
  };

  // Check if there is data to display
  if (categoryData.labels.length > 0) {
    var ctxCategory = $("#categoryBlogData").get(0).getContext("2d");
    var categoryBlogChart = new Chart(ctxCategory, {
      type: 'pie',
      data: categoryData,
      options: {
        // Add any additional options if needed
      }
    });
  } else {
    console.error('Category data is empty.');
  }
</script>

@endpush
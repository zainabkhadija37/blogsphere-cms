<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <!-- Site Metas -->
  <meta name="keywords" content="">
  <meta name="description" content="">
  <link rel="shortcut icon" href="{{asset('website')}}/images/favicon.ico" type="image/x-icon" />
  <link rel="apple-touch-icon" href="{{asset('website')}}/images/apple-touch-icon.png">
  <meta name="author" content="">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <meta name="description" content="Vali is a responsive and free admin theme built with Bootstrap 4, SASS and PUG.js. It's fully customizable and modular.">
  <!-- Twitter meta-->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:site" content="@pratikborsadiya">
  <meta property="twitter:creator" content="@pratikborsadiya">
  <!-- Open Graph Meta-->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Vali Admin">
  <meta property="og:title" content="Vali - Free Bootstrap 4 admin theme">
  <meta property="og:url" content="http://pratikborsadiya.in/blog/vali-admin">
  <meta property="og:image" content="../blog/vali-admin/hero-social.png">
  <meta property="og:description" content="Vali is a responsive and free admin theme built with Bootstrap 4, SASS and PUG.js. It's fully customizable and modular.">
  <title>Blog Management System</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">

  <!-- Main CSS-->
  <link rel="stylesheet" type="text/css" href="{{asset('admin')}}/css/main.css">
  <!-- Font-icon css-->
  <link rel="stylesheet" type="text/css" href="{{asset('admin')}}/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body class="app sidebar-mini">
  <!-- Navbar-->
  <header class="app-header"><a class="app-header__logo" href="{{url('dashboard')}}">Blogs</a>
    <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
    <!-- Navbar Right Menu-->
    <ul class="app-nav">
      <!-- <li class="app-search">
        <input class="app-search__input" type="search" placeholder="Search">
        <button class="app-search__button"><i class="fa fa-search"></i></button>
      </li> -->
      <!-- User Menu-->
      <li class="dropdown"><a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i></a>
        <ul class="dropdown-menu settings-menu dropdown-menu-right">
          <!-- <li><a class="dropdown-item" href="page-user.html"><i class="fa fa-cog fa-lg"></i> Settings</a></li> -->
          <li><a class="dropdown-item" href="{{ url('user-profile') }}"><i class="fa fa-user fa-lg"></i> Profile</a></li>
          <li><a class="dropdown-item" href="{{ url('logout') }}"><i class="fa fa-sign-out fa-lg"></i> Logout</a></li>
        </ul>
      </li>
    </ul>
  </header>
  <!-- Sidebar menu-->
  <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
  <aside class="app-sidebar">
    <div class="app-sidebar__user">
    @if($admin)
      <img class="app-sidebar__user-avatar" src="{{ asset('website/') }}/{{$admin->image ?? 'no_avatar.jpg'}}" style="height: 50px">
    @endif  
      <div>
        <p class="app-sidebar__user-name">
          @if(auth()->user()->roles == 'admin')
        <p class="lead">{{ auth()->user()->name }}</p>
        @else
        <p class="lead">Welcome, Guest!</p>
        @endif
        </p>
        <p class="app-sidebar__user-designation">ADMIN</p>
      </div>
    </div>
    <ul class="app-menu">
      <li><a id="dashboardMenuItem" class="app-menu__item" href="{{url('dashboard')}}"><i class="app-menu__icon fa fa-dashboard"></i><span class="app-menu__label">Dashboard</span></a></li>
      <li><a id="frontMenuItem" class="app-menu__item" href="{{url('/')}}"><i class="app-menu__icon fas fa-star"></i><span class="app-menu__label">Front Website</span></a></li>
      <li><a id="categoriesMenuItem" class="app-menu__item" href="{{route('categories.index')}}"><i class="app-menu__icon fas fa-folder"></i><span class="app-menu__label">Categories</span></a></li>
      <li><a id="blogsMenuItem" class="app-menu__item" href="{{route('blogs.index')}}"><i class="app-menu__icon fas fa-blog"></i><span class="app-menu__label">Blogs</span></a></li>
      <li><a id="commentsMenuItem" class="app-menu__item" href="{{route('comments.index')}}"><i class="app-menu__icon fas fa-comment"></i><span class="app-menu__label">Comments</span></a></li>
      <li><a id="contentMenuItem" class="app-menu__item" href="{{route('seo.index')}}"><i class="app-menu__icon fas fa-folder"></i><span class="app-menu__label">SEO Content</span></a></li>
    </ul>
  </aside>
  @yield('content');
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

  <!-- Essential javascripts for application to work-->
  <script src="{{asset('admin')}}/js/jquery-3.3.1.min.js"></script>
  <script src="{{asset('admin')}}/js/popper.min.js"></script>
  <script src="{{asset('admin')}}/js/bootstrap.min.js"></script>
  <script src="{{asset('admin')}}/js/main.js"></script>
  <!-- The javascript plugin to display page loading on top-->
  <script src="{{asset('admin')}}/js/plugins/pace.min.js"></script>
  <!-- Page specific javascripts-->
  <script type="text/javascript" src="{{asset('admin')}}/js/plugins/chart.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
  <script>
    CKEDITOR.replace('content');
  </script>
  <script>
    CKEDITOR.replace('description');
  </script>
  <script type="text/javascript">
    @if(session() -> has('message'))
    Swal.fire({
      title: "{{ session()->get('title') ?? 'success!' }}",
      html: "{{ @ucwords(preg_replace('/(?<!\ )[A-Z]/', ' $0', session()->get('message'))) }}",
      icon: "{{ session()->get('type') ?? 'success' }}",
      timer: 5000,
      buttons: false,
    });
    @endif
  </script>
  <script>
    function confirmDelete(form) {
      Swal.fire({
        title: 'Are you sure?',
        text: 'You will not be able to recover this data!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          // If the user clicks "Yes, delete it!"
          Swal.fire(
            'Deleted!',
            'Your data has been deleted.',
            'success'
          );
          // Submit the form
          form.submit();
        } else if (result.dismiss === Swal.DismissReason.cancel) {
          // If the user clicks "No, cancel!"
          Swal.fire(
            'Cancelled',
            'Your data is safe :)',
            'error'
          );
        }
      });
    }
  </script>
  <!-- dashboard graph script -->
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var currentPath = window.location.pathname;
      setActiveMenuItem(currentPath);
    });

    function setActiveMenuItem(path) {
      // Remove "active" class from all menu items
      var menuItems = document.querySelectorAll('.app-menu__item');
      menuItems.forEach(function(item) {
        item.classList.remove('active');
      });

      // Set "active" class based on the current path
      if (path.includes('dashboard')) {
        document.getElementById('dashboardMenuItem').classList.add('active');
      } else if (path.includes('categories')) {
        document.getElementById('categoriesMenuItem').classList.add('active');
      } else if (path.includes('blogs')) {
        document.getElementById('blogsMenuItem').classList.add('active');
      }else if (path.includes('comments')) {
        document.getElementById('commentsMenuItem').classList.add('active');
      }else if (path.includes('seo')) {
        document.getElementById('contentMenuItem').classList.add('active');
      }
    }
  </script>
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // Add event listener to the media_type dropdown
    var mediaTypeDropdown = document.getElementById('media_type');
    var mediaSection = document.getElementById('media-section');
    var youtubeLinksSection = document.getElementById('youtube-links-section');

    if (mediaTypeDropdown && mediaSection && youtubeLinksSection) {
      mediaTypeDropdown.addEventListener('change', function() {
        var selectedValue = this.value;

        // Toggle visibility based on the selected value
        if (selectedValue === 'youtube') {
          mediaSection.style.display = 'none';
          youtubeLinksSection.style.display = 'block';
        } else {
          mediaSection.style.display = 'block';
          youtubeLinksSection.style.display = 'none';
        }
      });
    }
  });
</script>

</body>
@stack('js')
</html>
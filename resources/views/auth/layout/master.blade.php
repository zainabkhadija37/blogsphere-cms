<!DOCTYPE html>
<html>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog Management System</title>
    <meta name="keywords" content="blog, management, system, content, SEO">
    <meta name="description" content="A powerful blog management system that helps you organize, publish, and manage your content efficiently.">
    <meta name="author" content="">
    <!-- Site Icons -->
    <link rel="shortcut icon" href="{{asset('website')}}/images/favicon.ico" type="image/x-icon" />
    <link rel="apple-touch-icon" href="{{asset('website')}}/images/apple-touch-icon.png">  
    <link rel="stylesheet" type="text/css" href="{{asset('admin')}}/css/main.css">
  <!-- Font-icon css-->
  <link rel="stylesheet" type="text/css" href="{{asset('admin')}}/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

@yield('content');
  <body>
    <!-- Essential javascripts for application to work-->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="js/plugins/pace.min.js"></script>
    <script type="text/javascript">
      // Login Page Flipbox control
      $('.login-content [data-toggle="flip"]').click(function() {
      	$('.login-box').toggleClass('flipped');
      	return false;
      });
    </script>
  </body>
</html>
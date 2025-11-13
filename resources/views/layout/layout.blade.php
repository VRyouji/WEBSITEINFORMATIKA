
<!DOCTYPE HTML>
<html>

<head>
  <title>black &amp; white</title>
  <meta name="description" content="website description" />
  <meta name="keywords" content="website keywords, website keywords" />
  <meta http-equiv="content-type" content="text/html; charset=windows-1252" />
  <link rel="stylesheet" type="text/css" href="style/style.css" title="style" />
</head>

<body>
  <div id="main">
    @include('Layout.header')
    <div id="site_content">
      @include('Layout.sidebar')
      <div id="content">
       @yield('content')
      </div>
    </div>
    <div id="content_footer"></div>
@include('Layout.footer')
  </div>
</body>
</html>

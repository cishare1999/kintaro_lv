<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="Content-Style-type" content="text/css; charset=utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title')｜{{ config('app.name', '買取金太郎') }}</title>
  <meta name="description" content="@yield('description')">
  <meta name="Keywords" content="@yield('Keywords')">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  @if(Request::is('lp'))
  <meta name="robots" content="noindex,nofollow">
  <link rel="canonical" href="{{ config('app.domain_url') }}/lp">
  @endif

  <link rel="icon" href="{{ asset('/') }}images/favicon.ico">
  <link rel="stylesheet" href="{{ asset('/') }}css/destyle.css">
  <link rel="stylesheet" href="{{ asset('/') }}css/style.css">


  @if (request()->segment(1) === 'lp3')
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-5X3C43ZS');</script>
  <!-- End Google Tag Manager -->
  @endif


  @yield('css')
  <!-- [if lt IE 9]>
  <script src="http://html5shim.googlecode/svn/trunk/html5.js"></script>
  <![end if]-->
</head>
<body>
  @if (request()->segment(1) === 'lp3')
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5X3C43ZS"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  @endif




<!---------- HEADER ---------->
<header id="header">
  <h1>
      <a href="{{ url('/' . session('from_url') . '/') }}">
          <img src="{{ asset('/') }}images/omochi-logo.png" alt="買取金太郎">
      </a>
  </h1>
  <div>
      <a href="{{ route('line.login', ['state' => session('from_url')]) }}">
          <img src="{{ asset('/') }}images/omochi-header-cvbtn.png" alt="お申し込み">
      </a>
  </div>
</header>



<main>
  @yield('content')
</main>

<footer id="footer">
  <div>
      <a href="{{ url('/' . session('from_url') . '/') }}"><img src="{{ asset('/') }}images/omochi-logo.png" alt=""></a>
  </div>
  <ul>
    <li><a href="{{ url('/' . session('from_url') . '/service') }}">ご利用ガイド</a></li>
    <li><a href="{{ url('/' . session('from_url') . '/company') }}">会社概要</a></li>
    <li><a href="{{ url('/' . session('from_url') . '/privacy') }}">プライバシーポリシー</a></li>
    <li><a href="{{ route('line.login', ['state' => session('from_url')]) }}">お申込み</a></li>
  </ul>
  <p><small>&copy;OMOCHI, All Rights Reserved.</small></p>
</footer>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="{{ asset('/') }}js/jquery-3.6.1.min.js"></script>
<script src="{{ asset('/') }}js/jQuery-inView.min.js"></script>
<script src="{{ asset('/') }}js/slick/slick.min.js"></script>
<script src="{{ asset('/') }}js/script.js"></script>
</body>


</body>
</html>
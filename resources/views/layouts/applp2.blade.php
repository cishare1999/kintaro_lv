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

  @if(Request::is('lp2'))
  <meta name="robots" content="noindex,nofollow">
  <link rel="canonical" href="{{ config('app.domain_url') }}/lp2/">
  @endif

  <link rel="icon" href="{{ asset('/') }}images/favicon.ico">

  <link rel="stylesheet" href="{{ asset('/') }}css/destyle.css">
  <link rel="stylesheet" href="{{ asset('/') }}css/style.css">


  @yield('css')
  <!-- [if lt IE 9]>
  <script src="http://html5shim.googlecode/svn/trunk/html5.js"></script>
  <![end if]-->
</head>
<body>
<!---------- HEADER ---------->
<header>
  <ul>
      <li class="header-logo"><a href="{{ route('lp2_top') }}"><img src="{{ asset('/') }}images/huku-chan-logo.png" alt="買取金太郎"></a></li>
      <li class="header-cv-button">
          <a href="{{ route('line.login', ['state' => 'lp2']) }}">
              <img src="{{ asset('/') }}images/header-cv-button-off.png" alt="買取カンタンお申し込み">
          </a>
      </li>
  </ul>
</header>

<main>
  @yield('content')
</main>


<!---------- FOOTER ---------->
<footer>
  <div><a href="{{ route('lp2_top') }}"><img src="{{ asset('/') }}images/huku-chan-logo.png" alt="買取金太郎"></a></div>
  <ul>
    <li><a href="{{ route('lp2_service') }}">ご利用ガイド</a></li>
    <li><a href="{{ route('lp2_company') }}">会社概要</a></li>
    <li><a href="{{ route('lp2_privacy') }}">プライバシーポリシー</a></li>
    <li><a href="{{ route('line.login', ['state' => 'lp2']) }}">お申込み</a></li>
  </ul>
  <p><small>&copy;2024 買取金太郎, All Rights Reserved.</small></p>
</footer>


<!---------- JS ---------->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="{{ asset('/') }}js/jquery-3.6.1.min.js"></script>
<script src="{{ asset('/') }}js/jQuery-inView.min.js"></script>
<script src="{{ asset('/') }}js/slick/slick.min.js"></script>
<script src="{{ asset('/') }}js/script.js"></script>
</body>
</html>
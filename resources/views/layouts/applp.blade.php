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
  <link rel="canonical" href="{{ config('app.domain_url') }}/lp/">
  @endif

  <link rel="icon" href="{{ asset('/') }}images/favicon.ico">
  <link rel="stylesheet" media="screen and (min-width: 980px)" type="text/css" href="{{ asset('/') }}css/pc.css" />
  <link rel="stylesheet" media="screen and (max-width: 979px)" type="text/css" href="{{ asset('/') }}css/sp.css" />
  <link rel="stylesheet" media="all" type="text/css" href="{{ asset('/') }}css/modal.css" />
  <link href="https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic:wght@400;500&display=swap" rel="stylesheet">



  @yield('css')
  <!-- [if lt IE 9]>
  <script src="http://html5shim.googlecode/svn/trunk/html5.js"></script>
  <![end if]-->
</head>
<body>
<!---------- HEADER ---------->
<header id="header">
    @if (Request::is('lp'))
    <div class="s-fade-wrap">
    <div class="header_in">
    @else
    <div class="s-fade-wrap_low">
    <div class="header_in_low">
    @endif

    <div class="header_top">
      <div class="h_logo">
        <a href="{{ route('lp_top') }}"><img src="{{ asset('/') }}images/h_logo.png" alt="買取金太郎"></a>
      </div>
  
      <div class="h_content02">
  
        <div class="h_links02 sp-none">
          <button class="js-open button-open" data-id="1">
            <div class="h_nav02">
              <p class="h_nav02_btn01">
              <span>超簡単LINE申し込み</span>
              </p>
            </div>
          </button>
        </div>
      </div>
  
      <!-- ハンバーガーメニュー部分 -->
      <div class="nav pc-none">
      <!-- ハンバーガーメニューの表示・非表示を切り替えるチェックボックス -->
      <input id="drawer_input" class="drawer_hidden" type="checkbox">
      <!-- ハンバーガーアイコン -->
          <label for="drawer_input" class="drawer_open"><span></span></label>
      <!-- メニュー -->
      <nav class="nav_content">
            <ul class="nav_list">
              <li class="nav_item"><a href="{{ route('lp_top') }}" title="HOME">- HOME</a>
              <li class="nav_item"><a href="{{ route('lp_service') }}" title="ご利用ルール">- ご利用ルール</a>
              <li class="nav_item"><a href="{{ route('lp_company') }}" title="会社概要">- 会社概要</a>
              <li class="nav_item"><a href="{{ route('lp_privacy') }}" title="プライバシーポリシー">- プライバシーポリシー</a></li>
            </ul>
      </nav>
      </div>
    </div>
    </div>
  
    @if (Request::is('lp'))
    <div class="mv_view">
      <div class="mv_view-01">
      <img src="{{ asset('/') }}images/mv_view01.png" alt="大還元祭！不要になった商品券や金券、ギフト券、収入印紙などを買取いたします。" class="sp-none">
      <img src="{{ asset('/') }}images/mv_view01_sp.png" alt="大還元祭！不要になった商品券や金券、ギフト券、収入印紙などを買取いたします。" class="pc-none">
      </div>
    </div>
    @endif


  </div>
</header>
  







<main>
  @yield('content')
</main>



<div class="footer">
	<div class="footer_in">
		<div class="footer_in_right">
			<img src="{{ asset('/') }}images/f_logo.png" alt="買取金太郎">
		</div>
		<div class="footer_in_left">
			<div class="f_navi sp-none">
				<a href="{{ route('lp_top') }}" title="ホーム">ホーム</a>　<a href="{{ route('lp_service') }}" title="ご利用ルール">ご利用ルール</a>　<a href="{{ route('lp_company') }}" title="会社概要">会社概要</a>　<a href="{{ route('lp_privacy') }}" title="プライバシーポリシー">プライバシーポリシー</a>
			</div>
			<div class="f_copy">
				<p class="copy sp-none">©2024 買取金太郎 All Rights Reserved.</p>
				<p class="copy pc-none">© 買取金太郎 inc.</p>
			</div>
		</div>

	</div>
</div>



<!-- オーバーレイ -->
  <div id="overlay" class="overlay"></div>
<!-- モーダルウィンドウ1 -->
  <div class="modal-window" data-id="modal1">
  	<div class="modal_in">

<h2><img src="{{ asset('/') }}images/f_logo.png" alt="買取金太郎"></h2>
<h3><span>公式LINEは以下から<br class="pc-none">登録お願いします。</span></h3>
<div class="modal_in_box">
	<a href="{{config('app.com_linelp')}}" target="_blank"><img src="{{ asset('/') }}images/line_btn.png" alt="友達追加ボタン"></a>
</div>
<p>お申し込み希望のお客様は公式LINEアカウントにご登録後メッセージをお送りください。</p>
<p>ご利用方法や手続きにつきまして当店スタッフから改めてご連絡いたします。</p>

<button class="js-close button-close">× 閉じる</button>

  	</div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="{{ asset('/') }}js/jQuery.fastClick.js"></script>
<script src="{{ asset('/') }}js/main.js"></script>
</body>
</html>
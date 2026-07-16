@extends('layouts.app')
@section('title', '会社概要')
@section('description', 'LINEのみで完結！チケット類の買取は【買取金太郎】にお任せください！')
@section('Keywords', '買取金太郎,全国百貨店共通商品券,収入印紙,ギフト券,商品券,買取')

@section('content')

<div class="mv_none">
</div>



<section>
<div class="box_in">

	<div class="title_text_c">
		<h2><img src="{{ asset('/') }}images/title_company.png" alt="会社概要"></h2>
	</div>

	
		<ul class="company">
<li>
<h3>運営会社</h3>
<p>{{config('app.com_name')}}</p>
</li>

<li>
<h3>所在地</h3>
<p>{{config('app.com_address')}}</p>
</li>

<li>
<h3>古物商許可証</h3>
<p>{{config('app.com_kobutsu')}}</p>
</li>
		</ul>





</div>
</section>







@endsection

@section('css')

@endsection

@section('javascript')

@endsection

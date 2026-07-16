@extends('layouts.applp')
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
  
<table class="company">
<tr>
<th>運営会社</th>
<td>{{config('app.com_name')}}</td>
</tr>

<tr>
<th>所在地</th>
<td>{{config('app.com_address')}}</td>
</tr>

<tr>
<th>古物商許可証</th>
<td>{{config('app.com_kobutsu')}}</td>
</tr>
</table>
      
      
  
</div>
</section>



@endsection

@section('css')

@endsection

@section('javascript')

@endsection

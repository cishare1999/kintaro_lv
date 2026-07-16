@extends('layouts.app')

@section('title', 'お問合せ 完了')
@section('description', 'LINEのみで完結！チケット類の買取は【買取金太郎】にお任せください！')
@section('Keywords', '買取金太郎,全国百貨店共通商品券,収入印紙,ギフト券,商品券,買取')
@section('content')

@if (session()->has('register_message'))
<p>
  {{ session()->get('register_message') }}
</p>
@endif

<section id="contact" class="">
  <h2>お問合せ　完了</h2>
  <p style="text-align:center;"> お問い合わせを受け付けました。 </p>
  <div class="row">
    <div class="in_row box-pd80">

      <a href="{{ route('top') }}" class="contact-submit" style="margin-top:20px;">
        TOPページへ
      </a>
    </div>
  </div>
</section>

@endsection

@section('css')

@endsection

@section('javascript')

@endsection
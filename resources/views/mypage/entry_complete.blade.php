@extends('layouts.app')

@section('title', '個人情報登録　完了')
@section('description', 'LINEのみで完結！チケット類の買取は【買取金太郎】にお任せください！')
@section('Keywords', '買取金太郎,全国百貨店共通商品券,収入印紙,ギフト券,商品券,買取')

@section('content')




<section id="contact" class="">
  <h2>お客様情報登録</h2>

  <div class="row">
    <div class="in_row box-pd80">


    <p style="margin-top:40px;">
      ご登録ありがとうございます。<br>
      マイページから買取申込みへお進みください。<br>
      <br>
      <a href="{{ route('mypage.index') }}" class="contact-submit" style="margin-top:20px;">マイページへ</a>
    </p>

  </div>
</div>
</section>

@endsection

@section('css')

@endsection

@section('javascript')

@endsection
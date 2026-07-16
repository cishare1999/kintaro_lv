@extends('layouts.app')

@section('title', '新規買取 完了')
@section('description', 'LINEのみで完結！チケット類の買取は【買取金太郎】にお任せください！')
@section('Keywords', '買取金太郎,全国百貨店共通商品券,収入印紙,ギフト券,商品券,買取')
@section('content')


<section id="contact" class="">
  <h2>申し込み完了</h2>

  <div class="row">
    <div class="in_row box-pd80">
      <p style="margin-top:40px;"">この度は買取のお申込みありがとうございます。<br>
        査定結果につきましては追ってご連絡いたします。<br>
      </p>
      <br>
      <a href="{{ route('mypage.index') }}" class="contact-submit">マイページへ</a>


  </div>
</div>
</section>


@endsection

@section('css')

@endsection

@section('javascript')

@endsection
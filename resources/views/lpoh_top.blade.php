@extends('layouts.applpoh')
@section('title', 'LINEのみで完結！チケット類の買取は【買取金太郎】にお任せください！')
@section('description', 'LINEのみで完結！チケット類の買取は【買取金太郎】にお任せください！')
@section('Keywords', '買取金太郎,全国百貨店共通商品券,収入印紙,ギフト券,商品券,買取')

@section('content')


        <!---------- FV ---------->
        <section id="fv">
					<div>
							<img class="poyopoyo" src="{{ asset('/') }}images/omochi-fv-text.png" alt="">
					</div>
			</section>

			<!---------- POINT / SYSTEM ---------->
			<section id="points-sistem">
					<div class="wrapper">
							<div class="points fade-in fade-in-up">
									<div>
											<img src="{{ asset('/') }}images/omochi-point-text.png" alt="">
									</div>
							</div>

							<div class="system fade-in fade-in-up">
									<div>
											<img src="{{ asset('/') }}images/omochi-system-text.png" alt="">
									</div>
							</div>
					</div>
			</section>

			<!---------- CV ---------->
			<section id="cv">
					<div class="cv-text">
							<img src="{{ asset('/') }}images/omochi-cv-text.png" alt="">
					</div>
					<div class="cv-btn poyopoyo">
							<a href="{{ route('line.login', ['state' => session('from_url')]) }}">
									<img src="{{ asset('/') }}images/omochi-cv-btn.png" alt="">
							</a>
					</div>
			</section>

			<!---------- flow-item ---------->
			<section id="flow-item">
					<div class="wrapper">
							<div class="flow fade-in fade-in-up">
									<div>
											<img src="{{ asset('/') }}images/omochi-flow-text01.png" alt="">
									</div>
									<div class="fade-in fade-in-up">
											<img src="{{ asset('/') }}images/omochi-flow-text02.png" alt="">
  <p style="color:red;font-size:18px;margin 0 auto;text-align:center;padding:20px 0 0;">
  【※お手元に商品がある場合のみ後日発送が利用可能です。】
  </p>
											
									</div>
							</div>

							<div class="item fade-in fade-in-up">
									<div>
											<img src="{{ asset('/') }}images/omochi-item-text.png" alt="">
									</div>
							</div>
					</div>
			</section>

			<!---------- CV ---------->
			<section id="cv">
					<div class="cv-text">
							<img src="{{ asset('/') }}images/omochi-cv-text.png" alt="">
					</div>
					<div class="cv-btn poyopoyo">
							<a href="{{ route('line.login', ['state' => session('from_url')]) }}">
									<img src="{{ asset('/') }}images/omochi-cv-btn.png" alt="">
							</a>
					</div>
			</section>

			<!---------- QA ---------->
			<section id="qa">
					<div class="wrapper fade-in fade-in-up">
							<div>
									<img src="{{ asset('/') }}images/omochi-qa-text.png" alt="">
							</div>
					</div>
			</section>











@endsection

@section('css')

@endsection

@section('javascript')

@endsection
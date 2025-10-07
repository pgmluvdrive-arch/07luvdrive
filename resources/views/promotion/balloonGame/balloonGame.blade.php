@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | Balloon Pop Game')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="row mt-4">
    	<div class="col-12 mb-3"><h3 class="break-border-bottom">{{ __('main.text_all_promotion')}}</h3></div>
    	<div class="w-100"></div>
		<div class="col-12 py-5 mt-3 border text-center">
		    <h3>{{ __('main.text_no_promotion')}}</h3>
			<h3>{{ __('main.text_no_promotion_2')}}</h3>
			<img src="{{ url('public/assets/images/mascot-sad.png') }}" class="w-20">
		</div>
	</div>
</section>

<?php /*
<div class="balloon-game-bg">
	<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-4' }}">
		<div class="row justify-content-center px-3">
			<div class="box-loading-random"></div>
            <div class="show-random-code" style="z-index: 5;"></div>
            <input type="hidden" id="dont_play" value="{{ (isset($data['dont_play'])&&$data['dont_play'])?$data['dont_play']:0 }}">
			<div class="text-center mt-5">
				<h1 class="font-weight-bold text-white fontsize-md-60 fontsize-sm-34 text-shadow">BALLOON POP GAME</h1>
				<div class="d-flex justify-content-center mx-auto max-width-board">
					<div class="col-6" id="showPoint">
						<h2 class="mb-0 fontsize-md-32 fontsize-sm-24">คะแนน</h2>
						<h2 class="mb-0 fontsize-md-32 fontsize-sm-24 display points">0</h2>
					</div>
					<div class="col-6" id="showTime">
						<h2 class="mb-0 fontsize-md-32 fontsize-sm-24">เวลา</h2>
						<h2 class="mb-0 fontsize-md-32 fontsize-sm-24 display time" id="timeStart">30</h2>
					</div>
				</div>
				<div class="col-12 fontsize-12">เล่นได้จำกัดวันละ 1 ครั้งเท่านั้น<a href="javascript:void(0)" class="text-orange ml-1 btn-detail-game" title="รายละเอียดเกม"><i class="fa-solid fa-circle-info"></i></a></div>
				<div class="d-flex justify-content-center mb-1">
					<img id="bgBoard" src="{{ url('public/assets/images/random/balloon-game/bg-board.png') }}" class="w-75">
					<div id="board" class="board mt-5"></div>
				</div>
				<div class="balloon">
					<div class="inner"></div>
				</div>
				<div class="d-flex align-items-center justify-content-center mx-auto max-width-board mt-md-3 mt-3 mb-md-5 mb-2">
					<a class="btn btn-leaderboard">
						<img class="img-fluid" src="{{ url('public/assets/images/random/balloon-game/icon-score.png') }}">
					</a>
					<a class="btn btn-gift">
						<img class="img-fluid" src="{{ url('public/assets/images/random/balloon-game/gifts-button.png') }}">
					</a>
					<a class="btn play" id="buttonPlay">
						<img class="img-fluid" src="{{ url('public/assets/images/random/balloon-game/icon-play.png') }}">
					</a>
					<a class="btn speacker" id="buttonSpeacker">
						<img class="img-fluid" id="speackerIcon" src="{{ url('public/assets/images/random/balloon-game/icon-speacker.png') }}">
					</a>
				</div>
			</div>
		</div>
	</section>
</div>
*/?>
@endsection
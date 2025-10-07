@extends('layouts.master')
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | โปรโมชั่น'.$data['promotion']->promotion_title )
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@if((new \Jenssegers\Agent\Agent())->isDesktop())
    <section class="container">
      	<div class="row pt-5">
            <h4 class="font-weight-bold mb-2 mx-3 break-border-bottom">โปรโมชั่น{{ $data['promotion']->promotion_title }}</h4>
            <div class="col-md-12 mt-3">
        	@if(isset($data['promotion_image'])&&$data['promotion_image'])
                @foreach($data['promotion_image'] as $val)
                    @if($val->display_menu==1)
                    	<img src="{{url('public/'.$val->banner_path)}}" class="w-100">
                        @break
                    @endif
                @endforeach
            @endif
			<div class="col-md-12 my-3">
				@php echo json_decode($data['promotion']->promotion_description) @endphp   
                <div class="clearfix"></div>
				<div class="row justify-content-md-center my-5">
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" id="{{ $data['promotion']->id_promotion }}" class="form-control fontsize40" value="{{ $data['promotion']->promotion_code }}">
                            <div class="input-group-append">
                                <button type="button" class="btn bg-color-gd-hover-rounded text-white fontsize26 px-4" onclick="copy_text('#{{ $data['promotion']->id_promotion }}')">คัดลอก</button>
                            </div>
                        </div>
                    </div>
                </div>
      		</div>
      		<div class="col-12">
        		@php echo json_decode($data['promotion']->promotion_remark) @endphp
      		</div>
        </div>
    </section>
@else
    <section class="container mt-5 mb-4 pt-3">
        <div class="row mt-4">
            <div class="col-12 mb-3"><h3 class="break-border-bottom font-weight-500">โปรโมชั่น{{ $data['promotion']->promotion_title }}</h3></div>
            <div class="col-md-12 mt-3">
            @if(isset($data['promotion_image'])&&$data['promotion_image'])
                @foreach($data['promotion_image'] as $val)
                    @if($val->display_menu==1)
                        <img src="{{url('public/'.$val->banner_path)}}" class="w-100">
                        @break
                    @endif
                @endforeach
            @endif
            <div class="col-md-12 my-3">
                @php echo json_decode($data['promotion']->promotion_description) @endphp   
                <div class="clearfix"></div>
                <div class="row justify-content-md-center my-5">
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" id="{{ $data['promotion']->id_promotion }}" class="form-control fontsize40" value="{{ $data['promotion']->promotion_code }}">
                            <div class="input-group-append">
                                <button type="button" class="btn bg-color-gd-hover-rounded text-white fontsize26 px-4" onclick="copy_text('#{{ $data['promotion']->id_promotion }}')">คัดลอก</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                @php echo json_decode($data['promotion']->promotion_remark) @endphp
            </div>
        </div>
    </section>
@endif
@endsection
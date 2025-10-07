@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | E-Voucher/E-Coupon ทั้งหมด')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า,บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, คูปองรถเช่า, โปรโมชั่นรถเช่า, E-Voucher, E-Coupon, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="row mt-4">
    	<div class="col-12 mb-3"><h3 class="break-border-bottom">E-Voucher/E-Coupon ทั้งหมด</h3></div>
    	<div class="col-12">
	    	<div class="row align-items-end">
	    		<div class="col-6 mb-3"><h4 class="mb-0">E-Voucher</h4></div>
	    	</div>
	    </div>
	    @if(isset($data['e_voucher'])&&$data['e_voucher'])
	    	@foreach($data['e_voucher'] as $item)
	    	<div class="col-4">
				<div class="card">
				  	<img src="{{ url($item->e_voucher_image) }}" class="w-100 rounded-top" alt="คูปองรถเช่า, โปรโมชั่นรถเช่า, E-Voucher, E-Coupon">
				  	<div class="card-body">
				  		<div class="row">
				  			<div class="col-12 text-right">
						    	<a href="javascript:void(0)" class="fontsize10 text-orange" data-toggle="modal" data-target="#voucher_back_{{ $item->id_e_voucher }}"><i class="fa-solid fa-circle-info"></i> รายละเอียด</a>
						    	<!-- Modal -->
		                        <div class="modal fade" id="voucher_back_{{ $item->id_e_voucher }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
		                            <div class="modal-dialog" style="max-width: 1000px;margin-top:5%;">
		                                <div class="modal-content bg-transparent border-0">
		                                    <img src="{{ url($item->e_voucher_image_back) }}" class="img-fluid">
		                                    <div class="col-12 text-center my-3">
		                                        <button type="button" class="btn rounded-pill bg-color-gd-hover border-0 text-white px-5" data-dismiss="modal">ปิดหน้าต่าง</button>
		                                    </div>
		                                </div>
		                            </div>
		                        </div>
		                    </div>
				  			<div class="col-12 mb-2"><h5 class="font-weight-500">{{ $item->e_voucher_title }}</h5></div>
				  			<div class="col-4 mb-3">จำนวน</div>
				  			<div class="col-8 mb-3">
				  				<div class="d-flex flex-row-reverse">
								  	<div class="border p-2"><a href="javascript:void(0)" class="btn-plus" data-items="5" data-id_e_voucher="{{ $item->id_e_voucher }}"><i class="fa-regular fa-square-plus"></i></a></div>
								  	<div class="border-left border-top border-bottom px-4 text-orange text-items-{{ $item->id_e_voucher }}">5</div>
								  	<div class="border-left border-top border-bottom p-2"><a href="javascript:void(0)" class="btn-minus" data-items="5" data-id_e_voucher="{{ $item->id_e_voucher }}"><i class="fa-regular fa-square-minus"></i></a></div>
								</div>
				  			</div>
				  		</div>
				    	<div class="text-center mt-1">
				    		<a href="javascript:void(0)" class="btn rounded-pill fontsize14 px-4 bg-dark-gray-hover border-0 text-white mr-3 btn-add-cart" data-id_e_voucher="{{ $item->id_e_voucher }}" data-e_voucher_price="{{ $item->e_voucher_price }}"><i class="fa-solid fa-cart-plus"></i> เพิ่มไปยังรถเข็น</a>
				    		<a href="javascript:void(0)" class="btn mr-3 px-4 fontsize14 rounded-pill border-0 bg-color-gd-hover text-white btn-buy" data-id_e_voucher="{{ $item->id_e_voucher }}" data-e_voucher_price="{{ $item->e_voucher_price }}">สั่งซื้อ</a>
				    	</div>
				  	</div>
				</div>
	    	</div>
	    	@endforeach
	    @endif

	    @php
	    $total_all_items = 0;
	    $data_order = array();
	    if(isset($data['e_voucher_order'])&&$data['e_voucher_order'])
	    {
	    	foreach($data['e_voucher_order'] as $item)
	    	{
	    		$total_all_items = $total_all_items+$item->order_items;

	    		$data_order[] = array(
	    			'id_e_voucher' => $item->id_e_voucher,
	    			'e_voucher_items' => $item->order_items,
	    			'e_voucher_price' => $item->order_per_price
	    		);
	    	}
	    }
	    @endphp
	    <div class="show-cart" style="{{ ($total_all_items>0)?'display:block':'display:none;' }}">
	    	<form id="frm-order" action="{{ url('order/'.app()->getLocale()) }}" method="post">
	    		{{ csrf_field() }}
	    		<input type="hidden" name="order_list" class="order-list" value="{{ (isset($data_order)&&$data_order)?json_encode($data_order):''}}">
	    		<a href="javascript:void(0)"><img src="{{ url('public/assets/images/icon/icon-bag-cart.png')}}" class="img-cart-bag position-fixed">
	    		<div class="num-cart-bag position-fixed">{{ $total_all_items }}</div>
	    	</form>
	    </div>
    </div>
</section>
@endsection
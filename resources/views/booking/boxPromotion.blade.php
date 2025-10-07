<div class="bg-fade"></div>
<div class="col-12 p-3 bg-white box-shadow-gray rounded box-popup">
	<div class="row justify-content-between mx-2">
		<div class="col-12">
			<h4 class="text-orange">โค้ดส่วนลดทั้งหมดของฉัน
			<a href="javascript:void(0)" class="close-popup" data-box_class="box-popup"><i class="float-right fa-solid fa-circle-xmark fontsize26 text-orange pointer"></i></a></h4>
		</div>
		<div class="col-12 fontsize14 border-bottom">เมื่อลูกค้าคัดลอกโค้ดส่วนลดแล้ว ให้นำไปกรอกในช่อง <span class="font-weight-500">โปรโมชั่นส่วนลด</span> ค่ะ</div>
		@if(isset($data['reward'])&&$data['reward'])
			@foreach($data['reward'] as $item)
				<div class="col-8">
					<h6 class="mt-3">{{ $item['promotion_title'] }} : ลด ฿{{ $item['promotion_amount'] }} </h6>
					<div class="fontsize14 text-danger">{{ $item['promotion_expired'] }}</div>
				</div>
		        <div class="col-4 text-center">
		        	<h5 class="mt-3" id="{{ $item['id_customer_exchange'] }}">{{ $item['promotion_code'] }}</h5>
					<button type="button" class="btn-use-code btn btn-sm px-3 rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" data-id_promotion="{{ $item['id_promotion'] }}" data-id_customer_exchange="{{ $item['id_customer_exchange'] }}" data-promotion_code="{{ $item['promotion_code'] }}" data-promotion_type="{{ $item['promotion_type'] }}" data-promotion_price="{{ $item['promotion_amount'] }}" data-box_class="box-popup">เลือกโค้ดนี้</button>
				</div>
				<div class="w-100 my-3 mx-3 border-top-dot"></div>
			@endforeach
		@else
			<h4 class="text-center my-4">ไม่พบโค้ดส่วนลดของท่านค่ะ</h4>
		@endif					
	</div>
</div>


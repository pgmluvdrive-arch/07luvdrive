<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-light text-orange">
				<h4 class="modal-title">โค้ดส่วนลด</h4>
			</div>
			<div class="modal-body">
				<div class="row mt-3 text-center justify-content-center">
					<div class="col-12"><h4>โค้ดส่วนลดของท่าน</h4></div>
					<div class="col-6 bg-color-gd text-white my-3 py-3 rounded-pill fontsize35 font-weight-500 text-shadow-aa1414">{{ $data['exchange_info']['reward_promotion_code'] }}</div>
			        <div class="col-12 fontsize14 text-danger">
						<b>วันหมดอายุ : </b>{{ \App\Helpers\GlobalHelper::displayDateFormatTh($data['exchange_info']['reward_expired']) }} เวลา {{ date('H:i:s', strtotime(($data['exchange_info']['reward_expired'])))}} น.
					</div>
				</div>
			</div>
			<div class="modal-footer border-0">
				<div class="col-12 text-center mb-3">
					<button type="button" class="btn-close-modal btn box-shadow-gray-hover rounded-pill fontsize18 px-5 bg-dark-gray-hover border-0 text-white" data-dismiss="modal">ปิดหน้าต่าง</button>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	$('.btn-close-modal').click(function() {
		location.reload();
	})
</script>
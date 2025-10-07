<div class="modal fade" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content bg-transparent border-0">
			<div class="modal-body">
				<div class="row text-center justify-content-center mt-3">
					<div class="col-12 fontsize20"></div>		
					@if((new \Jenssegers\Agent\Agent())->isDesktop())		
					<img src="{{ url('public/assets/images/join-us/'.$data['careers_detail']) }}" width="800px">
					@else
					<img src="{{ url('public/assets/images/join-us/'.$data['careers_detail_mobile']) }}" class="img-fluid">
					@endif
				</div>
			</div>
			<div class="modal-footer border-0">
				<div class="col-12 text-center mb-3">
					<button type="button" class="btn-close-modal btn box-shadow-gray-hover rounded-pill fontsize14 px-4 bg-dark-gray-hover border-0 text-white" data-dismiss="modal">ปิดหน้าต่าง</button>
				</div>
			</div>
		</div>
	</div>
</div>
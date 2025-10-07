<div class="modal fade" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-color-gd text-white">
				<h5 class="modal-title">{{ __('main.text_notification') }}</h5>
			</div>
			<div class="modal-body">
				<div class="row text-center justify-content-center mt-3 mx-3">
					<div class="col-12 fontsize20">{{ $data['request']['message'] }}</div>
					@if($data['request']['notify_type']=='submit')
					<img src="{{ url('public/assets/images/mascot-car2.gif') }}" class="w-50">
					@elseif($data['request']['notify_type']=='not-found')
					<img src="{{ url('public/assets/images/mascot-sad.png') }}" style="width:30%;">
					@endif
				</div>
			</div>
			@if($data['request']['notify_type']!='submit')
			<div class="modal-footer border-0">
				<div class="col-12 text-center mb-3">
					<button type="button" class="btn-close-modal btn box-shadow-gray-hover rounded-pill fontsize14 px-4 bg-dark-gray-hover border-0 text-white" data-dismiss="modal">{{ __('main.text_close_popup') }}</button>
				</div>
			</div>
			@endif
		</div>
	</div>
</div>
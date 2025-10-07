<div class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-body">
				<div class="row text-center my-4">
					@if($data['request']['message_type'])
					<div class="col-12">
						<i class="fa-solid fa-circle-check mr-2 text-success font-size-24 mb-3"></i>
						<h4>{{ $data['request']['message'] }}</h4>
					</div>
					@else
					<div class="col-12 text-orange mt-4"><h1 class="text-orange font-size-52"><i class="fa-solid fa-circle-exclamation"></i></h1></div>
					<div class="col-12 my-3"><h5>{{ $data['request']['message'] }}</h5></div>					
					@endif

					@if(isset($data['request']['disable_button'])&&($data['request']['disable_button']!='disable_button'))
					<div class="col-12 text-center mt-2">
						<button type="button" class="btn btn-333 btn-sm px-3 btn-close-modal" data-dismiss="modal"><i class="fa-solid fa-circle-xmark mr-1"></i>ปิด</button>
					</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</div>
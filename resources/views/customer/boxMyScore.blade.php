@if((new \Jenssegers\Agent\Agent())->isDesktop())
	@if((count($data['history_point'])>0)&&$data['history_point'])
		@foreach($data['history_point'] as $item)
		<div class="col-12 mb-4">
			<ul>
				@if($item->point>0)
					<li>{{ ($item->point_balance>0)?number_format($item->point_balance):number_format($item->point) }} คะแนน หมดอายุวันที่ <span class="text-red">
						@if(app()->getLocale()=='th')
							{{ \App\Helpers\GlobalHelper::displayDateFormatTh($item->expired_datetime) }},  {{ date('H:i', strtotime($item->expired_datetime)) }} น.
						@else
							{{ date('d M Y', strtotime($item->expired_datetime)).', '.date('H:i A', strtotime($item->expired_datetime)) }}
						@endif
						</span>
						@if($item->is_main==2)
						<span class="fontsize12">(ร่วมกิจกรรมเลิฟไดร์ฟ)</span>
						@endif
					</li>
				@endif
			</ul>
		</div>
		@endforeach
		<div class="row justify-content-center my-4" style="display: grid;">{{ $data['total_all_point']->links() }}</div>
	@else
		<div class="col-12 text-center my-4"><h3>ไม่มีคะแนนที่หมดอายุ</h3></div>
	@endif
@else
	@if((count($data['history_point'])>0)&&$data['history_point'])
		@foreach($data['history_point'] as $item)
		<div class="col-12 mb-4">
			<ul>
				@if($item->point>0)
					<li>{{ ($item->point_balance>0)?number_format($item->point_balance):number_format($item->point) }} คะแนน หมดอายุวันที่ <span class="text-red">
						@if(app()->getLocale()=='th')
							{{ \App\Helpers\GlobalHelper::displayDateFormatTh($item->expired_datetime) }},  {{ date('H:i', strtotime($item->expired_datetime)) }} น.
						@else
							{{ date('d M Y', strtotime($item->expired_datetime)).', '.date('H:i A', strtotime($item->expired_datetime)) }}
						@endif
						</span>
						@if($item->is_main==2)
						<span class="fontsize12">(กิจกรรมเลิฟไดร์ฟครบรอบ 5 ปี)</span>
						@endif
					</li>
				@endif
			</ul>
		</div>
		@endforeach
		<div class="row justify-content-center my-4" style="display: grid;">{{ $data['total_all_point']->links() }}</div>
	@else
		<div class="col-12 text-center my-4"><h3>ไม่มีคะแนนที่หมดอายุ</h3></div>
	@endif
@endif




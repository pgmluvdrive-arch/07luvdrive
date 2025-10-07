@php
$col = '';
$class = '';
$col_card = '';
$col_card_gifts_4 = '';
if((new \Jenssegers\Agent\Agent())->isDesktop())
{
	if(isset($data['exchange_reward']->item_gifts)&&($data['exchange_reward']->item_gifts==1))
	{
		$col = 'col-2';
		$col_card = 'col-12';
		$col_card_gifts_4 = '';
	}
	else
	{
		$col = 'col-6';
		$class = 'bg-white rounded px-2 py-3';
		$col_card_gifts_4 = 'col';
	}
}
else
{
	if(isset($data['exchange_reward']->item_gifts)&&($data['exchange_reward']->item_gifts==1))
	{
		$col = 'col-10';
		$col_card_gifts_4 = 'col-10';
		$class = 'py-2 d-flex justify-content-center';
	}
	else
	{
		$col = 'col-10';
		$col_card_gifts_4 = 'col-4';
		$class = 'bg-white rounded py-2 d-flex justify-content-center';
	}
}
@endphp
<div class="row d-flex justify-content-center mt-5 pt-5">
    <div class="{{ $col }} pt-5">
        <div class="modal-card-selected">
            <div class="btn-close-random">
                <a href="javascript:void(0)" class="close_random fontsize20"><i class="fa-solid fa-circle-xmark fontsize22 text-white"></i></a>
            </div>
            @if(isset($data['exchange_reward'])&&$data['exchange_reward'])
				@if(isset($data['exchange_reward']->reward_exchange)&&$data['exchange_reward']->reward_exchange)
					<div class="row {{ $col_card }} {{ $class }}">
					@foreach($data['exchange_reward']->reward_exchange as $item)
						@if($item==40)
							<div class="{{ $col_card_gifts_4 }}"><img src="{{ url('public/assets/images/random/luvdrive-5-year/gift-card-1.png') }}" class="w-100"></div>
						@elseif($item==41)
							<div class="{{ $col_card_gifts_4 }}"><img src="{{ url('public/assets/images/random/luvdrive-5-year/gift-card-2.png') }}" class="w-100"></div>
						@elseif($item==42)
							<div class="{{ $col_card_gifts_4 }}"><img src="{{ url('public/assets/images/random/luvdrive-5-year/gift-card-3.png') }}" class="w-100"></div>
						@elseif($item==43)
							<div class="{{ $col_card_gifts_4 }}"><img src="{{ url('public/assets/images/random/luvdrive-5-year/gift-card-4.png') }}" class="w-100"></div>
						@endif
					@endforeach
					</div>
				@endif
			@endif
        </div>
    </div>        
</div>
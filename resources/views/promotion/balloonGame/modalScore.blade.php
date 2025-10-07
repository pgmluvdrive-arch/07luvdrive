<div class="row justify-content-around pt-5 mt-5">
    <div class="col-12 col-md-8 col-xl-3 modal-bg-score text-center">
        <div class="py-5">
            @if(isset($data['total_point'])&&($data['total_point']>=0))
                @if($data['total_point']>=130)
                <img src="{{ url('public/assets/images/random/balloon-game/modal-star-3.png') }}" class="w-60 w-md-45 w-xl-40 pt-5 mt-4">
                @elseif($data['total_point']>=100)
                <img src="{{ url('public/assets/images/random/balloon-game/modal-star-2.png') }}" class="w-60 w-md-45 w-xl-40 pt-5 mt-4">
                @elseif($data['total_point']>=70)
                <img src="{{ url('public/assets/images/random/balloon-game/modal-star-1-5.png') }}" class="w-60 w-md-45 w-xl-40 pt-5 mt-4">
                @else
                <img src="{{ url('public/assets/images/random/balloon-game/modal-star-1.png') }}" class="w-60 w-md-45 w-xl-40 pt-5 mt-4">
                @endif
                <div class="my-md-5 my-lg-4"><h1 class="font-score">{{ (isset($data['total_point'])&&$data['total_point'])?$data['total_point']:0 }}</h1></div>
            @endif
            <div class="col-12 mt-4"><a href="javascript:void(0)" class="btn btn-close-score">ok</a></div>
        </div>
    </div> 
</div>
<div class="row justify-content-around pt-5 mt-5">
    <div class="col-12 col-md-8 col-xl-3 modal-bg-leaderboard text-center">
        <div class="row py-5 justify-content-center px-5">
            
            <table class="table table-borderless tb-leaderboard margin-top-15 px-3" cellpadding="0" cellspacing="0">
                <tbody>
                    @if(isset($data['leaderboard'])&&$data['leaderboard'])
                        @php
                            $row = 1;
                            $total_leader = count($data['leaderboard']);
                        @endphp
                        @foreach($data['leaderboard'] as $item)
                            @php
                            $order_img = '';
                            $td_background = 'td-background';
                            if(isset(session('customer')->id_customer)&&session('customer')->id_customer)
                            {
                                if(session('customer')->id_customer==$item['info']['id_customer'])
                                {
                                    $td_background = 'bg-light';
                                    $order_img = url('public/assets/images/random/balloon-game/balloon-point.png');
                                }
                                else
                                    $td_background = 'td-background';
                            }

                            if($row==1)
                            {
                                $tb_leaderboard_border_top = 'tb-leaderboard-border-top';
                                $tb_leaderboard_border_top_left_radius = 'tb-leaderboard-border-top-left-radius';
                                $tb_leaderboard_border_top_right_radius = 'tb-leaderboard-border-top-right-radius';
                                $tb_leaderboard_border_right = 'tb-leaderboard-border-right';
                                $tb_leaderboard_border_left = 'tb-leaderboard-border-left';
                                $tb_leaderboard_border_right = 'tb-leaderboard-border-right';
                                $tb_leaderboard_border_bottom = 'tb-leaderboard-border-bottom';
                                $td_padding_left = 'td-padding-left';
                                $td_padding_right = 'td-padding-right';
                                $td_padding_top = 'td-padding-top';
                                $td_padding_bottom = 'td-padding-bottom';
                                $order_img = url('public/assets/images/random/balloon-game/no1.png');
                            }
                            elseif($row==$total_leader)
                            {
                                $tb_leaderboard_border_top = 'tb-leaderboard-border-bottom';
                                $tb_leaderboard_border_top_left_radius = 'tb-leaderboard-border-bottom-left-radius';
                                $tb_leaderboard_border_top_right_radius = 'tb-leaderboard-border-bottom-right-radius';
                                $tb_leaderboard_border_left = 'tb-leaderboard-border-left';
                                $tb_leaderboard_border_right = 'tb-leaderboard-border-right';
                                $tb_leaderboard_border_bottom = 'tb-leaderboard-border-bottom';
                                $td_padding_left = 'td-padding-left';
                                $td_padding_right = 'td-padding-right';
                                $td_padding_top = 'td-padding-top';
                                $td_padding_bottom = 'td-padding-bottom';
                            }
                            else
                            {
                                $tb_leaderboard_border_top = '';
                                $tb_leaderboard_border_top_left_radius = '';
                                $tb_leaderboard_border_top_right_radius = '';
                                $tb_leaderboard_border_left = 'tb-leaderboard-border-left';
                                $tb_leaderboard_border_right = 'tb-leaderboard-border-right';
                                $tb_leaderboard_border_bottom = 'tb-leaderboard-border-bottom';
                                $td_padding_left = 'td-padding-left';
                                $td_padding_right = 'td-padding-right';
                                $td_padding_top = 'td-padding-top';
                                $td_padding_bottom = 'td-padding-bottom';

                                if($row==2)
                                    $order_img = url('public/assets/images/random/balloon-game/no2.png');
                                else
                                if($row==3)
                                    $order_img = url('public/assets/images/random/balloon-game/no3.png');
                            }
                            @endphp
                            <tr class="bg-f0582b">
                                <td class="p-0">
                                    <div class="col-12 {{ $td_background }} {{ $tb_leaderboard_border_top }} {{ $tb_leaderboard_border_top_left_radius }} {{ $tb_leaderboard_border_top_right_radius }} {{ $tb_leaderboard_border_top_right_radius }} {{ $tb_leaderboard_border_left }} {{ $tb_leaderboard_border_bottom }} {{ $tb_leaderboard_border_right }} {{ $td_padding_right }} {{ $td_padding_top }} {{ $td_padding_bottom }}">
                                        <div class="row no-gutters">
                                            <div class="col-8 {{ $td_background }} text-leaderboard">
                                                @if($order_img)
                                                    <img src="{{ $order_img }}" width="20px">
                                                @endif
                                                {{ (isset($item['info']['name'])&&$item['info']['name'])?$item['info']['name']:'' }} {{ (isset($item['info']['lastname'])&&$item['info']['lastname'])?$item['info']['lastname']:'' }}
                                            </div>
                                            <div class="col-4 text-right {{ $td_background }}">{{ number_format($item['point']) }}</div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @php
                                $row++;
                            @endphp
                        @endforeach
                    @else
                        <tr class="bg-transparent">
                            <td class="text-center text-white"><h2 class="mt-4 mb-5">ไม่พบข้อมูล</h2></td>
                        </tr>
                    @endif
                    <tr class="bg-transparent">
                        <td class="p-0 text-center border-0"><a href="javascript:void(0)" class="btn btn-close-leaderboard mt-4">ok</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> 
</div>

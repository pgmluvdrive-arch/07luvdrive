$(function(){
  var csrf = $('meta[name="csrf-token"]').attr('content');
	const items = ['1', '2', '3', '4', '5', '6', '7', '8'];
	const reward500 = 'mascot';
	const reward1000 = 'logo';
	let _reward = 300;
	const doors = $('.spin-window');

	$('#spinner').on('click', () => spin());
	$('#reseter').on('click', () => init());

	const shuffle = (arr) => {
		let l = arr.length, i;
		while (l) {
			i = Math.floor(Math.random() * l--);
			[arr[l], arr[i]] = [arr[i], arr[l]];
		}

		return arr;
	}

	const createReward = () => {
		$.ajax({
            type: 'post',
            url: baseUrl+'/promotion/code-success/'+lang,
            data: {'_token': csrf},
            cache: false,
            /*beforeSend: function(){
              $('.box-loading-random').show().html('<div class="text-center"><span  class="spinner-border text-white" role="status" style="width: 3rem; height: 3rem;"></span><h3 class="mt-2 text-white">กรุณารอสักครู่</h3></div>');
            },*/
            success: function(res){
            	//$('.box-loading-random').hide().empty();

            	if(res.promotion.is_exchange==0)
              	notify_message(res.promotion.message, 'not-found');
            	else
            	{
            		fc_success(parseInt(res.promotion.data_code.reward_amount));

            		setTimeout( function () { 
	              	var html_promotion = '<img src="'+baseUrl+'/public/assets/images/random/11-11-spin-game/reward-'+res.promotion.data_code.reward_amount+'.png">'; 
	              		html_promotion += '<div class="btn-close-random">';
	              		html_promotion += '<a href="javascript:void(0)" class="close_random" title="ปิด/close"><i class="fa-solid fa-circle-xmark fontsize28 text-white"></i></a>';
	                	html_promotion += '</div>';

			         	$('.show-random-code').addClass('search-fade col-12 d-flex justify-content-center pt-5');
			          	$('.search-fade').show();
			      		$('.show-random-code').html(html_promotion).fadeIn('100');

			          	$('.btn-close-random').click(function(){
			            	$('.show-random-code').removeClass('search-fade');
			            	$('.search-fade').hide();
			            	$('.show-random-code').empty();
			          	});
	            }, 3000);
              	}
            }
       	});
       	
		/*
		// jackpot 
		let data = [1000, 1000];
		// second jackpot
		for (let i = 0; i < 10; i++) {
			data.push(500);
		}
		// normal
		for (let i = 0; i < 50; i++) {
			data.push(300);
		}

		return shuffle(data);*/
	}

	const init = (firstInit = true, speed = 1, jackpot = 300) => {
		let round = 0;
		for (const door of doors) {
			let icon = [...items]
			round++;
			if (firstInit) {
				door.dataset.spinned = '0';
				setTimeout(() => $('#rewardImg').attr('src', ''), 500);
			}
			else if (door.dataset.spinned === '1')
				return false;

			const boxes = door.querySelector('.boxes');
			const boxesClone = boxes.cloneNode(false);
			// list of items
			if (round % 2 == 0)
				icon.push('mascot');
			else
				icon.push(reward1000);
			const pool = ['logo'];

			if (!firstInit) {
				for(let i = 0; i < 3; i++) {
					pool.push(...shuffle(icon));
				}

				// check jackpot
				if (jackpot === 1000) {
					pool.push('logo');
					$('#rewardImg').attr('src', `${baseUrl}/public/assets/images/random/11-11-spin-game/icon-logo.png`);
				} else if (jackpot === 500) {
					pool.push('mascot');
					$('#rewardImg').attr('src', `${baseUrl}/public/assets/images/random/11-11-spin-game/icon-mascot.png`);
				} else {
					$('#rewardImg').attr('src', `${baseUrl}/public/assets/images/random/11-11-spin-game/reward-300.png`);
				}

				boxesClone.addEventListener(
					'transitionstart',
					function () {
						door.dataset.spinned = '1';
						this.querySelectorAll('.box').forEach((box) => {
							box.style.filter = 'blur(1px)';
						});
					},{ once: true }
				);

				boxesClone.addEventListener(
					'transitionend',
					function () {
						this.querySelectorAll('.box').forEach((box, index) => {
							box.style.filter = 'blur(0)';
							if (index > 0) this.removeChild(box);
						});
					},{ once: true }
				);
			}

			for (let i = pool.length - 1; i >= 0; i--) {
				// create div spin
				const box = document.createElement('div');
				box.classList.add('box');
				box.style.width = door.clientWidth + 'px';
				box.style.height = door.clientHeight + 'px';
				// create image
				const img = document.createElement('img');
				img.src = `${baseUrl}/public/assets/images/random/11-11-spin-game/icon-${pool[i]}.png`; //path image
				//console.log(parseInt(door.clientWidth));
				if (parseInt(door.clientWidth) < 100)
					img.style.width = 'inherit';
				box.appendChild(img);
				boxesClone.appendChild(box);
			}
			boxesClone.style.transitionDuration = `${speed > 0 ? speed : 1}s`;
			boxesClone.style.transform = `translateY(-${door.clientHeight * (pool.length - 1)}px)`;
			door.replaceChild(boxesClone, boxes);
		}
		return true;
	}

	const fc_success = (amount) => {
		_reward = amount;
	}

	const spin = async () => {
		if($('#id_customer').val())
    {
			if($('#is_exchange').val()==1)
			{
				const reward = await createReward();
				const speedShow = 2.5;
				
				await setTimeout(async function() { 
					let re = await init(false, speedShow, parseInt(_reward));

					for (const door of doors) {
						const boxes = door.querySelector('.boxes');
						const speed = parseInt(boxes.style.transitionDuration);
						boxes.style.transform = 'translateY(0)';
						await new Promise((resolve) => setTimeout(resolve, speed * 100));
					}
				}, 500);
			}
			else
				notify_message('ขออภัยค่ะ ท่านได้เล่นครบตามจำนวนแล้วค่ะ', 'not-found');
		}
		else
			notify_message('ขออภัยค่ะ กรุณาเข้าสู่ระบบก่อนเล่นนะคะ', 'not-found');
		
		/*if (re) {
			setTimeout(() => $('#rewardModal').modal('show'), (speedShow * 1000) + 500); // show modal
		}*/
	}

	init();
});
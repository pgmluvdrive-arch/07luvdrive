import { Utils } from './Utils.js';

export class Game extends Utils {
	constructor() {
		super();
		this.timeOut = false;
		this.sum = 0;
		this.ball = 0;
		this.bonusBall = 0;
		this.csrf = $('meta[name="csrf-token"]').attr('content');
	}

	addEventHooks(score, balloon, sound) {
		score.init();
		// init size height board, size balloon, size game
		document.documentElement.style.setProperty('--board-height', $('#bgBoard').height() + 'px');
		document.documentElement.style.setProperty('--game-width', ($('#bgBoard').width() - 50) + 'px');
		document.documentElement.style.setProperty('--game-height', ($('#bgBoard').height() - 60) + 'px');
		document.documentElement.style.setProperty('--balloon-size', ($('#bgBoard').width() / 5.3) + 'px');
		
		$('.btn-detail-game').click((e) => {
			$.ajax({
			    type: 'post',
			    url: baseUrl+'/promotion/detail-game/'+lang,
			    data: {'_token': this.csrf},
			    success: function(res){
			      	$('#modal-data').html( res );
			      	$('#modal-data .modal').modal();
			      	$('.overlay').hide();
			    }
			});
		});

		$('.btn-gift').click((e) => {
			$.ajax({
			    type: 'post',
			    url: baseUrl+'/promotion/modal-exchange-reward/'+lang,
			    data: {'_token': this.csrf},
			    success: function(res){
			      	$('#modal-data').html( res );
			      	$('#modal-data .modal').modal();
			      	$('.overlay').hide();
			    }
			});
		});

		$('.btn.play').click((e) => {
			if($('#id_customer').val())
			{		
				var dont_play = $('#dont_play').val();
				$.ajax({
				    type: 'post',
				    url: baseUrl+'/promotion/check-play-game/'+lang,
				    data: {'_token': this.csrf},
				    success: function(res){
				    	if(res.dont_play==1)
				    	{
				    		$('#dont_play').val(1);
				      		notify_message('ขออภัยค่ะ วันนี้เล่นครบแล้ว พรุ่งนี้มาเล่นใหม่นะคะ', 'not-found');
				    	}
				    }
				});
				
				if(dont_play==0)
				{
					$('.btn.play').addClass('disabled');
					$('.btn.play').prop("disabled", true);
					$('.balloon-game-bg').css('touch-action', 'none');
					this.countTime($('#timeStart').text()); // get id="timeStart" 30 seconds
					let point = this.pointBallloon(); // create point balloon
					//console.log(point);
					//console.log("num bonus = " + this.bonusBall);
					this.releaseLoop(balloon, point); // release balloon
				}
			}
			else
				notify_message('ขออภัยค่ะ กรุณาเข้าสู่ระบบค่ะ', 'not-found');
		});
		

		$('.btn.speacker').click((e) => {
			sound.state = !sound.state;
			if (sound.state) {
				$('#speackerIcon').attr('src', baseUrl+'/public/assets/images/random/balloon-game/icon-speacker.png');
			} else {
				$('#speackerIcon').attr('src', baseUrl+'/public/assets/images/random/balloon-game/icon-speacker-mute.png');
			}
		});

		$('.btn-leaderboard').click((e) => {
			$.ajax({
				type: 'post',
				url: baseUrl+'/promotion/leader-board/'+lang,
				data: {'_token': this.csrf, total_point: $('.points.display').text()},
				beforeSend: function(){
	              	$('.box-loading-random').show().html('<div class="text-center"><span  class="spinner-border text-white" role="status" style="width: 3rem; height: 3rem;"></span><h3 class="mt-2 text-white">กรุณารอสักครู่</h3></div>');
	            },
				success: function(res){
					$('.box-loading-random').hide().empty();
				  	$('.show-random-code').addClass('search-fade');
		            $('.search-fade').show();
		            $('.show-random-code').html(res).fadeIn('100');

		            $('.btn-close-leaderboard').click(function(){
			            $('.show-random-code').removeClass('search-fade');
			            $('.search-fade').hide();
			            $('.show-random-code').empty();
		            });
				}
			});
		});
	}

	pointBallloon() {
		let point = [],
			new_point = [];

		for (let i = 0; i < 180; i++) {
			point.push(1);
		}
		for (let i = 0; i < 60; i++) {
			point.push(3);
		}
		for (let i = 0; i < 20; i++) {
			point.push(5);
		}

		//bonue
		for (let i = 0; i < 5; i++) {
			point.push(10);
		}

		this.shuffle(point);
		for (let i = 0; i < 200; i++) {
			new_point.push(point[i]);
		}

		//point.push(3);
		//point.push(5);
		/*let bonus = [10, 15, 20];
		this.shuffle(bonus);
		let addBonus = this.getRandomNumber(0, 1); // add bonus 0 - 2
		this.bonusBall = addBonus;
		for (let i = 0; i < addBonus; i++) {
				point.push(bonus[i]);
		}*/
		//console.log(new_point);
		return new_point;
	}

	countTime(setTime) {
		let countTime = setTime;
		const timeDisplay = setInterval(() => {
			countTime--;
			this.$('.time.display').textContent = countTime;
		}, 1000);

		setTimeout(() => {
			clearInterval(timeDisplay);
			$('.balloon-game-bg').css('touch-action', 'unset');
			this.$('.board').innerHTML = '';
			this.timeOut = true;
			//console.log("sum point = " + this.sum);
			//console.log("sum balloon = " + this.ball);

			// show modal when timeover
			$.ajax({
				type: 'post',
				url: baseUrl+'/promotion/show-score/'+lang,
				data: {'_token': this.csrf, total_point: $('.points.display').text()},
				beforeSend: function(){
	              	$('.box-loading-random').show().html('<div class="text-center"><span  class="spinner-border text-white" role="status" style="width: 3rem; height: 3rem;"></span><h3 class="mt-2 text-white">กรุณารอสักครู่</h3></div>');
	            },
				success: function(res){
					$('.box-loading-random').hide().empty();
				  	$('.show-random-code').addClass('search-fade');
		            $('.search-fade').show();
		            $('.show-random-code').html(res).fadeIn('100');

		            $('.btn-close-score').click(function(){
			            $('.show-random-code').removeClass('search-fade');
			            $('.search-fade').hide();
			            $('.show-random-code').empty();

			            location.reload();
		            });
				}
			});

		}, setTime * 1000);
	}

	showModal() {
		let point = $('.points.display').text();
		let receivePoint = (point <= 49) ? "200" : "300";
		receivePoint = (point >= 91 && point <= 100) ? "400" : receivePoint;
		receivePoint = (point > 100) ? "1,000" : receivePoint;
		let star = (point <= 49) ? "1" : "1-5";
		star = (point >= 91 && point <= 100) ? "2" : star;
		star = (point > 100) ? "3" : star;
		$('#modalTimeover').modal('show');
		$('#totalPoint').text(receivePoint);
		$('#starPoint').attr('src', baseUrl+'/public/assets/images/random/balloon-game/modal-star-${star}.png');
		$('input[name="balloon"]').val($('.points.display').text());
		$('input[name="points"]').val(receivePoint);
	}

	shuffle(array) {
		let currentIndex = array.length,  randomIndex;

		while (currentIndex != 0) {
			randomIndex = Math.floor(Math.random() * currentIndex);
			currentIndex--;

			[array[currentIndex], array[randomIndex]] = [array[randomIndex], array[currentIndex]];
		}
	  
		return array;
	}

	releaseLoop(balloon, point) {
		if (this.timeOut) return;

		let t = this.getRandomNumber(-180, -100); // shuffle position release
		let position = [0, t, t + 40, t + 100, ($('#board').width()/2) - 80];
		
		this.shuffle(position);

		let newPoint = point.slice(); // copy point
		this.shuffle(newPoint); // shuffle new point
		let ran_dom = this.getRandomNumber(1, 2); // release balloon 1 - 3
		// change point balloon
		newPoint[0] = (ran_dom == 1) ? 1 : point[0];
		if (ran_dom == 2 && (point[0] + point[1] > 5)) {
			newPoint[0] = 1;
			newPoint[1] = 1;
		} else if (ran_dom == 3 && (point[0] + point[1] + point[2] > 8)) {
			for (let index = 0; index < ran_dom - 2; index++) {
				if (point[index] > 1)
					newPoint[index] = 1;
			}
		}
		for (let i = 0; i < ran_dom; i++) {
			balloon.cloneOne(position[i], newPoint[i], this.bonusBall);
			/*if (newPoint[i] > 5 && this.bonusBall > 0) {
				this.bonusBall -= 1;
				//point.pop();
				console.log(point);
			}*/
			this.sum += newPoint[i];
			this.ball += 1;
		}

		// release delay 0.3 - 0.6s
		const duration = this.getRandomNumber(4, 7) * 100;
		setTimeout(() => {
			this.releaseLoop(balloon, point);
		}, duration);
	}
}
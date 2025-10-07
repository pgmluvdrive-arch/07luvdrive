import { Utils } from './Utils.js';

export class Balloon extends Utils {
	constructor(score, sound) {
		super();
		this.score = score;
		this.sound = sound;
		this.event = this.getEvents();
		this.boardHeight = $('#bgBoard').height();
	}

	cloneOne(startPosition, point, countBonusBall) {
		// set name && point
		let name = point;
		if (countBonusBall > 0 && point > 5)
			name = 'JackPot';
		
		// clone balloon
		this.clone = this.$('.balloon').cloneNode(true); 
		this.clone.id = Math.round(Math.random() * 100000);
		this.clone.firstElementChild.style.animationPlayState = 'paused';

		// add event
		this.handleClickEvent();
		this.setPoints(point);
		this.setPosition(startPosition, point); 
		this.handleAnimateEvents();

		// add balloon
		this.$('.board').appendChild(this.clone);
	}

	// click balloon add points
	handleClickEvent() {
		this.popped = false;
		this.clone.firstElementChild.addEventListener(this.event.click, (e) => {
			if (!this.popped) {
				const clone = e.target;
				clone.style.animationPlayState = 'running';
				clone.parentNode.style.animationPlayState = 'paused';
				this.score.points += Number(clone.parentNode.dataset.points);
				this.$('.points.display').textContent = this.score.points;
				this.sound.init('pop.mp3');
				this.popped = true;
			}
			this.popped = false;
		});
	}

	// set point balloon
	setPoints(points) {
		this.clone.setAttribute('data-points', points);
	}

	// set position release balloon
	setPosition(start, ponit) {
		let endStart = (start - 150 <= -180) ? -180 : start - 150;
		let endEnd = (start + 150 >= ($('#board').width()/2) - 80) ? ($('#board').width()/2) - 80 : start + 150;

		const endPosX = `${this.getRandomNumber(-180, 100)}px`;
		this.clone.style.setProperty('--end-pos-x', endPosX);

		const startPosX = `${start}px`;
		this.clone.style.setProperty('--start-pos-x', startPosX);
		// speed 4.0 - 4.9s
		let speed = `3.${this.getRandomNumber(0, 8)}s`;
		if (ponit > 5)
			speed = `2.${this.getRandomNumber(0, 2)}s`; // speed 3.0 - 3.3s
		this.clone.style.setProperty('--speed', speed);
		
		const ballStart = `${this.getRandomNumber(this.boardHeight, this.boardHeight + 100)}px`;
		this.clone.style.setProperty('--balloon-start', ballStart);

		this.clone.style.display = 'initial';
		this.clone.style.animationPlayState = 'running';
	}

	// clear balloon when click
	handleAnimateEvents() {
		this.clone.firstElementChild.addEventListener(this.event.animate, (e) => {
			this.$('.board').removeChild(e.target.parentNode);
		});
	}

	getEvents() {
		const docElem = document.documentElement;
		return {
			click: 'ontouchstart' in docElem ? 'touchstart' : 'click',
			animate: 'onanimationend' in docElem ? 'animationend' : 'webkitAnimationEnd'
		}
	}
}
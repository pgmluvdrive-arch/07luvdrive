<div class="modal" tabindex="-1">
	<div class="modal-dialog">
  	<div class="modal-content" style="background-color: transparent!important;border: none!important;margin-top: 35%!important;">
    	<div class="modal-body">
      	<div class="col-12 d-flex justify-content-center">
        	<div class="card-container flipped">
				  	<div class="card">
				    	<div class="front" style="background-image: url(/public/assets/images/hbd/hbd-card-back.png);background-size: cover;"></div>
				    	<div class="back" style="background-image: url(/public/assets/images/hbd/hbd-card-front.png);background-size: cover;"></div>
				  	</div>
			    </div>
		    </div>
        <div class="col-md-12 col-10 d-flex justify-content-center">
          <button type="button" class="close text-white fontsize36 fontsize-sm-18 mt-md-0 mt-3 font-weight-normal float-left" data-dismiss="modal" aria-label="Close" style="transform: rotate(11deg);">
              <i class="fa-regular fa-circle-xmark mr-1"></i>Close
          </button>
        </div>
    	</div>
  	</div>
  </div>
</div>


<style>
.card-container,
.card,
.front,
.back {
  height: 47vmin;
  width: 31vmin;
}

.card-container {
  margin: 5vmin 5vmin 2vmin 5vmin;
  position: relative;
  perspective: 130	vmin;
  perspective-origin: bottom;
  -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
}
.card-container:hover .card {
  box-shadow: 1vmin 5vmin 4vmin rgba(0, 0, 0, 0.15), 0.5vmin 4vmin 3vmin rgba(0, 0, 0, 0.1);
  transform: rotateX(10deg) rotateZ(12deg) translateZ(10vmin) rotateY(0deg) rotateX(-20deg);
}
.card-container.flipped:hover .card {
  box-shadow: -1vmin 5vmin 4vmin rgba(0, 0, 0, 0.15), -0.5vmin 4vmin 3vmin rgba(0, 0, 0, 0.1);
  transform: rotateX(10deg) rotateZ(12deg) rotateY(180deg) translateZ(-10vmin) rotateX(20deg);
}
.card-container.flipped .card {
  box-shadow: -1vmin 1vmin 2vmin rgba(0, 0, 0, 0.19), -1vmin 1vmin 0.5vmin rgba(0, 0, 0, 0.23);
  transform: rotateX(10deg) rotateZ(12deg) rotateY(180deg);
}
.card-container .card {
  	background: #fff8e6;
  	border-radius: 2vmin;
  	box-shadow: 1vmin 1vmin 2vmin rgba(0, 0, 0, 0.19), 1vmin 1vmin 0.5vmin rgba(0, 0, 0, 0.23);
  	cursor: pointer;
  	position: relative;
  	transition: transform 0.35s ease-out, box-shadow 0.35s ease-out;
  	transform: rotateX(10deg) rotateZ(12deg) rotateY(0deg);
  	transform-style: preserve-3d;
  	user-select: none;
}
.card-container .card .front,
.card-container .card .back {
  -webkit-backface-visibility: hidden;
  backface-visibility: hidden;
  position: absolute;
  top: 0;
  left: 0;
}
.card-container .card .front {
  z-index: 2;
  transform: rotateY(0deg);
}
.card-container .card .back {
  transform: rotateY(180deg);
}

@media (max-width: 720px) {
  .card-container, .card, .front, .back {
      height: 373px;
      width: 245px;
  }
}
</style>

<script>
function randomInRange(min, max) {
  return Math.random() * (max - min) + min;
}
$('.card-container').click(function() {
  $(this).toggleClass('flipped');
});
</script>

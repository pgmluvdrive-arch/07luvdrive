$(function(){
	$(".content-slide").owlCarousel({
	    autoplay: true,
	    loop: true,
	    margin: 25,
	    touchDrag: true,
	    mouseDrag: true,
	    items: 3,
	    nav: false,
	    dots: true,
	    autoplayTimeout: 3000,
	    autoplaySpeed: 500,
	    navText: ["<i class='fa-solid fa-circle-chevron-left'></i>", "<i class='fa-solid fa-circle-chevron-right'></i>"],
	    responsive: {
	      0: {
	        items: 1
	      },
	      480: {
	        items: 1
	      },
	      600: {
	        items: 2
	      },
	      1000: {
	        items: 3
	      },
	      1200: {
	        items: 3
	      }
	    }
	});
});
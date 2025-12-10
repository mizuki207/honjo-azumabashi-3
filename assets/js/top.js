/*$(document).ready(function() {
	if($.cookie("access") == undefined) {
		$.cookie("access","onece");
		loading();
 	} else {
		loading();
  }
});


$(function() {
	$(".load_c").on("click", function() {
		$(".load_all").fadeOut(300);
	});
});*/
$(document).ready(function() {
	$('.main').on('inview', function(event, isInView) {
		if (isInView) {
			$(this).stop().addClass('main_on');
		}
	});
});
/*function loading(){
	$('.load_wrap').on('inview', function(event, isInView) {
		if (isInView) {
			$('.load_l').delay(0).queue(function() {
				$(this).stop().addClass('load_l_on').dequeue();
			});
			
			

			$('.load_all').delay(1000).queue(function() {
				$(this).stop().addClass('load_all_on').dequeue();
			});
		} else {
			$('.main').addClass('main_on');
			
		}
	});
}*/
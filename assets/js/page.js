/*各ページ個別のjs*/
$(function(){
	var pagename='';
	pagename = $('body').attr('id');
	
	switch(pagename){
		case 'location':
			
			$('.loc_tab li').click(function() {
				var index = $('.loc_tab li').index(this);
				$('.loc_cont li').css('display','none');
				$('.loc_cont li').eq(index).css('display','block');

				$('.loc_tab li').removeClass('tab_current');
				$(this).addClass('tab_current')
			});
			
			var windowWidth = $(window).width();
			var windowSm = 768;
			if (windowWidth <= windowSm) {
				var mySwiper = new Swiper ('.swiper-container', {
					 effect: "slide",
  					loop: true,
					 centeredSlides: true,
  paginationClickable: true,
					pagination: '.swiper-pagination',
					nextButton: '.swiper-button-next',
				    prevButton: '.swiper-button-prev',

				});
			}
			
			
		break;
			
		default:
	}
});



//ページトップへのスクロール

$(function () {
  $('#pagetop').click(function () {
    $('html,body').animate(
      {
        scrollTop: 0,
      },
      '300'
    );
  });
  //ページトップの出現
  $('#pagetop').hide();
  $(window).scroll(function () {
    if ($(window).scrollTop() > 0) {
      $('#pagetop').fadeIn('slow');
    } else {
      $('#pagetop').fadeOut('slow');
    }
  });
});

// ページ内リンク
$(document).ready(function () {
  $('a[href^=#]').click(function () {
    var speed = 400;
    var href = $(this).attr('href');
    var target = $(href == '#' || href == '' ? 'html' : href);
    var position = target.offset().top;
    $($.support.safari ? 'body' : 'html').animate(
      { scrollTop: position },
      speed,
      'swing'
    );

    /*var sp_nav = $('.sp_menu');
		var nav =$('header');
		nav.toggleClass('active');
		sp_nav.toggleClass('active');*/

    return false;
  });
});

// //*ページ内リンク
// $(function () {
//   $('a[href^="#"]').click(function () {
//     var speed = 500;
//     var href = $(this).attr('href');
//     var target = $(href == '#' || href == '' ? 'html' : href);
//     var position = target.offset().top;
//     $('html, body').animate({ scrollTop: position }, speed, 'swing');
//     return false;
//   });
// });

// スクロールアニメーション

$(document).ready(function () {
  $('.m_left').on('inview', function (event, isInView) {
    if (isInView) {
      $(this).stop().addClass('m_left_on');
    }
  });
  $('.m_right').on('inview', function (event, isInView) {
    if (isInView) {
      $(this).stop().addClass('m_right_on');
    }
  });
  $('.m_op').on('inview', function (event, isInView) {
    if (isInView) {
      $(this).stop().addClass('m_op_on');
    }
  });
  $('.m_down').on('inview', function (event, isInView) {
    if (isInView) {
      $(this).stop().addClass('m_down_on');
    }
  });
  $('.m_up').on('inview', function (event, isInView) {
    if (isInView) {
      $(this).stop().addClass('m_up_on');
    }
  });

  /*$('#top_main').on('inview', function(isInView) {		
		if (isInView) {
             $('header .header_a-link').stop().removeClass('act');
             $('header .header_a-access').stop().removeClass('act');
             $('header .header_a-about').stop().removeClass('act');
            }
	});
	$('#about').on('inview', function(isInView) {		
		if (isInView) {
             $('header .header_a-link').stop().removeClass('act');
             $('header .header_a-access').stop().removeClass('act');
             $('header .header_a-about').stop().addClass('act');

            } else {
              $('header .header_a-about').stop().removeClass('act');
            }
	});
	$('#access').on('inview', function(event,isInView) {		
		if (isInView) {
             $('header .header_a-about').stop().removeClass('act');
             $('header .header_a-link').stop().removeClass('act');
             $('header .header_a-access').stop().addClass('act');

            } else {
              $('header .header_a-access').stop().removeClass('act');
            }
	});
	$('#link').on('inview', function(event,isInView) {		
		if (isInView) {
             $('header .header_a-about').stop().removeClass('act');
             $('header .header_a-access').stop().removeClass('act');
             $('header .header_a-link').stop().addClass('act');

            } else {
              $('header .header_a-link').stop().removeClass('act');
            }
	});*/
});

$(function () {
  $('.sp_menu').on('click', function () {
    $('nav').toggleClass('active');
    $('.sp_menu').toggleClass('active');
  });

  $('.nav_a').on('click', function () {
    $('nav').removeClass('active');
    $('.sp_menu').removeClass('active');
  });
});

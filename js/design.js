$(function() {

    window.onload = function() {
        // 모바일 화면 크기 확인 (예: 768px 이하를 모바일로 간주)
        if (window.innerWidth <= 600) {
            const header = document.getElementById("header");
            if (header) {
                document.body.style.paddingTop = `${header.offsetHeight}px`;
            }
        }
    };

		/*common*/
		$windowWid = window.innerWidth;

		wow = new WOW(
			{
				animateClass: 'animated',
				offset: 150
			}
		);
		wow.init();
		/*//common*/

        /**병원미리보기 이미지 */
        var $photo = $("#photo");
        var $galleryLists = $("#gallerys > li > a");
    
        $galleryLists.on("click", function (event) {
            event.preventDefault(); // 링크 이동 방지
    
            var newSrc = $(this).attr("href");
    
            // 기존 이미지 크기 저장
            var originalWidth = $photo.width();
            var originalHeight = $photo.height();
    
            $photo.attr("src", newSrc).css({
                width: originalWidth,
                height: originalHeight
            });
        });
        /**병원미리보기 이미지 */

		/*ie - img size*/
		$('img').not('.saeng_popup_wrap img').each(function(){
			if($(this).width()>1200){
				$(this).width('inherit');
			}else{
				$(this).width('auto');
			}
		});
		/*//ie - img size*/

		/*gnb - PC*/
		$('#header').mouseenter(function(){
			if($windowWid > 900 && $(this).hasClass('depth_active')){
				$('.main_menu .depth2').stop().slideDown(100);
				$('.gnb_bar').stop().slideDown(100);
			}
		});

		$('#header').mouseleave(function(){
			if($windowWid > 900 && $(this).hasClass('depth_active')){
				$('.main_menu .depth2').stop().slideUp(100);
				$('.gnb_bar').stop().slideUp(100);
			}
		});
		/*//gnb - PC*/



		/*gnb - mobile*/
		/*gnb open*/
		$('.gnb_open').click(function(e){
			e.preventDefault();
			gnbOpen();
			$('#blank_layer').click(function(){
				$('.gnb_close').trigger('click');
			});
		});
		$('.gnb_close').click(function(e){
			e.preventDefault();
			gnbClose();
		});

		function gnbOpen(){
			$('body').addClass('no_scroll');
			$('#blank_layer').show();
			$('#gnb').stop().animate({'right':0},250);
		};
		function gnbClose(){
			$('body').removeClass('no_scroll');
			$('#blank_layer').hide();
			$('#gnb').stop().animate({'right':-900},250);
		};

		$('.depth1').mouseenter(function(){
			if($windowWid < 600){
				$(this).find('.depth2').stop().slideDown(100);
			}
		});
		$('.depth1').mouseleave(function(){
			if($windowWid < 600){
				$(this).find('.depth2').stop().slideUp(100);
			}
		});
		/*//gnb - mobile*/

        
        // 1. 치과일상 - 자동 슬라이드
        if ($('.notice-swiper').length && typeof Swiper !== 'undefined') {
            new Swiper('.notice-swiper', {
                slidesPerView: 4,
                spaceBetween: 24,
                loop: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false
                },
                speed: 600,
                breakpoints: {
                    0:   { slidesPerView: 1, spaceBetween: 10 },
                    768: { slidesPerView: 2, spaceBetween: 16 },
                    1024:{ slidesPerView: 4, spaceBetween: 24 }
                }
            });
        }

        // 2. 구강건강정보 - 수동 슬라이드 (autoplay 없음)
        if ($('.health-swiper').length && typeof Swiper !== 'undefined') {
            new Swiper('.health-swiper', {
                slidesPerView: 4,
                spaceBetween: 24,
                loop: true, // 원하면 false로 바꿔도 됨
                speed: 600,
                navigation: {
                    nextEl: '.health-next',
                    prevEl: '.health-prev'
                },
                breakpoints: {
                    0:   { slidesPerView: 1, spaceBetween: 10 },
                    768: { slidesPerView: 2, spaceBetween: 16 },
                    1024:{ slidesPerView: 4, spaceBetween: 24 }
                }
            });
        }

		/*reset*/
		function reset_pc(){
			$('body').removeClass('no_scroll');
			$('#blank_layer').hide();
			$('#gnb').css('display','block').css('right',0);
		};
		function reset_mobile(){
			$('body').removeClass('no_scroll');
			$('#blank_layer').hide();
			$('#gnb').stop().animate({'right':-1500},0);
		};

		$(window).resize(function(){
			$windowWid = window.innerWidth;
			if($windowWid > 600 && !navigator.userAgent.match(/iPhone/i) && !navigator.userAgent.match(/iPad/i)){
				reset_pc();
			} else if($windowWid < 600 && !navigator.userAgent.match(/iPhone/i) && !navigator.userAgent.match(/iPad/i)) {
				reset_mobile();
			}
		});

		//아이폰계열
		$( window ).on( 'orientationchange', function(){
			$windowWid = window.innerWidth;
			if($windowWid > 600 && !navigator.userAgent.match(/Android/i)){
				reset_pc();
			} else if($windowWid < 600 && !navigator.userAgent.match(/Android/i)) {
				reset_mobile();
			}
		});
		/*//reset*/
        // design.js

        function initNoticeSwiper() {
            // 혹시 해당 요소가 없을 때 에러 안 나게 가드
            if (typeof Swiper === 'undefined') {
                console.warn('Swiper 라이브러리가 로딩되지 않았습니다.');
                return;
            }

            if (!document.querySelector('.notice-swiper')) {
                // 해당 영역이 없는 페이지면 그냥 패스
                return;
            }

            new Swiper('.notice-swiper', {
                slidesPerView: 4,
                spaceBetween: 24,
                loop: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false
                },
                speed: 600,
                breakpoints: {
                    0:   { slidesPerView: 1, spaceBetween: 10 },
                    768: { slidesPerView: 2, spaceBetween: 16 },
                    1024:{ slidesPerView: 4, spaceBetween: 24 }
                }
            });
        }




		/*스크롤탑 클릭*/
        $(".gotop").click(function () {
            $("html, body").animate({
                scrollTop: 0
            }, 300);
        });

        $(window).scroll(function () {
            if ($(this).scrollTop() > 0) {
                $(".gotop").addClass("active");
            } else {
                $(".gotop").removeClass("active");
            }
        });

/*메인 동영상 제이쿼리*/
var main_swiper = new Swiper('#section_a .main_swiper', {
	loop: true,
	autoplay: { delay: 6000, disableOnInteraction: false },
	speed: 800,
	pagination: { el: '.swiper-pagination', clickable: true },
	on: {
		slideChangeTransitionStart: function() {
			var $activeSlide = $(this.slides[this.activeIndex]);
			var video = $activeSlide.find('video')[0];
			if(video) {
				// 동영상 슬라이드면 autoplay 멈추고 영상 끝나면 넘김
				main_swiper.autoplay.stop();
				video.play();
				$(video).off('ended').on('ended', function(){
					main_swiper.slideNext();
					main_swiper.autoplay.start();
				});
			} else {
				// 이미지 슬라이드는 autoplay 정상 작동
				if (!$('#integratedPopup').is(':visible')) {
					main_swiper.autoplay.start();
				}
			}
		}
	}
});

window.saengMainSwiper = main_swiper;
window.pauseMainVisual = function() {
	if (main_swiper && main_swiper.autoplay) {
		main_swiper.autoplay.stop();
	}
};
window.playMainVisual = function() {
	if (main_swiper && main_swiper.autoplay) {
		var $activeSlide = $(main_swiper.slides[main_swiper.activeIndex]);
		if (!$activeSlide.find('video').length) {
			main_swiper.autoplay.start();
		}
	}
};

if ($('#integratedPopup').length && $('#integratedPopup').is(':visible')) {
	window.pauseMainVisual();
}

(function initPlazenSlideFx() {
	var slides = document.querySelectorAll('#section_a .slide_plazen');
	if (!slides.length) return;

	var primarySlide = slides[0];
	var hasLeftOnce = false;
	var isCurrentlyActive = primarySlide.classList.contains('swiper-slide-active');

	function getAnimName(el) {
		if (el.classList.contains('plazen_fade_down')) return 'plazenBenefitDown';
		if (el.classList.contains('fadeInUp')) return 'fadeInUp';
		if (el.classList.contains('fadeInDown')) return 'fadeInDown';
		if (el.classList.contains('fadeIn')) return 'fadeIn';
		return 'fadeIn';
	}

	function resetPlazenSlide(target) {
		target.classList.remove('is_plazen_active');
		var wowEls = target.querySelectorAll('.wow');
		for (var i = 0; i < wowEls.length; i++) {
			var el = wowEls[i];
			el.classList.remove('animated');
			el.style.animationName = 'none';
			el.style.visibility = 'hidden';
		}
	}

	function replayPlazenSlide(target) {
		target.classList.remove('is_plazen_active');
		var wowEls = target.querySelectorAll('.wow');
		for (var i = 0; i < wowEls.length; i++) {
			var el = wowEls[i];
			el.classList.remove('animated');
			el.style.animationName = 'none';
			el.style.visibility = 'hidden';
		}
		void target.offsetWidth;
		for (var j = 0; j < wowEls.length; j++) {
			var item = wowEls[j];
			var animName = getAnimName(item);
			var dur = item.getAttribute('data-wow-duration') || '0.8s';
			var delay = item.getAttribute('data-wow-delay') || '0s';
			item.style.animationDuration = dur;
			item.style.animationDelay = delay;
			item.style.animationName = animName;
			item.style.visibility = 'visible';
			item.classList.add('animated');
		}
		target.classList.add('is_plazen_active');
	}

	function syncActiveState() {
		var activeSlide = null;
		for (var i = 0; i < slides.length; i++) {
			if (slides[i].classList.contains('swiper-slide-active')) {
				activeSlide = slides[i];
				break;
			}
		}
		var nowActive = !!activeSlide;
		if (nowActive === isCurrentlyActive) return;
		isCurrentlyActive = nowActive;

		if (!nowActive) {
			hasLeftOnce = true;
			for (var j = 0; j < slides.length; j++) {
				resetPlazenSlide(slides[j]);
			}
		} else if (hasLeftOnce) {
			replayPlazenSlide(activeSlide);
		} else {
			activeSlide.classList.add('is_plazen_active');
		}
	}

	if (isCurrentlyActive) {
		setTimeout(function () {
			if (primarySlide.classList.contains('swiper-slide-active')) {
				primarySlide.classList.add('is_plazen_active');
			}
		}, 60);
	}

	if (main_swiper && typeof main_swiper.on === 'function') {
		main_swiper.on('slideChangeTransitionStart', syncActiveState);
		main_swiper.on('slideChangeTransitionEnd', syncActiveState);
	}

	for (var k = 0; k < slides.length; k++) {
		var observer = new MutationObserver(syncActiveState);
		observer.observe(slides[k], { attributes: true, attributeFilter: ['class'] });
	}
})();


		// $(".to-top-btn").each(function  () {
		// 	if ( $(this).length > 0 ) {
		// 		$(window).scroll(function  () {
		// 			if ( $(window).scrollTop() > 0 ) {
		// 				$(".to-top-btn").addClass("fixed");
		// 			}else {
		// 				$(".to-top-btn").removeClass("fixed");
		// 			}
		// 		});
		// 	}
		//
		// 	$(this).on("click",function  () {
		// 		$("html, body").animate({scrollTop:0},600,"easeInOutExpo");
		// 		return false;
		// 	});
		// });

		// function movepos_1(){
		// 	event.preventDefault();
		// 	var pos_point1 = parseInt($('#section_b').offset().top);
		// 	$('html, body').stop().animate({'scrollTop':pos_point1});
		// 	//$('html').stop().animate({ scrollTop : pos_point1 }, 300);
		// };
		// function movepos_2(){
		// 	event.preventDefault();
		// 	var pos_point2 = parseInt($('#section_c').offset().top);
		// 	$('html, body').stop().animate({'scrollTop':pos_point2});
		// 	//$('html, body').stop().animate({ scrollTop : pos_point2 }, 300);
		// };
		// $('#go_pos1 > a').click(function(e) {
		// 	movepos_1();
		// 	gnbClose();
		// });
		// $('#go_pos2 > a , #go_pcr').click(function(e) {
		// 	movepos_2();
		// 	gnbClose();
		// });
		/*스크롤탑 클릭*/

		/*lnb*/
		$("#lnb .drop_nav").mouseover(function(){
			if($(this).hasClass('depth_active')){
				$(this).find("span").addClass('minus');
				$(this).find("ul").stop().slideDown(100);
			}
		});
		$('#lnb .drop_nav').mouseleave(function(){
			if($(this).hasClass('depth_active')){
				$(this).find("span").removeClass('minus');
				$(this).parent().find("ul").stop().slideUp(100);
			}
		});
		/*//lnb*/

});

<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php"; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php"; ?>
<?php
require_once dirname(__FILE__) . "/medical-info/columns/repository.php";

$main_base_url = medinfo_get_site_base_url(isset($conn) ? $conn : null);
$custom_canonical_path = "/";
$custom_meta_desc = "전남광주통합특별시 서구 상무지구 한자리 13년 생생치과의원. 보건복지부 인증 통합치의학과 전문의 박현우 대표원장 직접 진료, 임플란트·치아교정·심미치료·자연치아 보존 및 플라젠 신경치료, 3D CT·i700 구강스캐너·일요일 진료 안내.";

$main_structured_data = array(
    "@context" => "https://schema.org",
    "@graph" => array(
        array(
            "@type" => "Dentist",
            "@id" => $main_base_url . "/#dentist",
            "name" => "생생치과의원",
            "description" => $custom_meta_desc,
            "url" => $main_base_url . "/",
            "telephone" => "+82-62-382-0275",
            "image" => array(
                $main_base_url . "/images/schema_2.png",
                $main_base_url . "/images/schema_3.png",
                $main_base_url . "/images/schema_4.png",
                $main_base_url . "/images/schema_1.png",
                $main_base_url . "/images/schema_5.png"
            ),
            "address" => array(
                "@type" => "PostalAddress",
                "addressCountry" => "KR",
                "addressRegion" => "전남광주통합특별시",
                "addressLocality" => "서구",
                "streetAddress" => "상무중앙로 7, 4층 401호"
            ),
            "geo" => array(
                "@type" => "GeoCoordinates",
                "latitude" => 35.1474753,
                "longitude" => 126.8479959
            ),
            "openingHoursSpecification" => array(
                array(
                    "@type" => "OpeningHoursSpecification",
                    "dayOfWeek" => array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday"),
                    "opens" => "09:00",
                    "closes" => "18:00"
                ),
                array(
                    "@type" => "OpeningHoursSpecification",
                    "dayOfWeek" => "Saturday",
                    "opens" => "09:00",
                    "closes" => "13:00"
                ),
                array(
                    "@type" => "OpeningHoursSpecification",
                    "dayOfWeek" => "Sunday",
                    "opens" => "10:00",
                    "closes" => "13:00"
                )
            ),
            "founder" => array(
                "@type" => "Person",
                "name" => "박현우",
                "jobTitle" => "대표원장 · 보건복지부 인증 통합치의학과 전문의"
            ),
            "sameAs" => array(
                "https://blog.naver.com/nodie007",
                "https://www.instagram.com/livelive0275",
                "https://naver.me/59v3NWES"
            )
        ),
        array(
            "@type" => "ItemList",
            "itemListElement" => array(
                array(
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "통합치의학과 전문의",
                    "description" => "보건복지부 인증 통합치의학과 전문의 박현우 대표원장 직접 상담·진료",
                    "image" => $main_base_url . "/images/schema_2.png",
                    "url" => $main_base_url . "/contents/a_type/a_1.php"
                ),
                array(
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "플라젠 신경치료",
                    "description" => "PLAZEN 3D RCT 보조 활용 정밀 근관치료 및 자연치아 보존",
                    "image" => $main_base_url . "/images/schema_3.png",
                    "url" => $main_base_url . "/contents/f_type/f_2.php"
                ),
                array(
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "임플란트 · 대표원장 직접진료",
                    "description" => "3D CT 진단 및 1:1 예약제 기반 대표원장 책임 임플란트 진료",
                    "image" => $main_base_url . "/images/schema_4.png",
                    "url" => $main_base_url . "/contents/c_type/c_1.php"
                ),
                array(
                    "@type" => "ListItem",
                    "position" => 4,
                    "name" => "3D 디지털 정밀진단",
                    "description" => "3D 디지털 영상장비(CT)·i700 구강스캐너·큐레이(Q-ray) 정밀 진단",
                    "image" => $main_base_url . "/images/schema_1.png",
                    "url" => $main_base_url . "/contents/b_type/b_2.php"
                ),
                array(
                    "@type" => "ListItem",
                    "position" => 5,
                    "name" => "일요일 진료 안내",
                    "description" => "평일 내원이 어려운 분들을 위한 토·일요일 주말 진료 운영",
                    "image" => $main_base_url . "/images/schema_5.png",
                    "url" => $main_base_url . "/contents/a_type/a_2.php"
                )
            )
        )
    )
);
$custom_json_ld = medinfo_json_encode($main_structured_data);
?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/head.php"; ?>

<body>
<?php
$pop_items = array();
$sql = "SELECT * FROM popup WHERE pop_view='Y' AND pop_start<=date(now()) AND (pop_end IS NULL OR pop_end='' OR pop_end>=date(now())) ORDER BY pop_uid DESC";
$result = mysqli_query($conn, $sql);
if($result){
	while($row = mysqli_fetch_array($result)){
		if(empty($_COOKIE["todayCookie_".$row['pop_uid']]) || $_COOKIE["todayCookie_".$row['pop_uid']] != "done"){
			$pop_items[] = $row;
		}
	}
}
$pop_cnt = count($pop_items);

if($pop_cnt > 0){
?>
<!-- 통합 플로팅 팝업 레이어 (PC: 최대 3장 / 모바일: 1장) -->
<div class="saeng_popup_dim" id="saengPopupDim" aria-hidden="true"></div>
<div class="saeng_popup_wrap" id="integratedPopup" data-count="<?=$pop_cnt?>" role="dialog" aria-modal="true" aria-label="안내 팝업">
  <div class="saeng_popup_inner">
    <?php if($pop_cnt > 1){ ?>
    <div class="saeng_popup_badge" aria-live="polite">
      <span class="m_cur">1</span> / <span class="m_total"><?=$pop_cnt?></span>
    </div>
    <?php } ?>

    <div class="saeng_popup_stage">
      <div class="swiper saeng_popup_swiper" id="popupSwiper">
        <div class="swiper-wrapper">
          <?php foreach($pop_items as $idx => $pop){
            $pop_title = !empty($pop['pop_title']) ? $pop['pop_title'] : '생생치과 안내 '.($idx + 1);
          ?>
          <div class="swiper-slide saeng_popup_card" data-uid="<?=$pop['pop_uid']?>">
            <div class="saeng_popup_card_box">
              <?php if(!empty($pop['pop_link'])){ ?>
              <a href="<?=$pop['pop_link']?>" target="<?=!empty($pop['pop_target']) ? $pop['pop_target'] : '_self'?>">
                <img src="/admin/popup/uploads/<?=$pop['pop_file0']?>" alt="<?=htmlspecialchars($pop_title, ENT_QUOTES, 'UTF-8')?>">
              </a>
              <?php } else { ?>
              <img src="/admin/popup/uploads/<?=$pop['pop_file0']?>" alt="<?=htmlspecialchars($pop_title, ENT_QUOTES, 'UTF-8')?>">
              <?php } ?>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>

      <?php if($pop_cnt > 1){ ?>
      <button type="button" class="saeng_popup_nav saeng_popup_prev" aria-label="이전 팝업">‹</button>
      <button type="button" class="saeng_popup_nav saeng_popup_next" aria-label="다음 팝업">›</button>
      <?php } ?>
    </div>

    <?php if($pop_cnt > 1){ ?>
    <div class="swiper-pagination saeng_popup_pagination"></div>
    <?php } ?>

    <div class="saeng_popup_footer">
      <label class="saeng_day_close_label" for="chk_all_day_close">
        <input type="checkbox" id="chk_all_day_close">
        <span>오늘 하루 동안 열지 않기</span>
      </label>
      <button type="button" class="saeng_popup_close_btn" title="닫기"><?=$pop_cnt > 1 ? '팝업 모두 닫기 ✕' : '닫기 ✕'?></button>
    </div>
  </div>
</div>

<script type="text/javascript">
$(function () {
  var $popup = $('#integratedPopup');
  var $dim = $('#saengPopupDim');
  if (!$popup.length) return;

  var totalPopups = $popup.find('.saeng_popup_card').length;
  var popupSwiper = null;

  function lockBackgroundScroll(lock) {
    if (lock) {
      $('html, body').addClass('saeng_popup_lock');
      if (typeof window.pauseMainVisual === 'function') {
        window.pauseMainVisual();
      }
    } else {
      $('html, body').removeClass('saeng_popup_lock');
      if (typeof window.playMainVisual === 'function') {
        window.playMainVisual();
      }
    }
  }

  function updatePopupState() {
    if ($popup.is(':visible')) {
      $dim.show();
      lockBackgroundScroll(true);
    } else {
      $dim.hide();
      lockBackgroundScroll(false);
    }
  }

  // 팝업이 열려 있을 때 배경 휠/터치 스크롤 차단
  $(document).on('touchmove.saengPopLock wheel.saengPopLock', function(e) {
    if ($popup.is(':visible')) {
      if (!$(e.target).closest('#popupSwiper').length) {
        e.preventDefault();
      }
    }
  });

  if (typeof Swiper !== 'undefined' && $('#popupSwiper').length) {
    var pcSlides = totalPopups >= 3 ? 3 : totalPopups;

    popupSwiper = new Swiper('#popupSwiper', {
      slidesPerView: 1,
      spaceBetween: 16,
      rewind: true,
      watchOverflow: true,
      observer: true,
      observeParents: true,
      speed: 450,
      autoplay: totalPopups > 1 ? {
        delay: 4500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true
      } : false,
      pagination: {
        el: '.saeng_popup_pagination',
        clickable: true
      },
      navigation: {
        prevEl: '.saeng_popup_prev',
        nextEl: '.saeng_popup_next'
      },
      breakpoints: {
        769: {
          slidesPerView: pcSlides,
          spaceBetween: 20
        }
      },
      on: {
        slideChange: function() {
          $popup.find('.m_cur').text(this.activeIndex + 1);
        }
      }
    });
  }

  updatePopupState();

  function setPopupCookie(name, value, expiredays) {
    var todayDate = new Date();
    todayDate.setDate(todayDate.getDate() + expiredays);
    document.cookie = name + '=' + encodeURIComponent(value) + '; path=/; expires=' + todayDate.toGMTString() + ';';
  }

  function closePopup() {
    if ($('#chk_all_day_close').is(':checked')) {
      $popup.find('.saeng_popup_card').each(function() {
        var uid = $(this).data('uid');
        if (uid) {
          setPopupCookie('todayCookie_' + uid, 'done', 1);
        }
      });
    }
    if (popupSwiper && popupSwiper.autoplay) {
      popupSwiper.autoplay.stop();
    }
    $dim.fadeOut(150);
    $popup.fadeOut(150, function() {
      $popup.hide();
      updatePopupState();
    });
  }

  $popup.on('click', '.saeng_popup_close_btn', function(e) {
    e.preventDefault();
    closePopup();
  });

  $popup.on('change', '#chk_all_day_close', function() {
    if ($(this).is(':checked')) {
      closePopup();
    }
  });

  $dim.on('click', function() {
    closePopup();
  });
});
</script>
<?php } ?>


<!--blank_layer-->
<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/blank.php";?>
<!--//blank_layer-->
<!--skip-->
<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/skip.php";?>
<!--//skip-->

<!--wrap-->
<div id="wrap">

	<!--header-->
	<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/header.php";?>
	<!--//header-->

<!--section_a-->
<section id="section_a">
    <div class="swiper main_swiper">
        <div class="swiper-wrapper">
            <!-- 슬라이드 1: 플라젠 신경치료 -->
            <div class="swiper-slide slide_img slide_plazen">
                <div class="plazen_container">
                    <div class="plazen_layout">
                        <div class="plazen_text">
                            <p class="plazen_eyebrow wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.1s" data-wow-offset="1">PLAZEN 3D RCT</p>
                            <h2 class="plazen_title wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.2s" data-wow-offset="1">플라젠 신경치료</h2>
                            <p class="plazen_head wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.35s" data-wow-offset="1">빠르고 편안하게 받으세요</p>
                            <p class="plazen_desc wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.5s" data-wow-offset="1">여러 차례 내원이 필요한 신경치료의 부담을 줄이고, <br>치료 중 불편감까지 덜어 보다 편안한 진료를 제공합니다.</p>
                        </div>

                        <div class="plazen_visual">
                            <span class="plazen_bg_typo" aria-hidden="true">PLAZEN</span>
                            <img src="/images/plazen_device.png" alt="플라젠 3D RCT 신경치료 의료기기" class="plazen_device_img wow fadeIn" data-wow-duration="1.4s" data-wow-delay="0.2s" data-wow-offset="1">
                        </div>

                        <div class="plazen_benefit_list">
                            <div class="plazen_benefit_item wow plazen_fade_down" data-wow-duration="1.0s" data-wow-delay="0.5s" data-wow-offset="1">
                                <span class="plazen_num">01</span>
                                <strong>내원 부담 완화</strong>
                                <p>진료 계획에 따라 <br>내원 횟수를 줄일 수 있습니다.</p>
                            </div>
                            <div class="plazen_benefit_item wow plazen_fade_down" data-wow-duration="1.0s" data-wow-delay="0.7s" data-wow-offset="1">
                                <span class="plazen_num">02</span>
                                <strong>정밀한 근관 치료</strong>
                                <p>복잡한 구조와 미세한 근관까지 <br>고려한 신경치료에 활용됩니다.</p>
                            </div>
                            <div class="plazen_benefit_item wow plazen_fade_down" data-wow-duration="1.0s" data-wow-delay="0.9s" data-wow-offset="1">
                                <span class="plazen_num">03</span>
                                <strong>편안한 치료 과정</strong>
                                <p>근관 내부 상태를 정밀하게 <br>확인하며 신경치료를 진행합니다.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 슬라이드 2: 동영상 -->
            <div class="swiper-slide slide_video">
                <div class="main_video">
                    <video preload="auto" muted loop playsinline autoplay width="100%">
                        <source src="images/video/main_video02.mp4?v=2">
                    </video>
                </div>
                <div class="slide_text">
                    <p><em>13년 동안</em> 축적된 노하우로<br>필요한 진단과<br><span>책임 있는 진료</span>만 하는 치과</p>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>
<!--//section_a-->

    <!--section_b-->
	<section id="section_b" >
	    <!--inner-->
	    <div class="inner">
	        <!--special-->
            <div class="container">
                <h3>SAENGSAENG DENTAL CLINIC <span>SERVICE</span></h3>

            </div>
	        <ul class="special_con">
                <li>
                    <img src="/images/main_btn_01_1.png">
                    임플란트와 치아교정은 </br><span>대표원장 직접진료</span>
                </li>

                <li>
                    <img src="/images/main_btn_01_2.png">
                    <span>평생 임플란트</span></br>관리 시스템
                </li>
                <li>
                    <img src="/images/main_btn_01_3.png">
                    중장년층을 위한 <span></br>체계적인 임플란트 진료</span>
                </li>

	        </ul>
	        <!--//special-->

	    </div>
	    <!--//inner-->
	</section>
	<!--//section_b-->

    <!--section_c-->
	<section id="section_c" >
	    <!--inner-->
	    <div class="text_container">
	        <!--text_container-->
            <div class="text_container_le">
                <p>
                    <strong>Commitment of Saengsaeng Dental Clinic</strong></br>                
                    아름다운 치아, 건강한 치아</br>
                    생생치과는 당신의 평생 치아를 케어합니다.</br>
                    <span>신뢰하는 환자, 오래된 스태프, 그리고 원칙을 지키는 의료진</span>
                </p>
            </div>
            <div class="text_container_ri">
                <div class="text_box01">
                    <p>
                        <span class="text_counting" data-count="13">0</span>년간</br>
                        한자리에서 쌓아온 경험과 신뢰를
                        바탕으로 </br>앞으로도 더 나은 진료로</br>
                        환자분들께 보답하겠습니다.
                    </p>
                </div>
                
                <div class="text_box02">
                    <p class="text_number">
                        예약 및 진료문의</br>
                        <span> 062)382-0275</span>
                    </p>
                    <div class="time_table">
                        <p>진료시간</p>
                        <div class="table_day">
                            월화수목금</br>
                            토요일 </br>
                            일요일 </br>
                            점심시간</br>
                        </div>
                        <div class="table_time">
                            AM09:00 ~ PM06:00 </br>
                            AM09:00 ~ PM01:00 </br>
                            <span>AM10:00 ~ PM01:00</span></br>
                            PM12:30 ~ PM14:00 </br>
                        </div>
                        <p>공휴일 휴진</p>
                    </div>

                <div>

            </div>
	        <!--//text_container-->

	    </div>
	    <!--//inner-->
	</section>
	<!--//section_c-->

    <!--section_d-->
	<section id="section_d" >
	    <!--inner-->
	    <div class="inner">
			<div class="doc_img">
				<img src="/images/main_sub_bg_02.png" alt="doc_img">
				<img src="/images/main_sub_bg_02_name.png" alt="doc_name">
			</div>
            <div class="doc_list">
                <p>대표원장 <span>직접진료</span></p>
                <ul>
                    <li>- 보건복지부 인증 전문의 (통합치의학과)</li>
                    <li>- 전) 동서하나로치과 대표원장</li>
                    <li>- 현) 전남대학교 치의학전문대학원 외래 교수</li>
                    <li>- (사)대한치과교정연구회 정회원</li>
                    <li>- MTA 부분교정 프로슈머</li>
                    <li>- TTM교정연구회정회원</li>
                    <li>- TMD임상연구회정회원</li>
                    <li>- 듀플로 임플란트 임상자문의</li>
                    <li>- 스누콘 임플란트 임상자문의</li>
                    <li>- 메가젠 임플란트 임상자문의</li>
                    <li>- 오스템 임플란트 임상자문의</li>
                    <li>- SNUC abutment system 프로슈머</li>
                    <li>-물방울laser프로슈머</li>
                </ul>
            </div>
	    </div>
	    <!--//inner-->    
	</section>
	<!--//section_d-->


    <!--section_e-->
	<section id="section_e" >
	    <!--inner-->
	    <div class="inner">
			<!--container-->
            <div class="container">
				<h3>SAENGSAENG DENTAL CLINIC <span>SERVICE</span></h3>
			</div>
			<!--container-->	
			<div class="text_box_ser">
			<div class="table_wrap">
				<!-- 왼쪽 박스 (2개) -->
				<div class="box_ser left_box">
					<div class="box_ser_in">
						<a href="/contents/d_type/d_1.php">
							<p class="box_ser_text">
								<span>치아교정</span></br>
								교합력은 물론</br> 전체적인 균형까지
							</p>
						</a>
					</div>
					<div class="box_ser_in">
						<a href="/contents/f_type/f_1.php">
							<p class="box_ser_text">
								<span>일반치료</span></br>
								신경, 치주, 충치,</br> 사랑니, 스케일링 치료
							</p>
						</a>
					</div>
				</div>

				<!-- 가운데 박스 (세로 한 줄 차지) -->
				<div class="box_ser center_box">
                    <div class="box_ser_in">
                        <a href="/contents/c_type/c_1.php">
							<p class="box_ser_text">
								<span>임플란트</span></br>
								3D진단으로</br> 임플란트 정확도 향상
							</p>
                        </a>
					</div>
				</div>

				<!-- 오른쪽 박스 (2개) -->
				<div class="box_ser right_box">
					<div class="box_ser_in">
						<a href="/contents/e_type/e_2.php">
							<p class="box_ser_text">
								<span>치아성형</span></br>
								자연스럽고</br>빠르게
							</p>
						</a>

					</div>
					<div class="box_ser_in">
						<a href="/contents/b_type/b_3.php">
							<p class="box_ser_text">
								<span>환자중심진료</span></br>
								맞춤진료를 통한</br>세심한 구강관리
							</p>
						</a>
					</div>
				</div>
			</div>
		</div>
	    </div>
	    <!--//inner-->
	</section>
	<!--//section_e-->
    <section id="section_info">
        <!--container-->
        <div class="container">
            <h3>SAENGSAENG DENTAL CLINIC <span>ORAL CARE TIPS</span></h3>
        </div>
        <!--container-->
        <div class="inner">
            
            <div class="board_A0_G">
                <div class="inner">

                    <div class="bbs_title">
                        <h2>구강건강정보</h2>
                        <span><a href="/board/event/list.php">자세히보기 →</a></span>
                    </div>

                    <!-- Swiper 컨테이너 클래스 추가 -->
                    <div class="preview_gallery swiper health-swiper">
                        <!-- Swiper 래퍼 -->
                        <ul class="swiper-wrapper">
                            <?php
                            $view_limit = 12; // 슬라이드에 쓸 전체 게시글 수 (4개씩 넘길 거면 8,12,16 이런 식으로)
                            $sql = "SELECT COUNT(*) FROM event";
                            $result = mysqli_query($conn, $sql);
                            $temp = mysqli_fetch_array($result);
                            $totals = $temp[0];

                            if(($totals) > 0){
                                $sql = "SELECT * FROM event ORDER BY ev_uid DESC LIMIT $view_limit";
                                $result = mysqli_query($conn, $sql);
                                $cnt = $page+1;
                                while($row = mysqli_fetch_array($result)){
                            ?>
                            <!-- 각 항목이 슬라이드 하나 -->
                            <li class="swiper-slide">
                                <a href="/board/event/view.php?id=<?=$row['ev_uid']?>">
                                    <div style="background-image:url(/admin/bbs/event/uploads/<?=$row['ev_file0']?>);">
                                        <span class="icon_plus"></span>
                                    </div>
                                    <?php
                                    $regdate = substr($row['ev_regdate'], 0, 10); // 'YYYY-MM-DD'
                                    ?>
                                    <p class="info">
                                        <strong><?=$row['ev_title']?></strong>
                                        <span class="date"><?=$regdate?></span>
                                    </p>

                                </a>
                            </li>
                            <?php $cnt++; }} ?>
                            <?php if(($totals) <= 0){ ?>
                            <li class="swiper-slide no_text">등록된 글이 없습니다.</li>
                            <?php } ?>
                        </ul>
                        <div class="swiper-button-prev health-prev"></div>
                        <div class="swiper-button-next health-next"></div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!--section_f-->
	<section id="section_f" >
        <!--container-->
        <div class="container">
            <h3>SAENGSAENG DENTAL CLINIC <span>COMMUNITY</span></h3>
        </div>
        <!--container-->
	    <!--inner-->
	    <div class="inner">
            <!--section_sub-->
            <div class="board_A0_G">
                <div class="inner">

                    <div class="bbs_title">
                        <h2>치과일상</h2>
                        <span><a href="/board/notice/list.php">자세히보기 →</a></span>
                    </div>

                    <!-- Swiper 컨테이너 클래스 추가 -->
                    <div class="preview_gallery swiper notice-swiper">
                        <!-- Swiper 래퍼 -->
                        <ul class="swiper-wrapper">
                            <?php
                            $view_limit = 12; // 슬라이드에 쓸 전체 게시글 수 (4개씩 넘길 거면 8,12,16 이런 식으로)
                            $sql = "SELECT COUNT(*) FROM notice";
                            $result = mysqli_query($conn, $sql);
                            $temp = mysqli_fetch_array($result);
                            $totals = $temp[0];

                            if(($totals) > 0){
                                $sql = "SELECT * FROM notice ORDER BY notice_uid DESC LIMIT $view_limit";
                                $result = mysqli_query($conn, $sql);
                                $cnt = $page+1;
                                while($row = mysqli_fetch_array($result)){
                            ?>
                            <!-- 각 항목이 슬라이드 하나 -->
                            <li class="swiper-slide">
                                <a href="/board/notice/view.php?id=<?=$row['notice_uid']?>">
                                    <div style="background-image:url(/admin/bbs/notice/uploads/<?=$row['notice_file0']?>);">
                                        <span class="icon_plus"></span>
                                    </div>
                                    <?php
                                    $regdate = substr($row['notice_regdate'], 0, 10); // 'YYYY-MM-DD'
                                    ?>
                                    <p class="info">
                                        <strong><?=$row['notice_title']?></strong>
                                        <span class="date"><?=$regdate?></span>
                                    </p>                                    
                                </a>
                            </li>
                            <?php $cnt++; }} ?>
                            <?php if(($totals) <= 0){ ?>
                            <li class="swiper-slide no_text">등록된 글이 없습니다.</li>
                            <?php } ?>
                        </ul>

                        <!-- 필요하면 네비게이션/페이지네이션도 사용 가능
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-pagination"></div>
                        -->
                    </div>

                </div>
            </div>



            <!--section_sub-->
            <div class="section_sub">
                <!--inner-->
                <div class="inner">
                    <div class="bbs_title">
                        <h2>공지사항</h2>
                        <span><a href="/board/gallery/list.php">더보기</a></span>
                    </div>
                    <div class="preview_event">
                        <ul>
                            <?php
                            $view_limit = 4; //게시글 노출 수

                            $sql = "SELECT COUNT(*) FROM photo";
                            $result = mysqli_query($conn, $sql);
                            $temp = mysqli_fetch_array($result);
                            $totals = $temp[0];

                            if(($totals) > 0){
                                $sql = "SELECT * FROM photo ORDER BY ph_uid DESC LIMIT $view_limit";
                                $result = mysqli_query($conn, $sql);
                                $cnt = $page+1; //게시글 번호
                                while($row = mysqli_fetch_array($result)){
                                    // $row['ph_title'] = mb_substr($row['ph_title'], 0, 21); //제목 글자수 css 사용해도 됨
                                    $row['ph_regdate'] = mb_substr($row['ph_regdate'], 0, 10);
                            ?>
                            <li>
                                <a href="/board/gallery/view.php?id=<?=$row['ph_uid']?>">
                                    <strong><?=$row['ph_title']?></strong>
                                    <span><?=$row['ph_regdate']?></span>
                                    
                                </a>
                            </li>
                            <?$cnt++;}}?>
                            <?if(($totals) <= 0){?>
                            <li class="no_text">등록된 글이 없습니다.</li>
                            <?}?>
                        </ul>
                    </div>
                </div>
                <!--//inner-->
            </div>
            <!--//section_sub-->

            <!--section_sub-->
            <div class="section_sub map_section">
                <!--inner-->
                <div class="inner">
                    <div class="map_header">
                        <div class="map_text ">
                            <h2>오시는길</h2>
                            <p class="map_addr">광주 서구 상무중앙로 7 4층, 401</p>
                            <div class="map_links">
                                <a href="https://place.map.kakao.com/267624748" target="_blank" class="btn_map kakao"><img src="/images/map_btn_ico01.svg">카카오지도</a>
                                <a href="https://naver.me/59v3NWES" target="_blank" class="btn_map naver"><img src="/images/map_btn_ico02.svg">네이버지도</a>
                            </div>
                        </div>
                        <a href="/contents/a_type/a_2.php" class="map_thumb">
                            <img src="images/main_map_btn02.png" alt="map">
                        </a>
                    </div>


                </div>
                <!--//inner-->
            </div>
            <!--//section_sub-->


        </div>         
        <!--//inner-->            
    </section>
    <!--//section_f-->



    <!--section_g-->
    <section id="section_g" >
	    <!--inner-->
	    <div class="inner">
            <div class="quick_container">
                <div class="quick_text">
                    <p><span>생생치과 빠른상담</span></br>
                        QUICK CONSULTATION        
                    </p>
                </div>
                <div class="quick_box">
                    <a href="https://pf.kakao.com/_sUMxfn">
                       바로가기>>
                    </a>
                </div>
            </div>
        </div>         
        <!--//inner-->            
    </section>
    <!--//section_g-->


		<script>
            
		//accordion
		$(".accordion > dl").click(function(e){
			e.preventDefault();
			if($(this).hasClass('active')) {
				$(this).removeClass('active');
				$(this).find("dd").slideUp(100);
				$(".accordion i").removeClass('on');
			} else {
				$(".accordion > dl").removeClass('active');
				$(".accordion i").removeClass('on');
				$(this).find("i").addClass('on');
				$(this).addClass('active');
				$(".accordion > dl > dd").parent().not(this).find("dd").slideUp(100);
				$(this).find("dd").slideToggle(100);
			}
		});


        let countingStarted = false;

        $(window).on('scroll', function () {
            var sectionTop = $('#section_c').offset().top;
            var scrollTop = $(window).scrollTop();
            var windowHeight = $(window).height();

            if (!countingStarted && scrollTop + windowHeight > sectionTop) {
                countingStarted = true;

                $('.text_counting').each(function () {
                    var $this = $(this),
                        countTo = parseInt($this.attr('data-count'), 10),
                        currentCount = parseInt($this.text(), 10),
                        duration = 3000,
                        increment = Math.ceil((countTo - currentCount) / (duration / 60));

                    var interval = setInterval(function () {
                        currentCount += increment;
                        if (currentCount >= countTo) {
                            $this.text(countTo);
                            clearInterval(interval);
                        } else {
                            $this.text(Math.floor(currentCount));
                        }
                    }, 60);
                });
            }
        });


		</script>
	</section>
	<!--//section_sub-->

	<!--footer-->
	<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/footer.php";?>
	<!--//footer-->

</div>
<!--//wrap-->

</body>
</html>

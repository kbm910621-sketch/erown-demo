<?php
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";

$custom_page_title = "생생치과 진료정보 종합 안내 | 광주 상무지구 생생치과의원";
$custom_meta_desc = "광주광역시 서구 상무지구 생생치과의원 진료정보 종합 안내. 통합치의학과 전문의 박현우 대표원장 직접 진료, 임플란트·치아교정·심미치료·자연치아 보존 및 플라젠 신경치료, 3D CT·i700 구강스캐너·감염관리 시스템, 진료시간 및 오시는 길 안내.";
$custom_meta_keywords = "생생치과, 생생치과의원, 광주 상무지구 치과, 박현우 원장, 통합치의학과 전문의, 임플란트, 치아교정, 심미치료, 플라젠 신경치료, 자연치아 보존, i700 구강스캐너, 3D CT";
$custom_canonical_path = "/medical-info/index.php";
$custom_og_type = "article";
$custom_extra_css = array("/css/medical-info.css");

// 운영 도메인 조회 (DB 설정값과 sitemap.xml 일관성 유지)
$schema_base_url = "http://livelivedental.com";
if (isset($conn) && $conn) {
    $kw_res = mysqli_query($conn, "SELECT key_ch2 FROM keyword LIMIT 1");
    if ($kw_res) {
        $kw_row = mysqli_fetch_array($kw_res);
        if (!empty($kw_row['key_ch2'])) {
            $schema_base_url = rtrim($kw_row['key_ch2'], '/');
        }
    }
}
$page_full_url = $schema_base_url . "/medical-info/index.php";

$faq_items = array(
    array(
        "q" => "생생치과는 누가 상담과 진료를 진행하나요?",
        "a" => "생생치과의원은 보건복지부 인증 통합치의학과 전문의인 박현우 대표원장이 직접 상담, 진단 및 진료 계획을 수립하고 진료를 진행합니다."
    ),
    array(
        "q" => "평일·주말 진료시간과 점심시간, 휴진일은 어떻게 되나요?",
        "a" => "평일(월~금)은 오전 9시부터 오후 6시까지, 토요일은 오전 9시부터 오후 1시까지, 일요일은 오전 10시부터 오후 1시까지 진료합니다. 점심시간은 오후 12시 30분부터 2시까지이며 공휴일은 휴진입니다."
    ),
    array(
        "q" => "자가용 방문 시 주차 지원이 가능한가요?",
        "a" => "건물 뒤편 지하 1·2층 주차장을 이용하실 수 있으며(토·일요일 여유), 건물 주차장 만차 시에는 세정아울렛 주차장을 이용하실 수 있고 주차비 일부가 지원됩니다."
    ),
    array(
        "q" => "손상된 치아는 바로 발치하나요, 자연치아 보존 치료를 먼저 고려하나요?",
        "a" => "생생치과는 자연치아 보존을 우선으로 고려하여 잇몸관리, 충치치료, 신경치료, 치아재식술 등 치아를 살리기 위한 치료 방법을 먼저 검토한 뒤 발치 및 임플란트를 진행합니다."
    ),
    array(
        "q" => "플라젠(PLAZEN) 신경치료는 어떤 경우에 활용되나요?",
        "a" => "심한 충치, 치아 균열(금), 잇몸 염증, 외상 등으로 근관치료가 필요한 경우 표준 근관 성형·세척·충전 치료를 우선 시행하며 저온 플라즈마 장비(PLAZEN)를 보조적으로 활용해 근관 내부 위생 관리와 시술 부담 완화에 도움을 줍니다."
    ),
    array(
        "q" => "임플란트 치료 전에는 어떤 진단과 준비 과정을 거치나요?",
        "a" => "3D CT 검사와 디지털 구강 스캐너 데이터를 통해 인접 치아와의 각도, 신경 위치, 골조직 상태를 정밀 분석한 뒤 1:1 예약제를 통해 환자별 맞춤 지대주 및 지르코니아 보철 계획을 수립합니다."
    ),
    array(
        "q" => "만 65세 이상 임플란트와 스케일링 건강보험 혜택은 어떻게 적용되나요?",
        "a" => "만 65세 이상 건강보험 가입자 중 부분 무치악 환자는 본인부담률 30%로 앞니·어금니 구분 없이 평생 최대 2개까지 건강보험 임플란트 적용이 가능하며(2025년 2월부터 지르코니아 보철 적용 안내), 스케일링은 건강보험 적용 대상 성인 기준 매년 1회 보험 혜택이 적용됩니다."
    ),
    array(
        "q" => "진료 기구 소독과 감염 관리는 어떤 방식으로 진행되나요?",
        "a" => "모든 환자에게 1인 1기구 원칙을 적용하며 정수·정화 수질 관리 시스템을 운영합니다. 핸드피스는 1차 표면 알코올 소독, 2차 살균액 처리, 세척 및 개별 포장, 3차 고압증기 멸균·건조 과정을 거쳐 전용 보관함에 위생적으로 보관합니다."
    )
);

$faq_schema_entities = array();
foreach ($faq_items as $faq) {
    $faq_schema_entities[] = array(
        "@type" => "Question",
        "name" => $faq["q"],
        "acceptedAnswer" => array(
            "@type" => "Answer",
            "text" => $faq["a"]
        )
    );
}

$structured_data = array(
    "@context" => "https://schema.org",
    "@graph" => array(
        array(
            "@type" => "Dentist",
            "@id" => $schema_base_url . "/#dentist",
            "name" => "생생치과의원",
            "url" => $schema_base_url . "/",
            "telephone" => "+82-62-382-0275",
            "image" => $schema_base_url . "/images/main_sub_bg_02.png",
            "address" => array(
                "@type" => "PostalAddress",
                "addressCountry" => "KR",
                "addressRegion" => "광주광역시",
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
            "medicalSpecialty" => array("Implantology", "Orthodontics", "CosmeticDentistry", "Endodontics", "PreventiveDentistry"),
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
            "@type" => "MedicalWebPage",
            "@id" => $page_full_url . "#webpage",
            "url" => $page_full_url,
            "name" => $custom_page_title,
            "description" => $custom_meta_desc,
            "inLanguage" => "ko-KR",
            "isPartOf" => array("@id" => $schema_base_url . "/#dentist"),
            "about" => array("@id" => $schema_base_url . "/#dentist")
        ),
        array(
            "@type" => "BreadcrumbList",
            "itemListElement" => array(
                array(
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "홈",
                    "item" => $schema_base_url . "/"
                ),
                array(
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "치과 진료정보",
                    "item" => $page_full_url
                )
            )
        ),
        array(
            "@type" => "FAQPage",
            "mainEntity" => $faq_schema_entities
        )
    )
);

$custom_json_ld = json_encode($structured_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/head.php";
?>

<body>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/blank.php"; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/skip.php"; ?>

<div id="wrap">

    <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/header.php"; ?>

    <main id="container" class="medinfo_main">
        <!-- 페이지 헤더 -->
        <section class="medinfo_hero">
            <div class="medinfo_inner">
                <nav class="medinfo_breadcrumb" aria-label="현재 위치">
                    <a href="/index.php">홈</a>
                    <span aria-hidden="true">›</span>
                    <span>치과 진료정보</span>
                </nav>
                <span class="medinfo_eyebrow">SAENGSAENG DENTAL CLINIC · MEDICAL INFORMATION</span>
                <h1>생생치과 진료정보 종합 안내</h1>
                <p class="medinfo_hero_lead">
                    광주광역시 서구 상무지구에 위치한 생생치과의원의 의료진 자격, 주요 진료 분야, 디지털 진단 및 보조 장비,
                    감염관리 절차, 내원 안내를 투명하고 정확하게 정리한 종합 의료정보 페이지입니다.
                </p>

                <div class="medinfo_facts">
                    <div class="medinfo_fact_item">
                        <span class="medinfo_fact_label">의료기관명</span>
                        <span class="medinfo_fact_val">생생치과의원</span>
                    </div>
                    <div class="medinfo_fact_item">
                        <span class="medinfo_fact_label">대표원장 · 전문과목</span>
                        <span class="medinfo_fact_val">박현우 원장 (통합치의학과 전문의)</span>
                    </div>
                    <div class="medinfo_fact_item">
                        <span class="medinfo_fact_label">소재지</span>
                        <span class="medinfo_fact_val">광주 서구 상무중앙로 7, 4층 401호</span>
                    </div>
                    <div class="medinfo_fact_item">
                        <span class="medinfo_fact_label">예약 및 문의전화</span>
                        <span class="medinfo_fact_val">062-382-0275</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 섹션 앵커 내비게이션 -->
        <nav class="medinfo_toc" aria-label="진료정보 목차">
            <div class="medinfo_inner">
                <ul class="medinfo_toc_list">
                    <li><a href="#intro">01. 기본정보</a></li>
                    <li><a href="#doctor">02. 대표원장</a></li>
                    <li><a href="#departments">03. 진료분야</a></li>
                    <li><a href="#equipment">04. 의료장비</a></li>
                    <li><a href="#implant">05. 임플란트</a></li>
                    <li><a href="#preservation">06. 자연치아·신경치료</a></li>
                    <li><a href="#infection">07. 감염관리</a></li>
                    <li><a href="#faq">08. FAQ</a></li>
                    <li><a href="#location">09. 진료시간·위치</a></li>
                    <li><a href="#columns">10. 전문칼럼</a></li>
                </ul>
            </div>
        </nav>

        <!-- 01. 생생치과 소개 및 기본정보 -->
        <section id="intro" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 01</span>
                        <h2>생생치과 소개 및 기본정보</h2>
                        <p class="medinfo_sec_sub">상무지구 한자리에서 13년간 치아 보존과 책임 진료를 원칙으로 진료해 온 의료기관입니다.</p>
                    </div>
                    <a href="/contents/a_type/a_3.php" class="medinfo_more_link">병원 둘러보기 →</a>
                </div>

                <div class="medinfo_intro_grid">
                    <dl class="medinfo_dl">
                        <dt>의료기관명</dt>
                        <dd>생생치과의원</dd>
                        <dt>대표원장</dt>
                        <dd>박현우 (보건복지부 인증 통합치의학과 전문의)</dd>
                        <dt>진료 연혁</dt>
                        <dd>상무지구 한자리에서 13년간 지속 진료 (평생주치의 사후관리 지향)</dd>
                        <dt>주소</dt>
                        <dd>광주광역시 서구 상무중앙로 7, 4층 401호 (상무역 4번 출구 인근 상무타워 4층)</dd>
                        <dt>전화번호</dt>
                        <dd>062-382-0275</dd>
                        <dt>주요 진료분야</dt>
                        <dd>임플란트, 치아교정(전체·부분교정), 심미치료(치아성형·미백·잇몸성형), 자연치아 보존·신경치료·일반진료</dd>
                        <dt>진료 공간 특징</dt>
                        <dd>환자 심리를 고려한 미술작품 전시 진료 공간 운영</dd>
                    </dl>

                    <div class="medinfo_philo_box">
                        <h3>생생치과의 핵심 진료 원칙</h3>
                        <ul class="medinfo_bullet">
                            <li><strong>자연치아 보존 우선:</strong> 발치와 임플란트를 바로 선택하기 전에 자연치아를 살릴 수 있는 보존적 치료 방법을 우선적으로 검토합니다.</li>
                            <li><strong>필요한 진료만 계획:</strong> 3D CT와 구강 촬영 등 정밀 진단 자료를 기반으로 과잉진료를 지양하고 꼭 필요한 치료 계획을 수립합니다.</li>
                            <li><strong>대표원장 직접 상담·진료:</strong> 진단부터 치료 계획 안내, 시술과 사후 관리까지 박현우 대표원장이 직접 책임지고 진료합니다.</li>
                            <li><strong>장기 유지관리 중시:</strong> 치료 완료 이후에도 정기 검진과 평생주치의 관리 시스템을 통해 구강 상태를 지속적으로 점검합니다.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 02. 대표원장 소개 및 전문의 자격, 주요 약력 -->
        <section id="doctor" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 02</span>
                        <h2>대표원장 소개 및 전문의 자격·주요 약력</h2>
                        <p class="medinfo_sec_sub">통합치의학과 전문의 박현우 대표원장이 직접 상담하고 진료합니다.</p>
                    </div>
                    <a href="/contents/a_type/a_1.php" class="medinfo_more_link">의료진 소개 자세히 보기 →</a>
                </div>

                <div class="medinfo_doctor_grid">
                    <div class="medinfo_doctor_photo">
                        <img src="/images/main_sub_bg_02.png" alt="생생치과의원 박현우 대표원장">
                    </div>

                    <div class="medinfo_doctor_info">
                        <span class="medinfo_doctor_role">대표원장 · 통합치의학과 전문의</span>
                        <h3>박현우 대표원장</h3>
                        <p class="medinfo_doctor_quote">
                            지속적인 연구와 풍부한 임상 경험을 바탕으로 환자 개개인의 구강 상태와 성향,
                            치료 여건을 종합적으로 고려한 맞춤형 치료 계획을 제시합니다.
                        </p>

                        <ul class="medinfo_career_list">
                            <li>보건복지부 인증 전문의 (통합치의학과)</li>
                            <li>전) 동서하나로치과 대표원장</li>
                            <li>현) 전남대학교 치의학전문대학원 외래 교수</li>
                            <li>(사)대한치과교정연구회 정회원</li>
                            <li>MTA 부분교정 프로슈머</li>
                            <li>TTM교정연구회 정회원</li>
                            <li>TMD임상연구회 정회원</li>
                            <li>듀플로 임플란트 임상자문의</li>
                            <li>스누콘 임플란트 임상자문의</li>
                            <li>메가젠 임플란트 임상자문의</li>
                            <li>오스템 임플란트 임상자문의</li>
                            <li>SNUC abutment system 프로슈머</li>
                            <li>물방울 laser 프로슈머</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 03. 주요 진료 분야 -->
        <section id="departments" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 03</span>
                        <h2>주요 진료 분야</h2>
                        <p class="medinfo_sec_sub">자연치아 보존부터 임플란트, 교정, 심미치료까지 단계별 진료 안내 페이지와 연결됩니다.</p>
                    </div>
                </div>

                <div class="medinfo_dept_grid">
                    <article class="medinfo_card">
                        <div>
                            <h3>임플란트</h3>
                            <p class="medinfo_card_desc">
                                자연치아 보존이 어려운 경우 3D CT 진단과 디지털 데이터를 기반으로 식립 계획을 세우고,
                                개인 맞춤형 지대주와 지르코니아 보철을 적용합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>1:1 예약제 기반 시술 시간 확보</li>
                                <li>SNUC 임플란트·블루다이아몬드 임플란트</li>
                                <li>만 65세 이상 건강보험 적용 안내</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/c_type/c_1.php">생생임플란트</a>
                            <a href="/contents/c_type/c_3.php">안전한 수술시스템</a>
                            <a href="/contents/c_type/c_4.php">수술 후 관리</a>
                            <a href="/contents/c_type/c_5.php">건강보험혜택</a>
                        </div>
                    </article>

                    <article class="medinfo_card">
                        <div>
                            <h3>치아교정</h3>
                            <p class="medinfo_card_desc">
                                정밀 교정 진단을 통해 교합력과 얼굴 전체의 균형을 고려하며,
                                전체교정과 앞니 부분교정 중 구강 구조에 적합한 장치를 선택합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>전체교정: 메탈·세라믹·클리피씨</li>
                                <li>부분교정: 투명교정·MTA 교정</li>
                                <li>고정식·가철식 유지장치 사후관리</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/d_type/d_1.php">생생치과 교정</a>
                            <a href="/contents/d_type/d_2.php">교정정밀 진단</a>
                            <a href="/contents/d_type/d_3.php">교정장치 종류</a>
                            <a href="/contents/d_type/d_4.php">유지관리</a>
                        </div>
                    </article>

                    <article class="medinfo_card">
                        <div>
                            <h3>심미치료</h3>
                            <p class="medinfo_card_desc">
                                치아 형태·색상뿐 아니라 치아와 잇몸의 조화 및 기능적 건강을 함께 고려해
                                최소 삭제 원칙을 바탕으로 심미 보철과 미백 진료를 시행합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>치아성형: 라미네이트·올세라믹</li>
                                <li>착색도에 따른 전문가 치아미백</li>
                                <li>치은절제술 기반 잇몸성형</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/e_type/e_1.php">생생심미치료</a>
                            <a href="/contents/e_type/e_2.php">치아성형</a>
                            <a href="/contents/e_type/e_3.php">우윳빛 치아미백</a>
                            <a href="/contents/e_type/e_4.php">잇몸성형</a>
                        </div>
                    </article>

                    <article class="medinfo_card">
                        <div>
                            <h3>자연치아 살리기 · 일반진료</h3>
                            <p class="medinfo_card_desc">
                                충치·치수염·잇몸질환 진행 단계에 맞춰 치아를 보존하는 치료를 우선하며,
                                예방 중심 스케일링과 매복 사랑니 발치 진료를 제공합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>플라젠(PLAZEN) 활용 신경치료</li>
                                <li>단계별 충치(레진·인레이·크라운)</li>
                                <li>사랑니 발치 및 연 1회 보험 스케일링</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/f_type/f_1.php">자연치아 보존</a>
                            <a href="/contents/f_type/f_2.php">플라젠신경치료</a>
                            <a href="/contents/f_type/f_3.php">충치치료</a>
                            <a href="/contents/f_type/f_4.php">사랑니발치</a>
                            <a href="/contents/f_type/f_5.php">스케일링</a>
                        </div>
                    </article>

                    <article class="medinfo_card">
                        <div>
                            <h3>환자중심 진료 시스템</h3>
                            <p class="medinfo_card_desc">
                                대표원장 1:1 설명과 공감 상담을 기반으로 환자가 치료 과정과 예상 결과를 충분히 이해하고
                                안심할 수 있는 진료 환경을 운영합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>구강 촬영 기반 1:1 맞춤 상담</li>
                                <li>1인 1기구 고압증기 멸균 감염관리</li>
                                <li>단골 주치의 장기 유지관리</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/b_type/b_1.php">1:1 맞춤케어</a>
                            <a href="/contents/b_type/b_3.php">소통과 공감</a>
                            <a href="/contents/b_type/b_4.php">엄격한 감염관리</a>
                            <a href="/contents/b_type/b_5.php">평생주치의</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- 04. 의료장비 및 디지털 진료 시스템 -->
        <section id="equipment" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 04</span>
                        <h2>의료장비 및 디지털 진료 시스템</h2>
                        <p class="medinfo_sec_sub">정밀 진단과 환자 편의, 위생 관리를 위해 도입·활용 중인 실제 보유 장비 안내입니다.</p>
                    </div>
                    <a href="/contents/b_type/b_2.php" class="medinfo_more_link">디지털 진료시스템 보기 →</a>
                </div>

                <div class="medinfo_equip_grid">
                    <article class="medinfo_equip_card">
                        <div class="medinfo_equip_thumb">
                            <img src="/images/b02_bg01.jpg" alt="생생치과 i700 3D 디지털 구강 스캐너">
                        </div>
                        <div class="medinfo_equip_body">
                            <h3>i700 3D 구강 스캐너</h3>
                            <p>치아와 잇몸 상태를 3D로 스캔하여 구강 데이터를 신속하고 명확하게 채득하는 디지털 구강 카메라 장비입니다.</p>
                            <ul class="medinfo_bullet">
                                <li>고무 인상재 본뜨기 대비 편안한 스캔 과정</li>
                                <li>고온 멸균(오토클레이브) 가능한 스캐너 팁</li>
                            </ul>
                        </div>
                    </article>

                    <article class="medinfo_equip_card">
                        <div class="medinfo_equip_thumb">
                            <img src="/images/b02_bg02.jpg" alt="생생치과 3D CT 디지털 영상 진단 장비">
                        </div>
                        <div class="medinfo_equip_body">
                            <h3>3D CT 정밀 진단 장비</h3>
                            <p>치아, 잇몸뼈, 신경 위치와 인접 치아와의 각도·거리를 3차원 입체 영상으로 확인하는 영상 진단 장비입니다.</p>
                            <ul class="medinfo_bullet">
                                <li>임플란트, 사랑니 발치, 치아교정 계획 수립에 활용</li>
                                <li>신속한 촬영으로 환자의 검사 편의성 고려</li>
                            </ul>
                        </div>
                    </article>

                    <article class="medinfo_equip_card">
                        <div class="medinfo_equip_thumb">
                            <img src="/images/b02_bg03.jpg" alt="생생치과 무통마취 시스템 NoPain">
                        </div>
                        <div class="medinfo_equip_body">
                            <h3>무통마취 시스템 (NoPain)</h3>
                            <p>마취액 주입 압력과 속도를 정밀하게 제어해 국소 부위에 소량씩 천천히 주입할 수 있는 마취 보조 장비입니다.</p>
                            <ul class="medinfo_bullet">
                                <li>주사 시 급격한 압력 변화로 인한 통증 부담 완화 지원</li>
                                <li>치과 공포가 있거나 소아 환자 시술 협조도 고려</li>
                            </ul>
                        </div>
                    </article>

                    <article class="medinfo_equip_card">
                        <div class="medinfo_equip_thumb">
                            <img src="/images/plazen_device.png" alt="생생치과 플라젠 PLAZEN 신경치료 의료기기">
                        </div>
                        <div class="medinfo_equip_body">
                            <h3>플라젠(PLAZEN) 3D RCT 시스템</h3>
                            <p>근관 성형·세척·충전 등 표준 근관치료를 우선 시행하면서 근관 내부 위생 관리를 돕는 저온 플라즈마 보조 장비입니다.</p>
                            <ul class="medinfo_bullet">
                                <li>복잡한 구조와 미세한 근관 치료 시 보조 활용</li>
                                <li>진료 계획에 따라 내원 횟수 및 시술 부담 완화 지원</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- 05. 임플란트 진단·수술·사후관리 시스템 -->
        <section id="implant" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 05</span>
                        <h2>임플란트 진단 · 수술 · 사후관리 시스템</h2>
                        <p class="medinfo_sec_sub">정확한 사전 진단부터 맞춤형 보철, 수술 후 정기검진까지 체계적으로 진행합니다.</p>
                    </div>
                    <a href="/contents/c_type/c_1.php" class="medinfo_more_link">임플란트 자세히 보기 →</a>
                </div>

                <div class="medinfo_step_grid">
                    <div class="medinfo_step_card">
                        <span class="medinfo_step_badge">STEP 01 · 정밀 진단</span>
                        <h3>3D CT 분석 및 1:1 상담</h3>
                        <p>3차원 CT와 디지털 스캔 데이터를 통해 골조직, 신경 위치, 인접 치아 각도를 파악하고 대표원장이 직접 1:1 상담으로 계획을 세웁니다.</p>
                    </div>
                    <div class="medinfo_step_card">
                        <span class="medinfo_step_badge">STEP 02 · 맞춤 식립</span>
                        <h3>1:1 예약제 · 맞춤 보철</h3>
                        <p>수술 당일 충분한 진료 시간을 확보해 진행하며, 개인 맞춤형 지대주와 생체 친화적 지르코니아 보철, SNUC·블루다이아몬드 임플란트를 상태에 맞게 적용합니다.</p>
                    </div>
                    <div class="medinfo_step_card">
                        <span class="medinfo_step_badge">STEP 03 · 위생 환경</span>
                        <h3>1인 1기구 멸균 시스템</h3>
                        <p>구강 내 사용되는 모든 수술 기구는 고압증기 멸균 후 개별 패킹하여 사용하며, 석션팁 등 일회용 기구는 1회 사용 후 폐기합니다.</p>
                    </div>
                    <div class="medinfo_step_card">
                        <span class="medinfo_step_badge">STEP 04 · 사후 관리</span>
                        <h3>정기검진 및 평생주치의 관리</h3>
                        <p>수술 후에도 주기적인 검진과 교합·잇몸 상태 확인을 이어가며 임플란트를 안정적으로 오래 유지할 수 있도록 관리합니다.</p>
                    </div>
                </div>

                <div class="medinfo_notice_bar">
                    <h3>만 65세 이상 임플란트 건강보험 적용 안내</h3>
                    <p>
                        만 65세 이상 건강보험 가입자 중 부분 무치악 환자는 본인부담률 30%로 앞니·어금니 구분 없이 1인당 평생 최대 2개까지 건강보험 임플란트 혜택을 적용받을 수 있습니다.
                        (2025년 2월부터 지르코니아 보철 건강보험 적용 안내 포함 · <a href="/contents/c_type/c_5.php">건강보험 혜택 상세 보기</a>)
                    </p>
                </div>
            </div>
        </section>

        <!-- 06. 자연치아 보존 및 플라젠 신경치료 -->
        <section id="preservation" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 06</span>
                        <h2>자연치아 보존 및 플라젠 신경치료</h2>
                        <p class="medinfo_sec_sub">발치 전 치아를 살릴 수 있는 모든 보존적 치료를 우선적으로 검토합니다.</p>
                    </div>
                    <a href="/contents/f_type/f_2.php" class="medinfo_more_link">플라젠 신경치료 보기 →</a>
                </div>

                <div class="medinfo_two_col">
                    <div class="medinfo_panel">
                        <h3>단계별 자연치아 보존 원칙</h3>
                        <p>
                            치아가 손상되었을 때 곧바로 발치하기보다 자연치아의 기능과 구조를 지키는 치료를 먼저 시행합니다.
                            정기 스케일링을 통한 잇몸 관리를 기본으로, 손상 정도에 따라 충치치료(레진·인레이·크라운), 신경치료, 치경부 마모증 치료, 치아재식술을 단계적으로 고려합니다.
                        </p>
                        <ul class="medinfo_bullet">
                            <li><strong>1단계:</strong> 치아 기능 회복을 위한 정밀 신경치료</li>
                            <li><strong>2단계:</strong> 법랑질·상아질·치수 진행 단계에 맞춘 충치 치료</li>
                            <li><strong>3단계:</strong> 치경부 마모증 및 치주 상태 보존 관리</li>
                        </ul>
                        <div class="medinfo_sublinks">
                            <a href="/contents/f_type/f_1.php">자연치아 보존 자세히 보기</a>
                            <a href="/contents/f_type/f_3.php">충치 단계별 치료 보기</a>
                        </div>
                    </div>

                    <div class="medinfo_panel">
                        <h3>플라젠(PLAZEN) 활용 신경치료</h3>
                        <p>
                            깊은 충치, 치아 균열, 잇몸 염증 또는 외상으로 치수(신경·혈관 조직)에 염증이 발생한 경우 근관치료가 필요합니다.
                            생생치과는 근관 성형·세척·충전으로 이어지는 표준 근관치료를 우선 시행하며, 플라젠 장비를 보조적으로 활용해 미세한 근관 관리와 치료 부담 완화를 도모합니다.
                        </p>
                        <ul class="medinfo_bullet">
                            <li>감염 치수 확인 및 손상 신경조직 제거</li>
                            <li>표준 근관 세척·소독 및 저온 플라즈마(PLAZEN) 보조 위생 관리</li>
                            <li>생체 친화 재료를 이용한 근관 충전 마무리 및 보철 보호</li>
                        </ul>
                        <div class="medinfo_sublinks">
                            <a href="/contents/f_type/f_2.php">플라젠 신경치료 상세 안내</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 07. 환자 중심 진료 및 감염관리 시스템 -->
        <section id="infection" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 07</span>
                        <h2>환자 중심 진료 및 감염관리 시스템</h2>
                        <p class="medinfo_sec_sub">1:1 공감 상담과 1인 1기구·고압증기 멸균 기준으로 안전한 진료 환경을 유지합니다.</p>
                    </div>
                    <a href="/contents/b_type/b_4.php" class="medinfo_more_link">감염관리 시스템 보기 →</a>
                </div>

                <div class="medinfo_panel">
                    <h3>체계적인 감염 예방 기준 및 핸드피스 멸균 5단계</h3>
                    <p>
                        환자 간 교차 감염을 예방하기 위해 모든 환자에게 개별 멸균된 기구를 사용하는 '1인 1기구 원칙'을 준수하며,
                        정수·정화 수질 관리 시스템과 대기실·진료실 소독 관리, 지속적인 직원 감염 예방 교육을 시행하고 있습니다.
                    </p>
                    <ul class="medinfo_flow_list">
                        <li>
                            <strong>01. 1차 표면 소독</strong>
                            <span>소독용 알코올을 사용하여 외부 오염 물질 제거</span>
                        </li>
                        <li>
                            <strong>02. 2차 살균 처리</strong>
                            <span>살균액을 활용해 남아 있는 세균을 철저히 제거</span>
                        </li>
                        <li>
                            <strong>03. 세척 · 개별 포장</strong>
                            <span>흐르는 물로 살균 성분 제거 후 위생적 개별 포장 진행</span>
                        </li>
                        <li>
                            <strong>04. 3차 고압증기 멸균</strong>
                            <span>멸균기를 이용해 고압증기 멸균 완료 및 완전 건조</span>
                        </li>
                        <li>
                            <strong>05. 전용 보관 관리</strong>
                            <span>소독 및 멸균 완료 기구를 전용 보관함에 위생 보관</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 08. 자주 묻는 질문 (FAQ) -->
        <section id="faq" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 08</span>
                        <h2>자주 묻는 질문 (FAQ)</h2>
                        <p class="medinfo_sec_sub">진료 방식, 시간·주차, 건강보험 적용, 감염관리에 대해 자주 묻는 질문과 답변입니다.</p>
                    </div>
                </div>

                <div class="medinfo_faq_list">
                    <?php foreach ($faq_items as $idx => $faq) { ?>
                    <details class="medinfo_faq_item"<?php echo ($idx === 0) ? ' open' : ''; ?>>
                        <summary><?php echo htmlspecialchars($faq["q"], ENT_QUOTES, "UTF-8"); ?></summary>
                        <div class="medinfo_faq_ans">
                            <?php echo htmlspecialchars($faq["a"], ENT_QUOTES, "UTF-8"); ?>
                        </div>
                    </details>
                    <?php } ?>
                </div>
            </div>
        </section>

        <!-- 09. 진료시간, 위치, 주차 및 예약 안내 -->
        <section id="location" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 09</span>
                        <h2>진료시간 · 위치 · 주차 및 예약 안내</h2>
                        <p class="medinfo_sec_sub">평일 및 주말(토·일요일) 진료시간과 상무지구 오시는 길, 주차 이용 안내입니다.</p>
                    </div>
                    <a href="/contents/a_type/a_2.php" class="medinfo_more_link">진료안내/오시는길 자세히 보기 →</a>
                </div>

                <div class="medinfo_table_wrap">
                    <table class="medinfo_table">
                        <tbody>
                            <tr>
                                <th scope="row">평일 (월~금)</th>
                                <td>오전 09:00 ~ 오후 06:00</td>
                                <th scope="row">점심시간</th>
                                <td>오후 12:30 ~ 오후 02:00</td>
                            </tr>
                            <tr>
                                <th scope="row">토요일</th>
                                <td>오전 09:00 ~ 오후 01:00</td>
                                <th scope="row">일요일</th>
                                <td>오전 10:00 ~ 오후 01:00 (공휴일 휴진)</td>
                            </tr>
                            <tr>
                                <th scope="row">병원 위치</th>
                                <td colspan="3">광주광역시 서구 상무중앙로 7, 4층 401호 (지하철 상무역 4번 출구, 상무타워 스타벅스 건물 4층)</td>
                            </tr>
                            <tr>
                                <th scope="row">주차 안내</th>
                                <td colspan="3">건물 뒤편 지하 1·2층 이용 가능 (토·일요일 여유) · 건물 만차 시 세정아울렛 주차 이용 (주차비 일부 지원)</td>
                            </tr>
                            <tr>
                                <th scope="row">예약 · 상담</th>
                                <td colspan="3">전화 <a href="tel:062-382-0275">062-382-0275</a> · 네이버 예약 · 카카오톡 1:1 상담 가능</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="medinfo_cta_row">
                    <a href="https://naver.me/59v3NWES" target="_blank" rel="noopener noreferrer" class="medinfo_btn_primary">네이버 예약 바로가기</a>
                    <a href="http://pf.kakao.com/_sUMxfn" target="_blank" rel="noopener noreferrer" class="medinfo_btn_sub">카카오톡 상담하기</a>
                    <a href="https://place.map.kakao.com/267624748" target="_blank" rel="noopener noreferrer" class="medinfo_btn_sub">카카오맵 위치 보기</a>
                </div>
            </div>
        </section>

        <!-- 10. 전문칼럼 영역 (추후 확장 예정) -->
        <section id="columns" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 10</span>
                        <h2>전문칼럼 영역 (추후 확장 예정)</h2>
                        <p class="medinfo_sec_sub">생생치과의 임상 기준과 환자분들이 궁금해하시는 구강질환 정보를 원장님 칼럼 형태로 순차 확장할 예정입니다.</p>
                    </div>
                    <a href="/board/event/list.php" class="medinfo_more_link">기존 구강건강정보 보기 →</a>
                </div>

                <div class="medinfo_col_grid">
                    <article class="medinfo_col_card">
                        <span class="medinfo_col_tag">게시 예정 · 보존/신경</span>
                        <h3>자연치아 보존을 우선하는 기준과 신경치료 시기</h3>
                        <p>법랑질·상아질·치수염 단계별 증상 차이와 근관치료 과정에서 고려해야 할 관리 기준을 다룰 예정입니다.</p>
                    </article>
                    <article class="medinfo_col_card">
                        <span class="medinfo_col_tag">게시 예정 · 임플란트</span>
                        <h3>3D CT 정밀 진단과 수술 후 장기 유지관리의 중요성</h3>
                        <p>임플란트 식립 전 골조직·신경 위치 확인과 맞춤형 보철 선택, 정기검진 주기에 대한 안내를 준비 중입니다.</p>
                    </article>
                    <article class="medinfo_col_card">
                        <span class="medinfo_col_tag">게시 예정 · 교정/감염</span>
                        <h3>전체교정과 앞니 부분교정 선택 기준 · 멸균 관리</h3>
                        <p>구강 구조에 따른 교정 장치 비교, 교정 후 유지장치 관리 및 치과 기구 멸균 절차를 안내할 예정입니다.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/footer.php"; ?>

</div>

</body>
</html>

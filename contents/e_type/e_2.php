<?include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";?>
<?include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";?>

<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/head.php";?>

<body>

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
    <!--visual-->
    <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/visual.php";?>
    <!--//visual-->
    <!--lnb-->
    <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/lnb.php";?>
    <!--//lnb-->

	<!--container-->
	<div id="container">
        <!--inner-->
        <div class="inner">

    		<!--title-->
            <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/title.php";?>
    		<!--//title-->
            <section class="content wow fadeInUp">
                <div class="d_01_textbox">
                    <h3>내 치아에 알맞는 치료로 만족스러운 메이크오버</h3>
                    <p>심미 치료는 개인의 치아 형태, 색상, 얼굴 조화까지 고려해 진행해야 하므로</br>
                    경험 많은 의료진의 정확한 진단과 맞춤형 계획이 중요합니다. 
                    </p>
                    <img src="/images/e02_bg01.jpg" alt="image">
                </div>   
            </section>

            <!--content-->
            <section class="content wow fadeInUp">
                <div class="e_02_textbox">
                    <h3>치료 방법에 대한 선택</h3>
                    <p>생생치과는 첨단 기술과 정밀 진단 장비를 활용한 최첨단 심미 치료를 제공합니다.</br>
                        단순한 미적 개선을 넘어, 치아와 잇몸의 조화를 고려한 건강한 치료를 최우선으로 하여</br>
                        기능성과 아름다움을 동시에 완성합니다.
                    </p>
                </div>
                <div class="sub_wrap">
                    <ul class="care_and_list">
                        <li class="wow fadeInLeft">
                            <img src="/images/e02_btn01.png" alt="img">
                            <p class="dental_de_box">
                                <strong class="dental_de_box_title">라미네이트</strong>
                                <span class="dental_de_text">치아 표면을 최소한으로 삭제한 후,얇은 세라믹 박편을 부착하는 방식 </span>
                                <p class="care_best">추천대상</p>
                                <span class="dental_de_textbox">
                                    ∨ 앞니가 작거나 벌어져 있는 경우</br>
                                    ∨ 충치나 외상으로 인한 손상이 적은 경우</br>
                                    ∨ 배열과 형태는 정상적이나 치아 변색이 심한 경우
                                </span>
                            </p>
                        </li>
                        <li class="and wow fadeInUp">
                            <p>
                                VS
                            </p>
                        </li>
                        <li class="wow fadeInRight">
                        <img src="/images/e02_btn02.png" alt="img">
                            <p class="dental_de_box">
                                <strong class="dental_de_box_title">올세라믹</strong>
                                <span class="dental_de_text">고품질 세라믹 소재를 사용해 치아 전체를 감싸는
                                방식으로 강도와 심미성을 동시에 갖춘 치료입니다.
                                 </span>
                                <p class="care_best">추천대상</p>
                                <span class="dental_de_textbox">
                                    ∨ 앞니가 돌출되었거나 치열이 불규칙한 경우</br>
                                    ∨ 심한 충치로 인해 치아 손상이 큰 경우</br>
                                    ∨ 사고 등으로 치아가 부러진 경우
                                </span>
                            </p>
                        </li>
                    </ul>
                </div>
            </section>

            <section class="content wow fadeInUp">
                <div class="e_02_textbox">
                    <h3>생생치과만의 차별화된 Point</h3>
                    <p>아름다운 미소는 단순히 고른 치열만으로 완성되지 않습니다.</br>
                        동일한 치아 디자인을 적용하는 것이 아니라, 개인별 특성을 고려한 맞춤 솔루션이 필요합니다.</br>
                        생생치과는 치아 배열, 모양, 색상, 잇몸 노출 정도까지 정밀하게 분석하여 자연스러운 앞니 디자인을 완성합니다.
                    </p>
                </div>
                <div class="sub_wrap">
                    <ul class="doc_text_img">
                        <li class="impl_text wow fadeInUp">
                            <img src="/images/e02_btn03.png" alt="img">
                            <p>얼굴의 조화를 고려한 정밀 진단</p>
                        </li>

                        <li class="impl_text wow fadeIndown">
                            <img src="/images/e02_btn04.png" alt="img">
                            <p>개개인에 최적화된 황금비율 적용</p>
                        </li>

                        <li class="impl_text wow fadeInUp">
                            <img src="/images/e02_btn05.png" alt="img">
                            <p>치료 후 정기 관리로 오랜 유지</p>
                        </li>
                    </ul>
                </div>
            </section>
            <!--//content-->

        </div>
        <!--//inner-->
    </div>
    <!--//container-->
    <div class="sub_footer">
        <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/sub-footer.php";?>
        <!--//footer-->
    </div>

    <!--footer-->
    <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/footer.php";?>
    <!--//footer-->

</div>
<!--//wrap-->

</body>
</html>

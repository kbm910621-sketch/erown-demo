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
                    <h3>임플란트가 필요한 경우</h3>
                    <p>임플란트 치료는 자연치아 보존을 최우선으로 고려하며,</br>
                    치아를 살릴 수 있는 모든 방법을 시도한 후 최후의 선택지로 진행됩니다
                    </p>
                    <img src="/images/c02_bg01.jpg" alt="image">
                </div>   
            </section>
            <!--content-->


            <section class="content_c02 wow fadeInUp">

                <div class="sub_wrap">
                    <ul class="doc_text">
                        <li class="wow fadeInLeft">
                            <img src="/images/c02_btn01.jpg" alt="">
                            <p>
                                <span>외상으로 인해 치아가</br> 빠지거나 파절된 경우</span>
                            </p>
                        </li>
                        <li class="wow fadeIndown">
                            <img src="/images/c02_btn02.jpg" alt="">
                            <p>
                                <span>심한 충치 또는 잇몸 질환으로</br>치아 기능이 회복 불가능한 경우</span>
                            </p>
                        </li>
                        <li class="wow fadeInUp">
                            <img src="/images/c01_btn03.jpg" alt="">
                            <p>
                                <span>기존의 틀니나 브릿지가</br> 불편하여 보다 안정적인 대체 치료가 필요한 경우</span>
                            </p>
                        </li>
                    </ul>
                </div>
                <!--//inne-->
            </section>
            <!--//content-->
            <section class="content wow fadeInUp">
                <div class="d_01_textbox">
                    <h3>임플란트 꼭 해야 할까요?</h3>
                    <p>치아 발치 후 즉시 임플란트가 필요한 이유는 결손된 치아를 방치할 경우</br>
                    주변 치아의 이동, 교합 변화, 잇몸 조직 손상 등 다양한 구강 건강 문제로 이어질 수 있기 때문입니다.
                    </p>
                </div>
                
                <div class="c_02_sub_wrap">
                    <ul class="c_02_imgbox_list">
                        <li class="wow fadeInUp">
                            <div class="c_02_imgbox">
                                <img src="/images/c02_btn04.jpg" alt="img">
                                <p class="label">01</p>

                            </div>
                            
                            <div class="c_02_textbox">
                                <p>
                                    <span>인접 치아들이 빈 공간으로
                                        쏠리게 되면서 치열이 흐트러지고
                                        치아 사이가 벌어지게 됩니다.</span>
                                </p>
                            </div>
                        </li>
                        <li class="wow fadeInDown">
                            <div class="c_02_imgbox">
                                <img src="/images/c02_btn05.jpg" alt="img">
                                <p class="label">02</p>

                            </div>
                            
                            <div class="c_02_textbox">
                                <p>
                                    <span>발치 공간에 음식물 찌꺼기가
                                        남아있게 되면서 풍치나 충치가
                                        발생할 수 있습니다.
                                    </span>
                                </p>
                            </div>
                        </li>
                        <li class="wow fadeInUp">
                            <div class="c_02_imgbox">
                                <img src="/images/c02_btn06.png" alt="img">
                                <p class="label">03</p>

                            </div>
                            
                            <div class="c_02_textbox">
                                <p>
                                    <span>한쪽으로만 씹게 되면서
                                    턱관절 질환이나 안면비대칭까지
                                    유발할 수 있습니다.
                                    </span>
                                </p>
                            </div>
                        </li>
                        <li class="wow fadeInDown">
                            <div class="c_02_imgbox">
                                <img src="/images/c02_btn07.jpg" alt="img">
                                <p class="label">04</p>

                            </div>
                            
                            <div class="c_02_textbox">
                                <p>
                                    <span>빠진 치아를 방치하게 될 경우
                                    시간이 지나면서 점차 잇몸 및 
                                    잇몸뼈가 무너져 내립니다.
                                    </span>
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

        </div>
        <!--//inner-->
    </div>
    <!--//container-->
    <div class="sub_footer">
        <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/sub-footer.php";?>
    </div>
    <!--footer-->
    <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/footer.php";?>
    <!--//footer-->

</div>
<!--//wrap-->

</body>
</html>

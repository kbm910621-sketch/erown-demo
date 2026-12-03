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

            <!--content-->
            <section class="content wow fadeInUp">
                <div class="d_01_textbox">
                    <h3>치아도 사람마다 다릅니다.</h3>
                    <p>개개인의 구강 상태를 정확히 분석해 과잉진료 걱정을 덜어드리며,</br>
                        필요한 진료만을 계획합니다.
                    </p>
                    <img src="/images/b01_bg01.jpg" alt="image">
                </div>        

                
            </section>
            <!--//content-->
            <section class="content_c02 wow fadeInUp">

                <div class="sub_wrap">
                        <ul class="doc_text">
                            <li class="wow fadeInLeft">
                                <img src="/images/a03_btn01.png" alt="">
                                <p>
                                    <span>3D CT와 X-ray 등 정밀한 구강 촬영을 통해 자신의 구강 상태를 쉽고 자세히 확인할 수 있습니다.</span>
                                </p>
                            </li>
                            <li class="wow fadeIndown">
                                <img src="/images/a03_btn02.png" alt="">
                                <p>
                                    <span>대표 원장이 직접 1:1상담을 진행하며, 환자분께 적합한 치료 방법을 안내해드립니다.</span>
                                </p>
                            </li>
                            <li class="wow fadeInUp">
                                <img src="/images/a03_btn03.png" alt="">
                                <p>
                                    <span>치료계획을 세울 때 환자분의 성향과 경제적 상황을 고려하여 최적의 방향을 제시합니다.</span>
                                </p>
                            </li>
                        </ul>
                    </div>
                <!--inner-->
                <!--//inner-->    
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

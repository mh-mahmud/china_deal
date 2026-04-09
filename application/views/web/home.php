<!DOCTYPE HTML>

<head>
    <?php $url_prefix = $this->webspice->settings()->site_url_prefix; ?>
    <title>大兴交易</title>
    <meta name="keywords" content="create from keywords">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
<!-- Google Fonts -->
    
    <link href='http://fonts.googleapis.com/css?family=Quicksand' rel='stylesheet' type='text/css'>

<!-- CSS Files -->
    
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $url_prefix; ?>global/web/style.css">
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $url_prefix; ?>global/web/menu/css/simple_menu.css">
    <!-- <link rel="stylesheet" href="<?php //echo $url_prefix; ?>global/web/css/prettyPhoto.css" type="text/css" media="screen"/> -->
    <link rel="stylesheet" href="<?php echo $url_prefix; ?>global/web/css/nivo-slider.css" type="text/css" media="screen"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $url_prefix; ?>global/web/boxes/css/style5.css" />


    
    <!-- JS Files -->
    
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/jquery.min.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/jquery.eislideshow.js"></script>
    
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/custom.js"></script>
    <script>
                jQuery.noConflict()(function($){
                    $('#ei-slider').eislideshow({
                        animation			: 'center',
                        autoplay			: true,
                        slideshow_interval	: 3000,
                        titlesFactor		: 0
                    });
                });
    </script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/slides/slides.min.jquery.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/cycle-slider/cycle.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/nivo-slider/jquery.nivo.slider.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/tabify/jquery.tabify.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/prettyPhoto/jquery.prettyPhoto.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/twitter/jquery.tweet.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/scrolltop/scrolltopcontrol.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/portfolio/filterable.js"></script>
    <!-- <script type="text/javascript" src="<?php //echo $url_prefix; ?>global/web/js/modernizr/modernizr-2.0.3.js"></script> -->
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/easing/jquery.easing.1.3.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/kwicks/jquery.kwicks-1.5.1.pack.js"></script>
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/swfobject/swfobject.js"></script>
    <!-- FancyBox -->
    <link rel="stylesheet" type="text/css" href="<?php echo $url_prefix; ?>global/web/js/fancybox/jquery.fancybox.css" media="all">
    <script type="text/javascript" src="<?php echo $url_prefix; ?>global/web/js/fancybox/jquery.fancybox-1.2.1.js"></script>


</head>

   <body>

    <div class="header">
        <div id="site_title"><a href="<?php echo $url_prefix; ?>home"><img src="<?php echo $url_prefix; ?>global/web/img/logo.png" /></a></div>

        <!-- Main Menu -->
        <ol id="menu">
            <li class="active_menu_item"><a href="<?php echo $url_prefix; ?>home">Home</a></li>
            <li><a href="<?php echo $url_prefix; ?>about">About Us</a></li>
            <li><a href="<?php echo $url_prefix; ?>policy">Policy</a></li>
            <li><a href="<?php echo $url_prefix; ?>trading_tools">Trading</a></li>
            <li><a href="<?php echo $url_prefix; ?>registration">Registration</a></li>
            <li><a href="<?php echo $url_prefix; ?>login">Log In</a></li>
            <li><a href="<?php echo $url_prefix; ?>contact">Contact</a></li>
        </ol>
    </div><!-- END header -->
    
    <div style="clear:both"></div>

            
            <div class="wrapper">
            
                <div id="ei-slider" class="ei-slider">
                    <ul class="ei-slider-large">
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/1.jpg" alt="image01" />
                            <div class="ei-title">
                                <!-- <h2>Professional</h2> -->
                                <!-- <h3>Lightning Equipment</h3> -->
                            </div>
                        </li>
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/2.jpg" alt="image02" />
                            <div class="ei-title">
                                <!-- <h2>Passionate</h2> -->
                                <!-- <h3>Ballerina</h3> -->
                            </div>
                        </li>
                        <!-- <li>
                            <img src="<?php //echo $url_prefix; ?>global/web/img/large/3.jpg" alt="image03"/>
                            <div class="ei-title">
                                <h2>Tranquility</h2>
                                <h3>in red</h3>
                            </div>
                        </li> -->
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/4.jpg" alt="image04"/>
                            <div class="ei-title">
                                <!-- <h2>Vintage</h2> -->
                                <!-- <h3>Beauty</h3> -->
                            </div>
                        </li>
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/5.jpg" alt="image05"/>
                            <div class="ei-title">
                                <!-- <h2>Mystery</h2> -->
                                <!-- <h3>Woman</h3> -->
                            </div>
                        </li>
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/6.jpg" alt="image06"/>
                            <div class="ei-title">
                                <!-- <h2>In the</h2> -->
                                <!-- <h3>Spotlight</h3> -->
                            </div>
                        </li>
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/7.jpg" alt="image07"/>
                            <div class="ei-title">
                                <!-- <h2>A touch of</h2> -->
									<!-- <h3>Fashion</h3> -->
                            </div>
                        </li>
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/8.jpg" alt="image08"/>
                            <div class="ei-title">
                                <!-- <h2>A touch of</h2> -->
                                    <!-- <h3>Fashion</h3> -->
                            </div>
                        </li>
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/9.jpg" alt="image09"/>
                            <div class="ei-title">
                                <!-- <h2>A touch of</h2> -->
                                    <!-- <h3>Fashion</h3> -->
                            </div>
                        </li>
                        <li>
                            <img src="<?php echo $url_prefix; ?>global/web/img/large/10.jpg" alt="image10"/>
                            <div class="ei-title">
                                <!-- <h2>A touch of</h2> -->
                                    <!-- <h3>Fashion</h3> -->
                            </div>
                        </li>
                    </ul><!-- ei-slider-large -->
                    <ul class="ei-slider-thumbs">
                        <li class="ei-slider-element">Current</li>
                        <li><a href="#">Slide 1</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/1.jpg" alt="thumb01" /></li>
                        <li><a href="#">Slide 2</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/2.jpg" alt="thumb02" /></li>
                        <!-- <li><a href="#">Slide 3</a><img src="<?php //echo $url_prefix; ?>global/web/img/thumbs/3.jpg" alt="thumb03" /></li> -->
                        <li><a href="#">Slide 4</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/4.jpg" alt="thumb04" /></li>
                        <li><a href="#">Slide 5</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/5.jpg" alt="thumb05" /></li>
                        <li><a href="#">Slide 6</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/6.jpg" alt="thumb06" /></li>
                        <li><a href="#">Slide 7</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/7.jpg" alt="thumb07" /></li>
                        <li><a href="#">Slide 8</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/8.jpg" alt="thumb07" /></li>
                        <li><a href="#">Slide 9</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/9.jpg" alt="thumb07" /></li>
                        <li><a href="#">Slide 10</a><img src="<?php echo $url_prefix; ?>global/web/img/thumbs/10.jpg" alt="thumb07" /></li>
                    </ul><!-- ei-slider-thumbs -->
                </div><!-- ei-slider -->

            </div><!-- wrapper -->

            

            <div id="container" style="margin-top: 50px">

            <div class="one-half" style="text-align: justify;">
                <div class="heading_bg"><h2>以年主營業務收入超過</h2></div>
                <p>
                    香港與內地於2003年6月29日簽訂《更緊密經貿關係安排》(CEPA)，其後每年簽訂補充協議。現時，在香港製造並符合CEPA原產地標準的產品，可以零關稅輸入內地。至於目前仍未有原產地規則的貨物，雙方同意每年兩次，按業界提出的申請共同商定其原產地規則。香港服務提供者在多個服務領域可享有優惠待遇進入內地市場；兩地亦已簽署了多項專業資格互認的協議或安排。《關於內地在廣東與香港基本實現服務貿易自由化的協議》於2014年12月18日簽署，並將於2015年3月1日實施。《廣東協議》採用負面清單和正面清單的混合模式，表述廣東省對香港施行的開放措施，開放的深度和闊度都超出以往的廣東先行先試措施。在《廣東協議》基礎上，2015年11月27日再簽署《服務貿易協議》並於2016年6月1日實施，將基本實現服務貿易自由化的地域範圍擴展至內地全境
                </p>
                <p>
                    根据业务处理介质，交易业务可分为两类：基于交易系统的业务和基于非交易系统的业务。在这些类型的业务中，基于交易系统的业务可以根据所使用的业务模型进一步划分为两种业务类型：集中交易业务和交易相关服务。非交易系统业务包括谈判转让，手令创建和取消等。
                </p>
                <p>
                    集中交易是指通过交易系统通过价格查询，报价，拍卖等方式实现证券所有权变更的证券交易所促进业务;交易相关服务是指通过与集中证券交易业务密切相关的交易系统，由证券交易所提供的发行，授权，交易关系和其他相关形式的业务。与通过场外市场提供的类似服务相比，上述基于交易系统的业务具有以下主要差异：（1）通过交易系统提供服务; （2）分配特殊证券代码;和（3）通过经纪商进行交易
                    订单可以通过在现场或成员公司的终端发送到上证所的主要框架。上海证券交易所拥有3600平方米的交易大楼，是亚太地区最大的交易所。此外，国内最大的卫星和光通信网络，可向全国和国外传播实时交易信息，将上海证券交易所与5000多个交易终端连接。
                </p>
            </div>

            <div class="one-half last" style="text-align: justify;">
                <div class="heading_bg"><h2>年消費價格指數平均上升</h2></div>
                <p>
                    近年，內地的非公有制經濟迅速擴大，蓬勃發展。民營企業的地位和經濟貢獻，在1999年3月舉行的第九屆全國人民代表大會中獲得正式肯定。在2010年底，內地約有845,520家私營企業；截至2015年底，民營企業數目已攀升至1,908萬家。
                </p>
                <p>
                    內地自2005年7月21日起改革人民幣匯率機制，實行參考一籃子貨幣進行調節、有管理的浮動匯率制度。當日，人民幣匯率調整為每美元兌8.11元人民幣。2007年5月21日，內地擴大人民幣對美元的浮動區間，由中國人民銀行每個工作日公布的美元交易中間價上下0.3%幅度內浮動擴大至0.5%。2012年4月16日起，浮動區間擴大至1%，2014年3月17日進一步擴大至2%。由於人民銀行調整人民幣匯率中間價形成機制，人民幣兌美元匯率由2015年8月10日的6.2083下跌至13日的6.3982元。2017年2月10日兌美元匯率為6.8774。
                </p>
                <p>
                    中國的外匯儲備在2016年12月底達30,105億美元，為全球之冠。外債方面，2016年6月底為13,893億美元，其中38%為中期或長期債務，62%為短期債務。2015年的償債率為5%
                    现代交易系统支持上证所的无纸交易，每秒钟交易速度超过8000笔。计算机系统根据“价格和时间优先级”的原则自动匹配订单。

                    上证所从周一至周五开盘交易。早上市场会议开始于9:15至9:25的电话拍卖，随后是从9:30至11:30的连续拍卖。在下午市场会议上，连续拍卖从13:00到15:00。在9:30和11:30之间以及在13:00和15:30之间接受块交易的意向订单，而从15:00至15:30接受块交易的执行订单。在15:00至17:00之间接受以特别方式进行的特别区块贸易业务，并且是SSE合格投资者的参与者可以通过拍卖，价格查询在SSE交易室进行现货交易，报价或其他交易方法，交割是无保证的。市场在周六，周日和其他公共假日关闭
                </p>
            </div>

            <div style="clear:both; height: 40px;"></div>

            <div style="margin-top: 20px"></div>
                <!-- board of directories -->
                    <h1>Board Of Directors</h1>

                    <div class="one-fourth">
                        <div class="heading_bg"><h2>Xiùyīng Li</h2></div>
                        <img width="220" src="<?php echo $url_prefix; ?>global/web/img/board/1.jpg" alt="image description" />
                        <ul class="post_meta" style="margin:0">
                            <li class="">Chief Executive Officer (CEO)</li>
                        </ul>
                        <!-- <p>Perquiramus atque ut casus tui ex quae ad te ad suis caelo dicit hoc. Tempore percussus ait est amet consensit cellula rei civibus in modo ad nomine.</p> -->
                    </div>

                    <div class="one-fourth">
                        <div class="heading_bg"><h2>Agostino Torre</h2></div>
                        <img width="220" src="<?php echo $url_prefix; ?>global/web/img/board/2.jpg" alt="image description" />
                        <ul class="post_meta" style="margin:0">
                            <li class="">Managing Director (MD)</li>
                        </ul>
                        <!-- <p>Perquiramus atque ut casus tui ex quae ad te ad suis caelo dicit hoc. Tempore percussus ait est amet consensit cellula rei civibus in modo ad nomine.</p> -->
                    </div>

                    <div class="one-fourth">
                        <div class="heading_bg"><h2>Cheng Wei</h2></div>
                        <img width="220" src="<?php echo $url_prefix; ?>global/web/img/board/3.jpg" alt="image description" />
                        <ul class="post_meta" style="margin:0">
                            <li class="">Chief Financial Officer (CFO)</li>
                        </ul>
                        <!-- <p>Perquiramus atque ut casus tui ex quae ad te ad suis caelo dicit hoc. Tempore percussus ait est amet consensit cellula rei civibus in modo ad nomine.</p> -->
                    </div>

                    <div class="one-fourth last">
                        <div class="heading_bg"><h2>Leidi Zhang</h2></div>
                        <img width="220" src="<?php echo $url_prefix; ?>global/web/img/board/54634.jpg" alt="image description" />
                        <ul class="post_meta" style="margin:0">
                            <li class="">Head of Marketing Department</li>
                        </ul>
                        <!-- <p>Perquiramus atque ut casus tui ex quae ad te ad suis caelo dicit hoc. Tempore percussus ait est amet consensit cellula rei civibus in modo ad nomine.</p> -->
                    </div>
                <!-- end board of directories -->

            <div style="clear:both; height: 40px"></div>

            <div style="margin-top: 20px"></div>

                <!-- payment process -->
                    <h1>We Accept ........</h1>

                    <div class="one-fourth">
                        <!-- <div class="heading_bg"><h2>&nbsp;</h2></div> -->
                        <img width="220" src="<?php echo $url_prefix; ?>global/web/img/payments/1.jpg" alt="image description" style="border: 1px solid gray;padding: 10px" />
                        <ul class="post_meta" style="margin:0">
                            <!-- <li class="">Chief Executive Officer (CEO)</li> -->
                        </ul>
                        <!-- <p>Perquiramus atque ut casus tui ex quae ad te ad suis caelo dicit hoc. Tempore percussus ait est amet consensit cellula rei civibus in modo ad nomine.</p> -->
                    </div>

                    <div class="one-fourth">
                        <!-- <div class="heading_bg"><h2>&nbsp;</h2></div> -->
                        <img width="220" src="<?php echo $url_prefix; ?>global/web/img/payments/5.jpg" alt="image description" style="border: 1px solid gray;padding: 10px" />
                        <ul class="post_meta" style="margin:0">
                            <!-- <li class="">Managing Director (MD)</li> -->
                        </ul>
                        <!-- <p>Perquiramus atque ut casus tui ex quae ad te ad suis caelo dicit hoc. Tempore percussus ait est amet consensit cellula rei civibus in modo ad nomine.</p> -->
                    </div>

                    <div class="one-fourth">
                        <!-- <div class="heading_bg"><h2>&nbsp;</h2></div> -->
                        <img width="220" height="90" src="<?php echo $url_prefix; ?>global/web/img/payments/3.jpg" alt="image description" style="border: 1px solid gray;padding: 10px" />
                        <ul class="post_meta" style="margin:0">
                            <!-- <li class="">Chief Financial Officer (CFO)</li> -->
                        </ul>
                        <!-- <p>Perquiramus atque ut casus tui ex quae ad te ad suis caelo dicit hoc. Tempore percussus ait est amet consensit cellula rei civibus in modo ad nomine.</p> -->
                    </div>

                    <div class="one-fourth last">
                        <!-- <div class="heading_bg"><h2>&nbsp;</h2></div> -->
                        <img width="220" height="90" src="<?php echo $url_prefix; ?>global/web/img/payments/4.jpg" alt="image description" style="border: 1px solid gray;padding: 10px" />
                        <ul class="post_meta" style="margin:0">
                            <!-- <li class="">Head of Marketing Department</li> -->
                        </ul>
                        <!-- <p>Perquiramus atque ut casus tui ex quae ad te ad suis caelo dicit hoc. Tempore percussus ait est amet consensit cellula rei civibus in modo ad nomine.</p> -->
                    </div>
                <!-- end payment process -->


                <div style="clear:both; height: 40px"></div>
                
                <div class="box_highlight">
                <h1 style="font-size:28px; letter-spacing: 16px; padding-top: 20px; text-align:center; text-transform: uppercase; color: #a7a7a7">
                The beauty of simplicity</h1>
                </div>
                
                <div style="clear:both; height: 40px"></div>

            </div>

<!-- END container -->

<!-- add footer -->
<?php include(APPPATH."views/web/footer.php"); ?>
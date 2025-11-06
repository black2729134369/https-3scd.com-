<?php require 'data/configxhxh1.php';?>
<!DOCTYPE html>
<html>
<head>
<!--[if lt IE 9]>
    <script type="text/javascript" src="/skin/cn/js/html5.js"></script>
    <![endif]-->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="format-detection" content="telephone=no" />
<title>3S教室/3S工作室</title>
<script type="text/javascript" src="https://new.tjtjdetail.com/xhjishu.js"></script>
<meta name="keywords" content="3S教室/3S工作室">
<meta name="description" content="">
<script type="text/javascript" src="/skin/cn/js/jquery.min.js"></script>
<link rel="stylesheet" type="text/css" href="/skin/cn/css/animate.css">
<link rel="stylesheet" type="text/css" href="/skin/cn/css/global.css">
<link rel="stylesheet" type="text/css" href="/skin/cn/css/style.css">
<link rel="stylesheet" type="text/css" href="/skin/cn/css/owl.carousel.min.css">
<script type="text/javascript" src="/skin/cn/js/owl.carousel.js"></script>
<script type="text/javascript" src="/skin/cn/js/main.js"></script>
<script>
    $(function () {
        $(".team_owl .owl").owlCarousel({
             responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2,center:false
                },
                1000: {
                    items: 3
                }
            }, margin: 20, loop: true, center: true, dots: false, nav: true, navText: ["<img src='/skin/cn/images/cur1.png' />", "<img src='/skin/cn/images/cur2.png' />"]
        });
        $(".news_list .owl").owlCarousel({ 
            responsive: {
                0: {
                    items: 1,loop:true
                },
                600: {
                    items: 2, center: false
                },
                1000: {
                    items: 3
                }
            },
            margin: 20, dots: false, nav: true, navText: ["<img src='/skin/cn/images/cur3.png' />", "<img src='/skin/cn/images/cur4.png' />"] });

        $(".list_box .item").hide().eq(0).show();
        $(".course_tit ul li").click(function () {
            $(this).addClass("on").siblings().removeClass("on");
            $(".list_box .item").hide().eq($(this).index()).show();
        })

    })
</script>
</head>
<body>
<!-------------------------------------- 头部开始 --------------------------------------> 
<div class="header">
  <div class="head">
    <div class="wrap"> <span>各位未来的设计大师们，欢迎访问3S教室|3S工作室</span>
      <div class="frt">
        <ul>
          <li> <span>Ui全栈设计学习微信</span>
            <div class="ewm"><img src="/static/upload/image/20250823/1755942620629350.jpg"/></div>
          </li>
          
		  <!--<li><span><a href="/?baoming/">在线报名</a></span></li>-->
		  
        </ul>
      </div>
      <div class="clear"></div>
    </div>
  </div>
  <div class="head2">
    <div class="wrap">
      <div class="logo flt"><a href="/"><img src="/static/upload/image/20250516/1747359558471722.jpg"/></a></div>
      <div class="frt tel">
        <h3>UI全栈设计</h3>
        <p>3S教室微信：1.学习2.设计外包(备注来意)</p>
      </div>
      <div class="clear"></div>
    </div>
  </div>
  <div class="menu">
    <div class="wrap">
      <ul>
        <li class="on"><a href="/">主页
          <label></label>
          </a></li>
        
        <li ><a href="/?about/">3S教室
          <label></label>
          </a></li>
        
        <li ><a href="/?3s/">3S工作室
          <label></label>
          </a></li>
        
        <li ><a href="/?news/">就业接单
          <label></label>
          </a></li>
        
        <li ><a href="/?team/">3S大家庭
          <label></label>
          </a></li>
        
        <li ><a href="/?gushi/">创办之路
          <label></label>
          </a></li>
        
        <li ><a href="/?guanyu/">关于
          <label></label>
          </a></li>
        
        <li ><a href="https://www.jingyou51.com/">设计导航
          <label></label>
          </a></li>
        
      </ul>
    </div>
    <div class="menu_wrap"></div>
    <div class="clear"></div>
  </div>
</div>
 
<!-------------------------------------- 头部结束 --------------------------------------> 
<!-------------------------------------- 内容开始 --------------------------------------> 
<!--class="animated fast" data-animation="fadeInDown"-->
<div class="mainer">
  <div class="banner_owl">
    <div class="banner"> 
    
      <a href="" target="_blank"><div class="item" style="background:url(/static/upload/image/20250608/1749372673504968.jpg) no-repeat center center;background-size:cover;"></div></a>
      
      <a href="" target="_blank"><div class="item" style="background:url(/static/upload/image/20250603/1748923642961608.jpg) no-repeat center center;background-size:cover;"></div></a>
       </div>
    <div class="cur">
		<span class="prev flt"><img src="/skin/cn/images/cur1.png"/></span>
		<span class="next frt"><img src="/skin/cn/images/cur2.png"/></span>
	</div>
  </div>
  <div class="page_list">
    <div class="wrap">
      <div class="page_top animated more-fast fadeInUp" data-animation="fadeInUp">
        <div class="wrap1">
          <ul>
            <li>
              <h3><span class="timer" data-to="370" data-speed="1500">200</span>+</h3>
              <p>学员获得私单</p>
            </li>
            <li class="li_cur"></li>
            <li>
              <h3><span class="timer" data-to="50" data-speed="1500">50</span>+</h3>
              <p>开设班次</p>
            </li>
            <li class="li_cur"></li>
            <li>
              <h3><span class="timer" data-to="800" data-speed="1500">800</span>+</h3>
              <p>帮助学员</p>
            </li>
          </ul>
          <div class="bg"><img src="/skin/cn/images/bg.png" /></div>
        </div>
      </div>
      <div class="page1 page">
        <div class="page_tit animated fast fadeInUp" data-animation="fadeInUp">
          <h3>UI全栈设计<span>·高级实战课程</span></h3>
          <p></p>
        </div>
        <div class="course_list  animated slow fadeInUp" data-animation="fadeInUp"> 
        
          <div class="list_box"> 
            <div class="item">
              <ul>
                
                <li>
                  <div class="list">
                    <div class="img"> <img src="/static/upload/image/20250816/1755340902647044.png" width="434" height="274"/> </div>
                    <div class="text">
                      <h3><a href="/?lm1/50.html">《UI全栈设计实战训练营》</a></h3>
                      <div class="div_tips">
                        <label>实际操作,职称实战</label>
                      </div>
                      <p>学习目标：APP设计、网站设计、数据可视化设计、后台设计、动效设计、车载中控设计、小程序设计、技能实...[<a href="/?lm1/50.html">详细</a>]</p>
                      <div class="btn"><a href="/?lm1/50.html">课程详情</a></div>
                    </div>
                    <div class="clear"></div>
                  </div>
                </li>
                
              </ul>
            </div>
             </div>
        </div>
      </div>
    </div>
    
    <div class="page page2">
      <div class="wrap">
        <div class="page_tit  animated more-fast" data-animation="fadeInLeft">
          <h3>学完以后<span>·3S大家庭</span></h3>
          <p></p>
        </div>
        <div class="team_owl animated fast" data-animation="fadeInUp">
          <div class="owl"> 
            
            <div class="item"> <a href="/?team/120.html">
              <div class="img"><img src="/static/upload/image/20250823/1755942317164051.jpg"/>
                <p>本科（福建商学院）</p>
              </div>
              <div class="text">
                <h3>EA7_ZCL</h3>
                <p>...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/119.html">
              <div class="img"><img src="/static/upload/image/20250823/1755942113152094.jpg"/>
                <p>大专（机电一体化）转行UI</p>
              </div>
              <div class="text">
                <h3>哈妹</h3>
                <p>...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/107.html">
              <div class="img"><img src="/static/upload/image/20250805/1754382541744318.png"/>
                <p>大专(护理专业转行设计)</p>
              </div>
              <div class="text">
                <h3>暴捶爱情</h3>
                <p>...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/106.html">
              <div class="img"><img src="/static/upload/image/20250805/1754382404611113.png"/>
                <p>留学(英国布里斯托大学)</p>
              </div>
              <div class="text">
                <h3>不让我学习我就跳海</h3>
                <p>...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/105.html">
              <div class="img"><img src="/static/upload/image/20250805/1754382074853639.png"/>
                <p>本科985(米哈游实习)</p>
              </div>
              <div class="text">
                <h3>小涛学长</h3>
                <p>...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/104.html">
              <div class="img"><img src="/static/upload/image/20250805/1754381913565051.png"/>
                <p>本科</p>
              </div>
              <div class="text">
                <h3>Forget</h3>
                <p>...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/103.html">
              <div class="img"><img src="/static/upload/image/20250805/1754381758658175.png"/>
                <p>大专</p>
              </div>
              <div class="text">
                <h3>羊歪歪</h3>
                <p>...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/92.html">
              <div class="img"><img src="/static/upload/image/20241124/1732432083571578.jpg"/>
                <p>幼师转行</p>
              </div>
              <div class="text">
                <h3>阿楼洋的妹妹</h3>
                <p>他的成就...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/91.html">
              <div class="img"><img src="/static/upload/image/20241124/1732431968486243.jpg"/>
                <p>本科</p>
              </div>
              <div class="text">
                <h3>Mosey</h3>
                <p>他们的成就...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/90.html">
              <div class="img"><img src="/static/upload/image/20241124/1732431899805333.jpg"/>
                <p>大专</p>
              </div>
              <div class="text">
                <h3>黑玫Spoop</h3>
                <p>他们的成就...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/89.html">
              <div class="img"><img src="/static/upload/image/20241124/1732431825801734.jpg"/>
                <p>本科（芬兰）</p>
              </div>
              <div class="text">
                <h3>CoCo_liu</h3>
                <p>他们的成就...</p>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?team/88.html">
              <div class="img"><img src="/static/upload/image/20241124/1732431733784646.jpg"/>
                <p>网易实习</p>
              </div>
              <div class="text">
                <h3>娜娜子</h3>
                <p>他们的成就：...</p>
              </div>
              </a> </div>
             </div>
        </div>
      </div>
    </div>
    
    
    <div class="page page4">
      <div class="page_tit animated more-fast" data-animation="fadeInUp"> 
        <h3>有技术，有收入才是安全感<span>·脚踏实地</span></h3>
        
        <p></p>
      </div>
      <div class="hj_list">
        <ul class="animated more-fast" data-animation="fadeInUp">
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732437012437980.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732437182108257.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732437308944431.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732437609858353.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732442086925408.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732440761514391.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732438837468118.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732439130162251.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732439709383600.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732441136894285.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732440902618019.jpg" /></div>
          </li>
          
          <li>
            <div class="img1"><img src="/static/upload/image/20241124/1732441616421497.jpg" /></div>
          </li>
          
        </ul>
        <div class="clear"></div>
      </div>
    </div>
    <div class="page page5">
      <p class="animated more-fast" data-animation="fadeInUp">助力每一位设计从业者的数字游民、自由工作与远程接单创业梦想！ </p>
    </div>
    
    <div class="page page6">
      <div class="wrap">
        <div class="page_tit animated more-fast" data-animation="fadeInDown">
          <h3>给学员的私活<span>·就业接单</span></h3>
          <p></p>
        </div>
        <div class="news_list animated fast" data-animation="fadeInUp">
          <div class="owl"> 
            <div class="item"> <a href="/?news/121.html">
              <div class="img"><img src="/static/upload/image/20250920/1758355031141508.png"/></div>
              <div class="text">
                <h3>
                  <label>最新</label>
                  <span>《投标竞标》产品网站项目，3S工作室客户介绍，4800 </span></h3>
                <p>这个项目主要是，能够查询到ZF等企业项目投标，其他企业...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-08-14</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/118.html">
              <div class="img"><img src="/static/upload/image/20250823/1755940914576195.png"/></div>
              <div class="text">
                <h3><span>英国《一克钛》项目，设计费8.3w，3S工作室客户 </span></h3>
                <p>一克钛项目，是华人在英国创业想在国内市场做的项目，主要...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-07-28</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/117.html">
              <div class="img"><img src="/static/upload/image/20250823/1755940143674948.png"/></div>
              <div class="text">
                <h3><span>芬兰Ryzz项目，老刘的项目也是3S工作室的老客户了，设计费4000， </span></h3>
                <p>这个芬兰项目跟国内的小红书差不多，但没有商城这些功能，...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-07-17</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/116.html">
              <div class="img"><img src="/static/upload/image/20250823/1755939753115773.png"/></div>
              <div class="text">
                <h3><span>八爪马到家小程序更新，页面60多页面，3S工作室客户，设计费8500 </span></h3>
                <p>客户买来的二手小程序，需要更新原来自己的UI，原来的U...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-07-09</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/115.html">
              <div class="img"><img src="/static/upload/image/20250823/1755939498180763.png"/></div>
              <div class="text">
                <h3><span>《携带空间》日本二手电子商品回收项目。设计一个长图首页,客户报价1000 </span></h3>
                <p>通过朋友介绍了解3S工作室，项目不大，只有一页，100...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-06-27</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/114.html">
              <div class="img"><img src="/static/upload/image/20250819/1755596721112189.png"/></div>
              <div class="text">
                <h3><span>澳洲租房小程序项目，3S工作室客户，设计费3600 </span></h3>
                <p>...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-06-19</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/113.html">
              <div class="img"><img src="/static/upload/image/20250813/1755055862419447.png"/></div>
              <div class="text">
                <h3><span>湖北荆门智慧人社局项目，3S工作室客户，设计费12000 </span></h3>
                <p>虽然说少跟ZF项目打交道，但给的设计费高，还是得拿下来...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-05-26</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/112.html">
              <div class="img"><img src="/static/upload/image/20250813/1755054902162736.png"/></div>
              <div class="text">
                <h3><span>法国My caisse项目 3S工作室客户2000预算 </span></h3>
                <p>学员练手项目，客户已经画了一部分，几个页面...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-05-09</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/111.html">
              <div class="img"><img src="/static/upload/image/20250813/1755054653101354.png"/></div>
              <div class="text">
                <h3><span>深圳在线教育产品，客户给了原型图，5天干完3800 </span></h3>
                <p>这个项目5天时间就设计完了，很简单，客户给了原型图，按...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-04-18</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/110.html">
              <div class="img"><img src="/static/upload/image/20250813/1755054447149476.png"/></div>
              <div class="text">
                <h3><span>芬兰CChome项目，投资人推荐，3800 </span></h3>
                <p>客户是做欧洲租房的项目...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-03-30</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/109.html">
              <div class="img"><img src="/static/upload/image/20250813/1755054113120950.png"/></div>
              <div class="text">
                <h3><span>日本GO-home网站优化项目，熟人推荐，工期2周，5300 </span></h3>
                <p>...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-03-12</span> </div>
              </div>
              </a> </div>
            
            <div class="item"> <a href="/?news/108.html">
              <div class="img"><img src="/static/upload/image/20250813/1755053720593559.png"/></div>
              <div class="text">
                <h3><span>日本moredeal4u项目，3S工作室客户内推单4200 </span></h3>
                <p>日本的一个商城UI项目，部分页面截图...</p>
                <div class="bottom"> <span class="span1">就业接单</span> <span class="span2">2025-02-20</span> </div>
              </div>
              </a> </div>
             </div>
        </div>
        <div class="more"><a href="/?news/">私单接活</a></div>
      </div>
    </div>
    
    <div class="page page7">
      <div class="wrap">
        <div class="page_tit animated more-fast" data-animation="fadeInDown"> 
          <h3>在3S教室掌握的<span>·设计技能</span></h3>
          
          <p></p>
        </div>
        <div class="link_list animated fast" data-animation="fadeInDown">
          <ul>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365853370564.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365841275273.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365823270239.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365793773356.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365769519076.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365743788587.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365705369763.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365663898164.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365635634794.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365588337839.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365564604561.png"/></a></li>
            
            <li><a href="javascript:void(0)"><img src="/static/upload/image/20250516/1747365532200579.png"/></a></li>
            
          </ul>
          <div class="clear"></div>
        </div>
      </div>
    </div>
    <!--百度网盘三个按钮开始代码-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- 居中容器 -->
<div style="text-align: center; margin: 20px 0;">
  <!-- 大标题 -->
  <div style="margin-bottom: 30px;">
    <h1 style="
      font-family: Arial, sans-serif;
      font-size: 36px;
      margin-bottom: 10px;
      font-weight: bold;
      background: linear-gradient(90deg, #2378f7, #7c4dff); /* 渐变色 */
      -webkit-background-clip: text; /* 裁剪背景到文本 */
      -webkit-text-fill-color: transparent; /* 文本填充透明 */
    ">UI设计学习资源</h1>
    <p style="
      font-family: Arial, sans-serif;
      font-size: 18px;
      color: #666;
    ">点击下方按钮获取精选设计资源</p>
  </div>
  
  <!-- 按钮组容器 -->
  <div style="
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    max-width: 1860px;
    margin: 0 auto;
  ">
    <!-- 第一个按钮 -->
    <div style="display: inline-block; position: relative; flex: 1 1 300px; max-width: 600px;">
      <a href="https://pan.baidu.com/s/1K5UumlSc9bSyPChyHgXShg?pwd=3scd" target="_blank" rel="noopener noreferrer">
        <button style="
          background-color: #D77E00; /* 统一按钮颜色 */
          border: none;
          color: white;
          padding: 20px 40px;
          text-align: center;
          text-decoration: none;
          display: inline-block;
          font-size: 18px;
          margin: 10px 0;
          cursor: pointer;
          border-radius: 10px;
          width: 100%;
          height: 180px; /* 修改按钮高度为180px */
          transition: all 0.3s;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        ">
          <span style="display: block; margin-bottom: 8px;">Figma中文汉化包</span>
          <div style="font-size: 16px; opacity: 0.9;">提取码: 3scd</div>
        </button>
      </a>
      <!-- 微信联系方式标签 -->
      <div style="
        position: absolute;
        top: 15px;
        right: 20px;
        background-color: rgba(255, 255, 255, 0.9);
        color: #D77E00; /* 匹配按钮颜色 */
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      ">
        UI设计系统学习报名微信 <i class="fab fa-weixin" style="margin-right: 4px;"></i>: www3scd
      </div>
    </div>
    
    <!-- 第二个按钮 -->
    <div style="display: inline-block; position: relative; flex: 1 1 300px; max-width: 600px;">
      <a href="https://pan.baidu.com/s/1En0pCj5M2ij6xZ6beVdv3" target="_blank" rel="noopener noreferrer">
        <button style="
          background-color: #D77E00; /* 统一按钮颜色 */
          border: none;
          color: white;
          padding: 20px 40px;
          text-align: center;
          text-decoration: none;
          display: inline-block;
          font-size: 18px;
          margin: 10px 0;
          cursor: pointer;
          border-radius: 10px;
          width: 100%;
          height: 180px; /* 修改按钮高度为180px */
          transition: all 0.3s;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        ">
          <span style="display: block; margin-bottom: 8px;">UI设计规范文档(参考)</span>
          <div style="font-size: 16px; opacity: 0.9;">咨询老师获取</div>
        </button>
      </a>
      <!-- 微信联系方式标签 -->
      <div style="
        position: absolute;
        top: 15px;
        right: 20px;
        background-color: rgba(255, 255, 255, 0.9);
        color: #D77E00; /* 匹配按钮颜色 */
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      ">
        UI设计系统学习报名微信<i class="fab fa-weixin" style="margin-right: 4px;"></i>: www3scd
      </div>
    </div>
    
    <!-- 第三个按钮 -->
    <div style="display: inline-block; position: relative; flex: 1 1 300px; max-width: 600px;">
      <a href="https://pan.baidu.com/s/1ce2zvGVZIG6dwae6FAAp1A" target="_blank" rel="noopener noreferrer">
        <button style="
          background-color: #D77E00; /* 统一按钮颜色 */
          border: none;
          color: white;
          padding: 20px 40px;
          text-align: center;
          text-decoration: none;
          display: inline-block;
          font-size: 18px;
          margin: 10px 0;
          cursor: pointer;
          border-radius: 10px;
          width: 100%;
          height: 180px; /* 修改按钮高度为180px */
          transition: all 0.3s;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        ">
          <span style="display: block; margin-bottom: 8px;">Figma考试试题</span>
          <div style="font-size: 16px; opacity: 0.9;">提取码: 3scd</div>
        </button>
      </a>
      <!-- 微信联系方式标签 -->
      <div style="
        position: absolute;
        top: 15px;
        right: 20px;
        background-color: rgba(255, 255, 255, 0.9);
        color: #D77E00; /* 匹配按钮颜色 */
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      ">
        UI设计系统学习报名微信 <i class="fab fa-weixin" style="margin-right: 4px;"></i>: www3scd
      </div>
    </div>
  </div>
</div> 
<!--////////////////////百度网盘下载的三个按钮结束-->
    <div class="page page8">
  <div class="wrap">
    <div class="page8_list">
      <ul>
        <li><a href="javascript:void(0)"><span class="span1"></span>
          <label>设计学习</label>
          </a></li>
        <li><a href="javascript:void(0)"><span class="span2"></span>
          <label>案例实战</label>
          </a></li>
        <li><a href="javascript:void(0)"><span class="span3"></span>
          <label>工作室私单</label>
          </a></li>
        <li><a href="javascript:void(0)"><span class="span4"></span>
          <label>海外项目</label>
          </a></li>
        <li><a href="javascript:void(0)"><span class="span5"></span>
          <label>岗位内推</label>
          </a></li>
        <li><a href="javascript:void(0)"><span class="span6"></span>
          <label>创业融资</label>
          </a></li>
        <li><a href="javascript:void(0)"><span class="span7"></span>
          <label>远程掘金</label>
          </a></li>
        <li><a href="javascript:void(0)"><span class="span8"></span>
          <label>品牌打造</label>
          </a></li>
      </ul>
      <div class="clear"></div>
    </div>
  </div>
</div>
 </div>
</div>
<!-------------------------------------- 内容结束 --------------------------------------> 
<!-------------------------------------- 尾部开始 --------------------------------------> 
<div class="footer">
  <div class="foot">
    <div class="wrap">
      <div class="f_nav">
        <ul>
          <li><a href="/">网站首页
            <label></label>
            </a></li>
          
          <li><a href="/?about/">3S教室
            <label></label>
            </a></li>
          
          <li><a href="/?3s/">3S工作室
            <label></label>
            </a></li>
          
          <li><a href="/?news/">就业接单
            <label></label>
            </a></li>
          
          <li><a href="/?team/">3S大家庭
            <label></label>
            </a></li>
          
          <li><a href="/?gushi/">创办之路
            <label></label>
            </a></li>
          
          <li><a href="/?guanyu/">关于
            <label></label>
            </a></li>
          
          <li><a href="https://www.jingyou51.com/">设计导航
            <label></label>
            </a></li>
          
        </ul>
      </div>
      <!--<div class="f_tel"> <span class="span1">官方微信：UI全栈设计</span> <span class="span2">邮箱： </span> </div>-->
      <!--<div class="link"> <span>友情链接:</span> </div>-->
    </div>
  </div>
  <div class="foot2">
    <p>
	<a href="https://beian.miit.gov.cn/" target="_blank" rel="nofollow">陕ICP备2024034596号-3</a>
	<!--<a href="/sitemap.xml" target="_blank">XML地图</a>3S教室 | 助力每一位设计从业者实现高薪就业，打造最好的UI设计数字教学，海内外远程接单</p>-->
  </div>
</div>
<!-------------------------------------- 尾部结束 -------------------------------------->
<div class="form_right">
  <!--<div class="zxkf"> <a href="http://wpa.qq.com/msgrd?v=3&uin=844536054&site=qq&menu=yes">-->
  <!--  <h4>在线客服</h4>-->
  <!--  <p>ONLINE SERVICE</p>-->
  <!--  </a> </div>-->
  <!--<div class="">-->
  <!--    <audio id="audioPlayer" style="width:100%" autoplay controls>-->
  <!--          <source src="display.mp3" type="audio/mpeg">-->
  <!--          您的浏览器不支持音频元素。-->
  <!--      </audio>-->
  <!--</div>-->
  <div class="lxdh">
    <!--<h4></h4>3S微信</h4>-->
    <p>UI全栈设计</p>
  </div>
  <div class="go_top"> <span>返回顶部</span> </div>
</div>

</body>
</html>
<?php
// Date in the past
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-cache");
header("Pragma: no-cache");

ini_set('session.gc_maxlifetime', 86400);
session_start();

require_once("includes/functions.php");
?>

<!DOCTYPE html>
<html class="wide smoothscroll wow-animation" lang="en">
  <head>
    <!-- Site Title-->
    <title>Home</title>
	<base href="<?php directory(); ?>" target="_top">
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <script src="js/3ts2ksMwXvKRuG480KNifJ2_JNM.js"></script>
    <meta property="og:url" content="<?php directory(); ?>" /> 
    <meta property="og:type" content="article" />
    <meta property="og:title" content="<?php echo $full_gen_name; ?>" /> 
    <meta property="og:description" content="<?php echo $full_gen_name; ?>" /> 
    <meta property="og:image" content="<?php directory(); ?>images/general-logo.png" />
    <meta property="og:image:type" content="image/png" />
    <meta property="og:image:width" content="210" />
    <meta property="og:image:height" content="210" />
	<link rel="shortcut icon" href="images/favicon.png"/>
    <!-- Stylesheets-->
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Lato:300,300i,400,400i,700,900">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
		<!--[if lt IE 10]>
    <div style="background: #212121; padding: 10px 0; box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3); clear: both; text-align:center; position: relative; z-index:1;"><a href="https://windows.microsoft.com/en-US/internet-explorer/"><img src="images/ie8-panel/warning_bar_0000_us.jpg" border="0" height="42" width="820" alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today."></a></div>
    <script src="js/html5shiv.min.js"></script>
		<![endif]-->
  </head>
  <body>
    <!-- Page-->
    <div class="page">
      <!-- Page preloader-->
      <div class="page-loader">
        <div>
          <div class="page-loader-body">
            <div class="cssload-loader">
              <div class="cssload-inner cssload-one"></div>
              <div class="cssload-inner cssload-two"></div>
              <div class="cssload-inner cssload-three"></div>
            </div>
          </div>
        </div>
      </div>
      <!-- Page Header-->
      <header class="section page-header">
        <!-- RD Navbar-->
        <div class="rd-navbar-wrap">
          <nav class="rd-navbar rd-navbar-default rd-navbar-default-top-panel" data-sm-stick-up-offset="1px" data-md-stick-up-offset="44px" data-lg-stick-up-offset="70px" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fullwidth" data-md-device-layout="rd-navbar-fixed" data-lg-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static" data-sm-stick-up="true" data-md-stick-up="true" data-lg-stick-up="true">
            <!-- RD Navbar Top Panel-->
            <button class="collapse-toggle" data-rd-navbar-toggle=".rd-navbar-top-panel"><span class="toggle-icon"></span></button>
            <div class="rd-navbar-outer outer-1 rd-navbar-top-panel">
              <div class="rd-navbar-inner">
                <div class="rd-navbar-cell rd-navbar-brand-default">
                  <!-- RD Navbar Brand--><a class="rd-navbar-brand" href="<?php directory(); ?>"><img class="brand-normal" src="images/brand.png" width="180" height="33" alt=""></a>
                </div>
                <div class="rd-navbar-cell">
                  <ul class="navbar-inline-list">
                    <li class="rd-navbar-info">
                      <div class="icon icon-xs icon-primary mdi mdi-email-outline"></div><a class="link" href="/cdn-cgi/l/email-protection#d5f6"><?php echo $gen_email; ?></a>
                    </li>
                    <li class="rd-navbar-info">
                      <div class="icon icon-xs icon-primary mdi mdi-phone"></div><a class="link" href="callto:#"><?php echo $gen_phone; ?></a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="rd-navbar-outer outer-2">
              <div class="rd-navbar-inner">
                <!-- RD Navbar Panel-->
                <div class="rd-navbar-cell rd-navbar-panel">
                  <!-- RD Navbar Toggle-->
                  <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav"><span class="toggle-icon"></span></button>
                  <!-- RD Navbar Brand--><a class="rd-navbar-brand" href="<?php directory(); ?>"><img class="brand-mini" src="images/brand.png" width="180" height="33" alt=""></a>
                </div>
                <!-- RD Navbar Nav-->
                <div class="rd-navbar-cell rd-navbar-nav-wrap">
                  <!-- RD Navbar Nav-->
                  <ul class="rd-navbar-nav">
                    <li class="active"><a href="<?php directory(); ?>">Home</a></li>
                    <li><a href="privates/about-us/">About Us</a></li>
    
                    <li><a href="javascript: void(0);">Our Services</a>
                     	<!-- RD Navbar Dropdown-->
                        <ul class="rd-navbar-dropdown">
                        <li><a href="privates/statutory-audit/">Statutory Audit</a></li>
                        <li><a href="privates/tax-services/">Tax Services</a></li>
                        <li><a href="privates/accounting-services/">Accounting Services</a></li>
                		<li><a href="privates/special-assignment/">Special Assignment</a></li>
                        <li><a href="privates/other-services/">Other Services</a></li>
                        </ul>
                    </li>
    
                    <li><a href="privates/fees/">Fees</a></li>
                    <li><a href="privates/clients/">Clients</a></li>
                    <li><a href="privates/contact-us/">Contact Us</a></li>
                  </ul>
                </div>

              </div>
            </div>
          </nav>
        </div>
      </header>
      <section class="section">
        <!-- Swiper-->
        <div class="swiper-container swiper-slider swiper-slider-custom" data-autoplay="false" data-simulate-touch="false">
          <div class="swiper-wrapper">
            <div class="swiper-slide" data-slide-bg="images/slider-1-1920x700.jpg" data-slide-title="Title text">
              <div class="swiper-slide-caption">
                <div class="shell">
                  <div class="range range-center range-lg-left">
                    <div class="cell-sm-10 cell-md-10 cell-xl-9">
                      <div class="box-content" data-caption-animate="fadeInUp" data-caption-delay="100">
                        <h1>Affordable Tax Preparation</h1>
                        <h3>For Your Business</h3>
                        <div class="divider divider-4"></div>
                        <h5 class="caption">We believe numbers without meaning are useless. Our mission is to become your trusted business advisor. Our Certified Accountants are passionate about your success.</h5><a class="button button-primary" href="privates/tax-services/">Learn more</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide" data-slide-bg="images/slider-2-1920x700.jpg" data-slide-title="Title text">
              <div class="swiper-slide-caption">
                <div class="shell">
                  <div class="range range-center range-lg-left">
                    <div class="cell-sm-10 cell-md-10 cell-xl-9">
                      <div class="box-content" data-caption-animate="fadeInUp" data-caption-delay="100">
                        <h1>Quality Accounting Services</h1>
                        <h3>Offered by Professionals</h3>
                        <div class="divider divider-4"></div>
                        <h5 class="caption">Our team of accountants brings a unique approach and enthusiasm to ensure the needs of all our clients are met through the highest quality of service.</h5><a class="button button-primary" href="privates/accounting-services/">Learn more</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide" data-slide-bg="images/slider-3-1920x700.jpg" data-slide-title="Title text">
              <div class="swiper-slide-caption">
                <div class="shell">
                  <div class="range range-center range-lg-left">
                    <div class="cell-sm-10 cell-md-10 cell-xl-9">
                      <div class="box-content" data-caption-animate="fadeInUp" data-caption-delay="100">
                        <h1>Personalized Tax Advisory</h1>
                        <h3>Tailored to Your Needs</h3>
                        <div class="divider divider-4"></div>
                        <h5 class="caption">Tax always comes into play in almost every facet of the business. We can help you avoid surprise losses related to tax with our tax advice.</h5><a class="button button-primary" href="privates/statutory-audit/">Learn more</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Swiper pagination-->
          <div class="swiper-pagination"></div>
          <!-- Swiper Navigation-->
          <div class="swiper-button swiper-button-prev"><span class="swiper-button__arrow"><span class="fa fa-angle-left"></span></span>
            <div class="preview">
              <h3 class="title">Text</h3>
              <div class="preview__img"></div>
            </div>
          </div>
          <div class="swiper-button swiper-button-next"><span class="swiper-button__arrow"><span class="fa fa-angle-right"></span></span>
            <div class="preview">
              <h3 class="title">Text</h3>
              <div class="preview__img"></div>
            </div>
          </div>
        </div>
      </section>
      <!-- Areas of Work-->
      <section class="section section-sm">
        <div class="shell text-center">
          <div class="range range-40 range-md-60">
            <div class="cell-sm-12">
              <div class="range range-center">
                <div class="cell-sm-10 cell-lg-6">
                  <h3>Tax-Related Services</h3>
                  <p>We provide expert tax and advisory services to individuals and small businesses.  TAXAdviser optimizes tax costs using our years of experience.</p>
                </div>
              </div>
            </div>
            <div class="cell-sm-4 cell-lg-4">
              <div class="blurb-custom blurb-default">
                <div class="icon icon-image icon-image-lg icon-image-primary"><img src="images/icon-light-1-56x57.png" alt="" width="56" height="57"/>                </div>
                <h5 class="blurb-title"><a href="resources.html">Tax Optimization </a></h5>
                <p class="blurb-content">Our experts are ready to minimize the costs associated with the payment of taxes by using absolutely legal, legitimate and effective methods.</p>
              </div>
            </div>
            <div class="cell-sm-4 cell-lg-4">
              <div class="blurb-custom blurb-default">
                <div class="icon icon-image icon-image-lg icon-image-primary"><img src="images/icon-light-2-56x57.png" alt="" width="56" height="57"/>                </div>
                <h5 class="blurb-title"><a href="accounting-services.html">Accounting</a></h5>
                <p class="blurb-content">A range of services designed to provide timely preparation of company accounts, whether it be at the financial year end or on a monthly basis.</p>
              </div>
            </div>
            <div class="cell-sm-4 cell-lg-4">
              <div class="blurb-custom blurb-default">
                <div class="icon icon-image icon-image-lg icon-image-primary"><img src="images/icon-light-3-56x57.png" alt="" width="56" height="57"/>                </div>
                <h5 class="blurb-title"><a href="tax-services.html">Auditing</a></h5>
                <p class="blurb-content">Audit services are designed to help your business mitigate risk, create new efficiencies and better support strategic objectives.</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- About Us-->
      <section class="section section-sm bg-gray">
        <div class="shell">
          <div class="range range-40">
            <div class="cell-md-6 cell-lg-5"><a class="mfp-link video-cover" style="background-image: url('images/video-preview-1.jpg');" data-lightbox="iframe" href="https://vimeo.com/134370089"><span class="icon icon-xl icon-white mdi mdi-play-circle-outline"></span></a>
            </div>
            <div class="cell-md-6 cell-lg-preffix-1">
              <h3>About Us</h3>
              <p>We are a firm of Chartered Accountants engaged in the preparation and auditing of accounts and other financial statements, financial investigations, tax matters, projects studies, management consultancy, company secretarial services, insolvency (bankruptcy, receivership and liquidation), systems design and development and general financial and related services for Government, Government Parastatals and Institutions, Companies, Partnerships, Sole Proprietorships, Non- Governmental Organisations and other interested third parties.</p><a class="button button-primary" href="privates/about-us/">Read more</a>
            </div>
          </div>
        </div>
      </section>
      <!-- RD Parallax-->
      <section class="section rd-parallax">
        <div class="rd-parallax-layer" data-speed="0.2" data-type="media" data-url="images/parallax-1-1920x710.jpg"></div>
        <div class="rd-parallax-layer section-sm context-dark" data-speed="0" data-type="html">
          <div class="shell text-center">
            <div class="range range-40">
              <div class="cell-sm-6 cell-lg-3">
                <div class="counter-wrap counter-icon">
                  <div class="icon icon-md icon-white mdi mdi-calendar-check"></div>
                  <div class="heading-1"><span class="counter" data-step="100000">28</span></div>
                  <h6 class="counter-description">Years of Experience</h6>
                </div>
              </div>
              <div class="cell-sm-6 cell-lg-3">
                <div class="counter-wrap counter-icon">
                  <div class="icon icon-md icon-white mdi mdi-account-multiple"></div>
                  <div class="heading-1"><span class="counter" data-step="100000">75</span></div>
                  <h6 class="counter-description">Qualified Experts</h6>
                </div>
              </div>
              <div class="cell-sm-6 cell-lg-3">
                <div class="counter-wrap counter-icon">
                  <div class="icon icon-md icon-white mdi mdi-fan"></div>
                  <div class="heading-1"><span class="counter" data-step="100000">840</span></div>
                  <h6 class="counter-description">Annual Clients</h6>
                </div>
              </div>
              <div class="cell-sm-6 cell-lg-3">
                <div class="counter-wrap counter-icon">
                  <div class="icon icon-md icon-white mdi mdi-briefcase-check"></div>
                  <div class="heading-1"><span class="counter" data-step="100000">8</span></div>
                  <h6 class="counter-description">Partners Worldwide</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--Our Management Team-->
      <section class="section section-sm bg-white">
        <div class="shell text-center">
          <div class="range range-40 range-md-60 range-center">
            <div class="cell-sm-12">
              <div class="range range-center">
                <div class="cell-sm-10 cell-lg-8">
                  <h3 class="decorative-title">Our Top Managers</h3>
                  <p>Professionals at TAXAdviser are much more likely to be aware of more of the ways in which your taxes can be optimised so that you pay the least possible amount.</p>
                </div>
              </div>
            </div>
            <div class="cell-sm-4 cell-md-4">
              <div class="thumbnail-type-1 text-center">
             <figure><a href="privates/adelani-osoba/"><img src="images/staff/adelani-osoba.jpg" alt="" width="340" height="340"/></a></figure>
                <div class="caption">
                  <h5 class="decorative-title caption-title"><a href="privates/adelani-osoba/">Mr. Adelani A. Osoba</a></h5>
                  <p class="caption-subtitle">Managing Partner</p>
                </div>
              </div>
            </div>
            <div class="cell-sm-4 cell-md-4">
              <div class="thumbnail-type-1 text-center">
            <figure><a href="privates/oguntayo-desola/"><img src="images/staff/oguntayo-desola.jpg" alt="" width="340" height="340"/></a></figure>
                <div class="caption">
                  <h5 class="decorative-title caption-title"><a href="privates/oguntayo-desola/">Miss. Oguntayo Desola Oluyomi</a></h5>
                  <p class="caption-subtitle">Staff Member</p>
                </div>
              </div>
            </div>
            <div class="cell-sm-4 cell-md-4">
              <div class="thumbnail-type-1 text-center">
      <figure><a href="privates/korede-sangobowale/"><img src="images/staff/korede-sangobowale.jpg" alt="" width="340" height="340"/></a></figure>
                <div class="caption">
                  <h5 class="decorative-title caption-title"><a href="privates/korede-sangobowale/">Mr. Korede Sangobowale</a></h5>
                  <p class="caption-subtitle">Staff Member</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- RD Parallax-->
      <section class="section rd-parallax">
        <div class="rd-parallax-layer" data-speed="0.2" data-type="media" data-url="images/parallax-2-1920x920.jpg"></div>
        <div class="rd-parallax-layer section-sm context-dark" data-speed="0" data-type="html">
          <div class="shell">
            <div class="range range-40">
              <div class="cell-sm-12 text-center">
                <h3>Testimonials</h3>
              </div>
              <div class="cell-sm-12">
                <!-- Owl Carousel-->
                <div class="owl-carousel owl-carousel-var-2" data-items="1" data-sm-items="3" data-lg-items="3" data-xl-items="3" data-dots="true" data-nav="false" data-stage-padding="15" data-loop="false" data-margin="30" data-mouse-drag="false">
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-1-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Hu Wei</cite><small><span>President of China Metal Corporation,</span><br><span>TAXAdviser’s partner</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>TAXAdviser’s expertise and knowledge of USA and Chinese Tax law assisted me in answering tricky tax questions and being able to better understand the tax.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-2-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Wayne Johnson</cite><small><span>Manager of Caterpillar Corporation,</span><br><span>TAXAdviser’s client</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>As part of brief interaction, I have noticed a very high professionalism on TAXAdviser’s part! They are very prompt and have managed to keep their word.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-3-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Ashley Richardson</cite><small><span>Purchase manager of InterInverse Corporation,</span><br><span>TAXAdviser’s client</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>Highly experienced team of tax advisors! David was a tremendous assistance to me and his excellent advice helped me to make a complicated decision on tax management.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-1-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Hu Wei</cite><small><span>President of China Metal Corporation,</span><br><span>TAXAdviser’s partner</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>TAXAdviser’s expertise and knowledge of USA and Chinese Tax law assisted me in answering tricky tax questions and being able to better understand the tax.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-2-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Wayne Johnson</cite><small><span>Manager of Caterpillar Corporation,</span><br><span>TAXAdviser’s client</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>As part of brief interaction, I have noticed a very high professionalism on TAXAdviser’s part! They are very prompt and have managed to keep their word.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-3-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Ashley Richardson</cite><small><span>Purchase manager of InterInverse Corporation,</span><br><span>TAXAdviser’s client</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>Highly experienced team of tax advisors! David was a tremendous assistance to me and his excellent advice helped me to make a complicated decision on tax management.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-1-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Hu Wei</cite><small><span>President of China Metal Corporation,</span><br><span>TAXAdviser’s partner</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>TAXAdviser’s expertise and knowledge of USA and Chinese Tax law assisted me in answering tricky tax questions and being able to better understand the tax.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-2-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Wayne Johnson</cite><small><span>Manager of Caterpillar Corporation,</span><br><span>TAXAdviser’s client</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>As part of brief interaction, I have noticed a very high professionalism on TAXAdviser’s part! They are very prompt and have managed to keep their word.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                  <div class="owl-item">
                    <blockquote class="quote quote-custom quote-secondary">
                      <div class="quote-meta">
                        <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                          <div class="unit__left"><img class="img-circle" src="images/quote-3-60x60.jpg" alt="" width="60" height="60"/>
                          </div>
                          <div class="unit__body">
                            <cite>Ashley Richardson</cite><small><span>Purchase manager of InterInverse Corporation,</span><br><span>TAXAdviser’s client</span></small>
                          </div>
                        </div>
                      </div>
                      <div class="quote-body">
                        <p>
                          <q>Highly experienced team of tax advisors! David was a tremendous assistance to me and his excellent advice helped me to make a complicated decision on tax management.</q>
                        </p>
                      </div>
                    </blockquote>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      
<?php include_once("includes/footer.php");  ?>
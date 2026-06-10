<?php
// Date in the past
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-cache");
header("Pragma: no-cache");

ini_set('session.gc_maxlifetime', 86400);
session_start();

require_once("includes/functions.php");
?>


    <link rel="stylesheet" href="http://localhost/osoba/css/style.css">


      <section class="section">
        <!-- Swiper-->
        <div class="swiper-container swiper-slider swiper-slider-custom" data-autoplay="false" data-simulate-touch="false">
          <div class="swiper-wrapper">
            <div class="swiper-slide" data-slide-bg="http://localhost/osoba/images/slider-1-1920x700.jpg" data-slide-title="Title text">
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
            <div class="swiper-slide" data-slide-bg="http://localhost/osoba/images/slider-2-1920x700.jpg" data-slide-title="Title text">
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
            <div class="swiper-slide" data-slide-bg="http://localhost/osoba/images/slider-3-1920x700.jpg" data-slide-title="Title text">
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

      
<?php include_once("includes/footer2.php");  ?>
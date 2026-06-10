<?php
// Date in the past
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-cache");
header("Pragma: no-cache");

ini_set('session.gc_maxlifetime', 86400);
session_start();

require_once("functions.php");
?>

<!DOCTYPE html>
<html class="wide smoothscroll wow-animation" lang="en">
  <head>
    <!-- Site Title-->
    <title><?php echo title_link(basename($_SERVER["PHP_SELF"],".php")) . " - " . $full_gen_name; ?></title>
	<base href="<?php directory(); ?>" target="_top">
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <script src="js/3ts2ksMwXvKRuG480KNifJ2_JNM.js"></script>
    <meta property="og:url" content="<?php directory(); ?>" /> 
    <meta property="og:type" content="article" />
    <meta property="og:title" content="<?php echo title_link(basename($_SERVER["PHP_SELF"],".php")) . " - " . $full_gen_name; ?>" /> 
    <meta property="og:description" content="<?php echo title_link(basename($_SERVER["PHP_SELF"],".php")) . " - " . $full_gen_name; ?>" /> 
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
          <nav class="rd-navbar rd-navbar-transparent" data-sm-stick-up-offset="1px" data-md-stick-up-offset="92px" data-lg-stick-up-offset="54px" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fullwidth" data-md-device-layout="rd-navbar-fixed" data-lg-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static" data-sm-stick-up="true" data-md-stick-up="true" data-lg-stick-up="true">
            <!-- RD Navbar Top Panel-->
            <button class="collapse-toggle" data-rd-navbar-toggle=".rd-navbar-top-panel"><span class="toggle-icon"></span></button>
            <div class="rd-navbar-outer outer-1 rd-navbar-top-panel">
              <div class="rd-navbar-inner">
                <div class="rd-navbar-cell">
                  <ul class="navbar-inline-list">
                    <li class="rd-navbar-info">
                      <div class="icon icon-primary icon-xs mdi mdi-map-marker"></div><a class="link" href="#">2a, Ijora Causeway, Industrial Estate, Ijora, Lagos.</a>
                    </li>
                    <li class="rd-navbar-info">
                      <div class="icon icon-xs icon-primary mdi mdi-email-outline"></div><a class="link" href="/cdn-cgi/l/email-protection#d5f6"><?php echo $gen_email; ?></a>
                    </li>
                    <li class="rd-navbar-info">
                      <div class="icon icon-primary icon-xs mdi mdi-phone"></div><a class="link" href="callto:#"><?php echo $gen_phone; ?></a>
                    </li>
                  </ul>
                </div>
                <div class="rd-navbar-cell">
                  <div class="rd-navbar-social"><a class="link fa fa-facebook" href="#"></a><a class="link fa fa-twitter" href="#"></a><a class="link fa fa-pinterest" href="#"></a><a class="link fa fa-vimeo" href="#"></a><a class="link fa fa-google" href="#"></a><a class="link fa fa-rss" href="#"></a></div>
                </div>
              </div>
            </div>
            <div class="rd-navbar-outer outer-transparent">
              <div class="rd-navbar-inner">
                <!-- RD Navbar Panel-->
                <div class="rd-navbar-cell rd-navbar-panel">
                  <!-- RD Navbar Toggle-->
                  <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav"><span class="toggle-icon"></span></button>
                  <!-- RD Navbar Brand--><a class="rd-navbar-brand" href="<?php directory(); ?>"><img src="images/brand.png" width="180" height="33" alt=""></a>
                </div>
            <!-- RD Navbar Nav-->
            <div class="rd-navbar-cell rd-navbar-nav-wrap">
              <!-- RD Navbar Nav-->
              <ul class="rd-navbar-nav">
                <li><a href="<?php directory(); ?>">Home</a></li>
                <li class="<?php echo current_page("about-us"); ?>"><a href="privates/about-us/">About Us</a></li>

                <li class="<?php echo current_page("statutory-audit") . current_page("tax-services") . current_page("accounting-services") . current_page("special-assignment") . current_page("other-services"); ?>"><a href="javascript: void(0);">Our Services</a>
                  <!-- RD Navbar Dropdown-->
                <ul class="rd-navbar-dropdown">
            	<li class="<?php echo current_page("statutory-audit"); ?>"><a href="privates/statutory-audit/">Statutory Audit</a></li>
                <li class="<?php echo current_page("tax-services"); ?>"><a href="privates/tax-services/">Tax Services</a></li>
                <li class="<?php echo current_page("accounting-services"); ?>"><a href="privates/accounting-services/">Accounting Services</a></li>
                <li class="<?php echo current_page("special-assignment"); ?>"><a href="privates/special-assignment/">Special Assignment</a></li>
                <li class="<?php echo current_page("other-services"); ?>"><a href="privates/other-services/">Other Services</a></li>
                </ul>
                </li>

                <li class="<?php echo current_page("fees"); ?>"><a href="privates/fees/">Fees</a></li>
                <li class="<?php echo current_page("clients"); ?>"><a href="privates/clients/">Clients</a></li>
                <li class="<?php echo current_page("contact-us"); ?>"><a href="privates/contact-us/">Contact Us</a></li>
              </ul>
            </div>

              </div>
            </div>
          </nav>
        </div>
      </header>

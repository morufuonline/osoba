<?php include_once("../includes/header.php");  ?>

      <!-- RD Parallax-->
      <section class="section section-bredcrumbs bg-image-breadcrumbs-1">
        <div class="shell-fluid context-dark">
          <div class="range range-condensed">
            <div class="cell-xs-10 cell-xl-preffix-1">
              <h1>Contacts</h1>
              <ol class="breadcrumbs-custom">
                <li><a href="<?php directory(); ?>">Home</a></li>
                <li>Contact Us
                </li>
              </ol>
            </div>
          </div>
        </div>
      </section>

<?php
$error = 1;
$name = tp_input("name");
$email = tp_input("email");
$phone = np_input("phone");
$subject = tp_input("subject");
$subject2 = $subject;
$message = tp_input("message");
$message2 = $message;

if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($name) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($phone) && strlen($phone) >= 5 && !empty($subject) && !empty($message)){

$to = "{$email}";
$subject = "Ticket #{$ticket_id}: Inquiry on {$subject2}";
$message = "<p>Thank you for using our customer support service.</p>
<p>We will get back to you as soon as possible.</p>";
$message = message_template();
$headers = "{$gen_name} <no-reply@{$domain}>";

$act1 = send_mail();

$to = "{$gen_email}";
$subject = "Ticket #{$ticket_id}: Inquiry on {$subject2}";
$message = "<p><b>Email:</b> {$email}</p><p><b>Phone Number:</b> {$phone}</p><p>{$message2}</p>";
$foot_note = $regards = "";
$message = message_template();
$headers = "{$name} <{$email}>";
$act2 = send_mail(1);

$error = 0;

$_SESSION["msg"] = "<div class='alert alert-success alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> Your message was successfully sent. We will get back to you shortly.</div>";
redirect("{$directory}privates/contact-us/");
}

if($_SERVER['REQUEST_METHOD'] == "POST" && (empty($name) || empty($email) || empty($phone) || empty($subject) || empty($message))){
echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> Not Successful. All fields must be properly filled.</div>";
}else if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)){
echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> Not Successful. Invalid email format.</div>";
}else if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($phone) && strlen($phone) < 5){
echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> Not Successful. Phone number must not be less than 5 digits.</div>";
}

if(isset($_SESSION["msg"]) && !isset($_POST["email"])){
echo $_SESSION["msg"];
unset($_SESSION["msg"]);
}
?>

      <!-- Get in Touch-->
      <section class="section section-sm">
        <div class="shell shell-fluid">
          <div class="range range-60 range-xl-condensed">
            <div class="cell-md-7 cell-lg-6 cell-xl-preffix-1">
              <h3 class="decorative-title">Get in Touch</h3>
              <p class="text-block-1">You can contact us any way that is convenient for you. We are available 24/7 via fax or email. You can also use a quick contact form below or visit our office personally. We would be happy to answer your questions.</p>
              <!-- RD Mailform-->
              <form class=" text-left" data-form-output="form-output-global" data-form-type="forms" method="post" action="privates/contact-us/" runat="server" autocomplete="off">
                <div class="range range-xs-center range-15">
                  <div class="cell-sm-6">
                    <div class="form-wrap form-wrap-validation">
                      <label class="form-label form-label-outside" for="forms-name">Full name</label>
                      <input class="form-input" id="forms-name" type="text" name="name" data-constraints="@Required" required>
                    </div>
                  </div>
                  <div class="cell-sm-6">
                    <div class="form-wrap form-wrap-validation">
                      <label class="form-label form-label-outside" for="forms-email">E-mail</label>
                      <input class="form-input" id="forms-email" type="email" name="email" data-constraints="@Email @Required" required>
                    </div>
                  </div>
                  <div class="cell-sm-6">
                    <div class="form-wrap form-wrap-validation">
                      <label class="form-label form-label-outside" for="forms-phone">Phone</label>
                      <input class="form-input" id="forms-phone" type="text" name="phone" data-constraints="@Numeric @Required" required>
                    </div>
                  </div>
  				  <div class="cell-sm-6">
                    <div class="form-wrap form-wrap-validation">
                      <label class="form-label form-label-outside" for="forms-last-name">Subject</label>
                      <input class="form-input" id="forms-last-name" type="text" name="subject" data-constraints="@Required" required>
                    </div>
                  </div>
                 <div class="cell-sm-12">
                    <div class="form-wrap form-wrap-validation">
                      <label class="form-label form-label-outside" for="forms-message">Message</label>
                      <textarea class="form-input" id="forms-message" name="message" data-constraints="@Required" required></textarea>
                    </div>
                  </div>
                </div>
                <div class="form-button" style="text-align:right;">
                  <button class="button button-primary" type="submit">Send</button>
                </div>
              </form>
            </div>
            <div class="cell-md-4 cell-lg-5 cell-xl-3 cell-lg-preffix-1">
              <div class="contact-box decorative decorative-md">
                <h5 class="decorative-title">Registered Office</h5>
                <ul class="list-lg">
                  <li>
                    <div class="unit unit-horizontal unit-spacing-xxs">
                      <div class="unit__left"><span class="icon icon-xs icon-primary mdi mdi-map-marker"></span></div>
                      <div class="unit__body"><a class="link-default" href="#">2a, Ijora Causeway, Industrial Estate, Ijora, P. O. Box 175, Apapa, Lagos.</a></div>
                    </div>
                  </li>
                  <li>
                    <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                      <div class="unit__left"><span class="icon icon-xs icon-primary mdi mdi-email-outline"></span></div>
                      <div class="unit__body"><a class="link-default" href="/cdn-cgi/l/email-protection#edce"><span class="__cf_email__"><?php echo $gen_email; ?></span></a></div>
                    </div>
                  </li>
                  <li>
                    <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                      <div class="unit__left"><span class="icon icon-xs icon-primary mdi mdi-phone"></span></div>
                      <div class="unit__body"><a class="link-default" href="callto:#"><?php echo $gen_phone; ?>, 07086020011</a></div>
                    </div>
                  </li>
                </ul>
              </div>
              <div class="contact-box decorative decorative-md">
                <h5 class="decorative-title">Branch Office</h5>
                <ul class="list-lg">
                  <li>
                    <div class="unit unit-horizontal unit-spacing-xxs">
                      <div class="unit__left"><span class="icon icon-xs icon-primary mdi mdi-map-marker"></span></div>
                      <div class="unit__body"><a class="link-default" href="#">Suit A13, Adeniran Ogunsanya Shopping Complex, Adeniran Ogunsanya Street, Surulere, Lagos.</a></div>
                    </div>
                  </li>
                  <li>
                    <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                      <div class="unit__left"><span class="icon icon-xs icon-primary mdi mdi-email-outline"></span></div>
                      <div class="unit__body"><a class="link-default" href="/cdn-cgi/l/email-protection#1536"><span class="__cf_email__">Loading...</span></a></div>
                    </div>
                  </li>
                  <li>
                    <div class="unit unit-horizontal unit-spacing-xxs unit-middle">
                      <div class="unit__left"><span class="icon icon-xs icon-primary mdi mdi-phone"></span></div>
                      <div class="unit__body"><a class="link-default" href="callto:#">07031595047, 07025020317, 08056061667</a></div>
                    </div>
                  </li>
                </ul>
              </div>
              
            </div>
          </div>
        </div>
      </section>
      <!-- RD Google Map-->
      <section class="section">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.414755560604!2d3.3673170143149345!3d6.469029095320162!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8b9a854e2535%3A0x9bd1ff1454df4e6c!2s2+Ijora+Cause+Way%2C+Ijora+Olopa%2C+Lagos!5e0!3m2!1sen!2sng!4v1505100666337" frameborder="0" style="border:0; width:100%; height:450px" allowfullscreen></iframe>
      </section>

<?php include_once("../includes/footer.php");  ?>
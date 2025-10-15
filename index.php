<?php
include "header.php";
if(isset($_GET['page'])){
  $page = $_SESSION['page'] = $_GET['page'];
  $bg = "src/img/bg_".$_SESSION['page'].".png";
  $title = strtoupper($_GET['page']);
  if($page == "education") {
    $content = "Promoting unity and awareness of inter-racial synergy is merely the foundation of harmony to shape our nation. <b>KOGIRAN</b> believes that Malaysian youth is our glory and the continuity for further studies enables social maturity that supports our community as a 1<sup>st</sup> World Nation.";
  } else if($page == "art") {
    $content = "The check and balance of our mental health was profoundly encouraged in the unity of our guiding principle during all school activities, from sports to co-curricular activities. <b>KOGIRAN</b> Art is the invisible energy of chain that connects and stimulates our creative minds to help us focus to a larger purpose of life and nation building.";
  } else if($page == "innovation") {
    $content = "<b>KOGIRAN</b> innovation is the possibility to unlock innovative space within our growth and development. Competitive advancement and up-skilled process is our narrative to curate social impact programs and moving our community towards greater heights of achievement. ";
  }
} else {
  $_SESSION['page'] = null;
  $bg = "src/img/bg_art.png";
  $title = "";
  $content = "<i>“Today's students are our future leaders. Upon their shoulders lies the responsibility of building a united nation with a common and shared destiny for all. Unity and harmony must be embedded in our culture and there must be more opportunities for young people of diverse races to meet and forge closer friendship and understanding for the sake of our nation's future”</i><br><br>– Through My Eyes, <b>Tan Sri Lee Lam Thye</b>.";
}
?>
  <section class="probootstrap-hero" style="background-image: url(<?php echo $bg;?>)" data-stellar-background-ratio="0.5">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="probootstrap-slider-text probootstrap-animate" data-animate-effect="fadeIn">
            <h1 class="probootstrap-heading probootstrap-animate lokiTxt"><?php echo $title;?>
              <span><?php echo $content;?></span>
            </h1>
            <!-- <p class="probootstrap-animate"><a href="#donate" class="btn btn-primary btn-lg">DONATE RM1</a></p> -->
          </div>
        </div>
      </div>
    </div>
    <div class="probootstrap-service-intro">
      <div class="container">
        <div class="probootstrap-service-intro-flex">
          <div class="item probootstrap-animate" data-animate-effect="fadeIn">
            <div class="icon">
              <i class="icon-wallet"></i>
            </div>
            <div class="text">
              <h2>Give Donation</h2>
              <p>&nbsp;</p>
              <p><a style="cursor:pointer;" onclick="sendMail('donate')">Donate</a></p>
            </div>
          </div>
          <div class="item probootstrap-animate" data-animate-effect="fadeIn">
            <div class="icon">
              <i class="icon-heart"></i>
            </div>
            <div class="text">
              <h2>Become Volunteer</h2>
              <p>&nbsp;</p>
              <p><a style="cursor:pointer;" onclick="sendMail('volunteer')">Contact Us</a></p>
            </div>
          </div>
          <div class="item probootstrap-animate" data-animate-effect="fadeIn">
            <div class="icon">
              <i class="icon-graduation-cap"></i>
            </div>
            <div class="text">
              <h2>Become Partner</h2>
              <p>&nbsp;</p>
              <p><a style="cursor:pointer;" onclick="sendMail('partner')">Contact Us</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php if(isset($_SESSION['page'])){?>
  <!-- <section class="probootstrap-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center section-heading probootstrap-animate" data-animate-effect="fadeIn">
          <h2>Most Popular Causes</h2>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 col-sm-6 col-xs-6 col-xxs-12 probootstrap-animate" data-animate-effect="fadeIn">
          <div class="probootstrap-image-text-block probootstrap-cause">
            <figure>
              <img src="src/img/poster/3.jpg" class="img-responsive">
            </figure>
            <div class="probootstrap-cause-inner">
              <h2><a href="#">Children’s Activity Centers (Asnaf)</a></h2>
              <p>&nbsp;</p>
              <p><a href="#donate" class="btn btn-primary btn-black">Donate Now!</a></p>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-6 col-xxs-12 probootstrap-animate" data-animate-effect="fadeIn">
          <div class="probootstrap-image-text-block  probootstrap-cause">
            <figure>
              <img src="src/img/poster/2.jpg" alt="Free Bootstrap Template by uicookies.com" class="img-responsive">
            </figure>
            <div class="probootstrap-cause-inner">
              <h2><a href="#">East Coast Flood Disaster Relief</a></h2>
              <p>&nbsp;</p>
              <p><a href="#donate" class="btn btn-primary btn-black">Donate Now!</a></p>
            </div>
          </div>
        </div>
        <div class="clearfix visible-sm-block visible-xs-block"></div>
        <div class="col-md-4 col-sm-6 col-xs-6 col-xxs-12 probootstrap-animate" data-animate-effect="fadeIn">
          <div class="probootstrap-image-text-block  probootstrap-cause">
            <figure>
              <img src="src/img/poster/1.jpeg" alt="Free Bootstrap Template by uicookies.com" class="img-responsive">
            </figure>
            <div class="probootstrap-cause-inner">
              <h2><a href="#">Help Children To Get Education</a></h2>
              <p>&nbsp;</p>
              <p><a href="#donate" class="btn btn-primary btn-black">Donate Now!</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> -->
<?php }
include "footer.php";
?>

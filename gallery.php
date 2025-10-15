<?php include "header.php";?>
  <section class="probootstrap-hero probootstrap-hero-inner" style="background-image: url(<?php echo $_SESSION['content']['bg'];?>)"  data-stellar-background-ratio="0.5">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="probootstrap-slider-text probootstrap-animate" data-animate-effect="fadeIn">
            <h1 class="probootstrap-heading probootstrap-animate">Our Gallery <span>Together we can make a difference</span></h1>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php if(isset($_SESSION['page'])){?>
  <section class="probootstrap-section">
    <div class="container">
      <div class="row probootstrap-gutter10">
        <?php for($x=1;$x<=10;$x++){?>
          <div class="col-md-3 col-sm-4 col-xs-6 gal-item probootstrap-animate">
            <a href="src/img/gallery/gallery_<?php echo $x;?>.jpeg" class="image-popup"><img src="src/img/gallery/gallery_<?php echo $x;?>.jpeg" class="img-responsive"></a>
          </div>
        <?php }?>
      </div>
    </div>
  </section>
<?php }
include "footer.php";?>

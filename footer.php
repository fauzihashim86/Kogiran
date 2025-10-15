    <div class="modal fade" id="modal-md">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Contact Us</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">

          </div>
          <div class="modal-footer">
            <div class="form-group">
              <input type="button" class="btn btn-primary btn-lg" id="submit" name="submit" value="Send Message" onclick="submitMail()">
            </div>
          </div>
        </div>
      </div>
    </div>
    <footer class="probootstrap-footer probootstrap-bg">
      <div class="container">
        <div class="row">
          <div class="col-md-4 probootstrap-animate" id="about">
            <div class="probootstrap-footer-widget">
              <h3>About Us</h3>
              <p>NGO that focuses back on the basics of the philosophy of life, namely <b>education</b> and the essence along with it is <b>art</b> and <b>innovation</b>.</p>
              <p>Plays a role in attracting and nurturing the interest of Statesmen and elevating a community to be competitive</p>
              <ul class="probootstrap-footer-social">
                <?php
                  $result = executeQuery("SELECT social_name,social_icon,social_url FROM social WHERE social_status_id=1 ORDER BY social_name");
                  while($row = $result->fetch_assoc()){
                ?>
                  <li><a href="<?php echo $row['social_url'];?>" title="<?php echo $row['social_name'];?>" target="_blank"><i class="<?php echo $row['social_icon'];?>"></i></a></li>
                <?php }?>
              </ul>
            </div>
          </div>
          <div class="col-md-4 probootstrap-animate">
            <div class="probootstrap-footer-widget">
              <h3>Contact Info</h3>
              <ul class="probootstrap-contact-info">
                <li><i class="icon-location2"></i> <span><?php echo nl2br($site['site_address']);?></span></li>
                <li><i class="icon-mail"></i><span><a href="<?php echo $site['site_email'];?>"><?php echo $site['site_email'];?></a></span></li>
                <li><i class="icon-phone2"></i><span><?php echo $site['site_phone'];?></span></li>
              </ul>
            </div>
          </div>
          <div class="col-md-4 probootstrap-animate" id="donate">
            <div class="probootstrap-footer-widget">
              <h3>Donation</h3>
              <img src="src/img/mae.png" height="150">
              <p>Scan QR code and donate to:-<br> "<?php echo $site['site_subname'];?>"<br>
              <b>Maybank - <?php echo $site['site_account'];?></b></p>
            </div>
          </div>
        </div>
      </div>
      <div class="probootstrap-copyright">
        <div class="container">
          <div class="row">
            <div class="col-md-8 text-left">
              <p>&copy; Copyright <strong><?php echo $site['site_name'];?></strong> <?php echo date("Y");?> design by <a href="https://uicookies.com/" target="_blank">uicookies.com</a></p>
            </div>
            <div class="col-md-4 probootstrap-back-to-top">
              <p><a href="#" class="js-backtotop" id="return-to-top" title="Back to top" style="display: none;background-color:#FDBE34;padding: 12px;position: fixed;bottom: 20px;right: 30px;border-radius:50%;moz-border-radius:50%;-webkit-border-radius:50%;"><i class="icon-arrow-long-up"></i></a></p>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <script src="src/js/scripts.min.js"></script>
    <script src="src/js/main.min.js"></script>
    <script src="src/js/custom.js"></script>
  </body>
</html>

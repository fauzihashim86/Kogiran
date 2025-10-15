<?php
include "include/function.php";
$site = site();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title><?php echo $site['site_name']." | ".$site['site_subname'];?></title>
    <link rel="icon" href="src/img/icon.png" type="image/x-icon">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <meta name="description" content="Free Bootstrap Theme by uicookies.com"> -->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700|Montserrat:300,400,700,900" rel="stylesheet">
    <link rel="stylesheet" href="src/css/styles-merged.css">
    <link rel="stylesheet" href="src/css/style.min.css">
    <link rel="stylesheet" href="src/css/custom.css">
    <!--[if lt IE 9]>
      <script src="src/js/vendor/html5shiv.min.js"></script>
      <script src="src/js/vendor/respond.min.js"></script>
    <![endif]-->
  </head>
  <body>
    <nav class="navbar navbar-default probootstrap-navbar" id="navbar">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="./" title="<?php echo $site['site_name']." | ".$site['site_subname'];?>"><?php echo $site['site_name'];?></a>
        </div>
        <div id="navbar-collapse" class="navbar-collapse collapse">
          <ul class="nav navbar-nav navbar-right">
            <?php
              $result = executeQuery("SELECT menu_id,menu_name,menu_url FROM menu WHERE menu_status_id=1 AND menu_sub_id=0 ORDER BY menu_sort");
              while($row = $result->fetch()){
                $results = executeQuery("SELECT menu_id,menu_name,menu_url FROM menu WHERE menu_status_id=1 AND menu_sub_id=".$row['menu_id']." ORDER BY menu_sort");
                if($results->rowCount() == 0){
            ?>
              <li><a href="<?php echo $row['menu_url'];?>"><?php echo strtoupper($row['menu_name']);?></a></li>
            <?php } else {?>
              <li class="dropdown">
                <a href="<?php echo $row['menu_url'];?>" data-toggle="dropdown" class="dropdown-toggle"><?php echo strtoupper($row['menu_name']);?></a>
                <ul class="dropdown-menu">
                  <?php while($rows = $results->fetch()){?>
                    <li><a href="<?php echo $rows['menu_url'];?>"><?php echo strtoupper($rows['menu_name']);?></a></li>
                  <?php }?>
                </ul>
              </li>
            <?php }}?>
            <!-- <li><a href="#" onclick="sendMail()">CONTACT US</a></li> -->
          </ul>
        </div>
      </div>
    </nav>

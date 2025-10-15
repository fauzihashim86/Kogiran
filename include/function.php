<?php
if(session_id() == '') {
  session_name("kogiran");
  session_start();
}
function executeQuery($query,$db=null) {
  // $username = "kogirano_user";
	// $servername = "localhost";
	// $password = "K0g1r@n2022";
	// $dbname = "kogirano_home";
  //
  // if($db != null) {
  //   $dbname = $db;
  // }
  // $conn = new mysqli($servername, $username, $password,$dbname);
  // if ($conn->connect_error) {
  //   die("Connection failed: " . $conn->connect_error);
  // }
  // $result = $conn->query($query);
  // $conn->close();
  // return $result;
  $username = "root";
	$servername = "localhost";
	$password = "nopassword";
	$dbname = "kogiran";
  try {
		$pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8",$username,$password);
    $result = $pdo->query($query);
    $pdo = null;
    return $result;
  } catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
  }
}
function escapeString($string) {
  // $username = "kogirano_user";
	// $servername = "localhost";
	// $password = "K0g1r@n2022";
	// $dbname = "kogirano_home";
  // $conn = new mysqli($servername, $username, $password);
  // $string = $conn->real_escape_string($string);
  // $conn->close();
	$username = "root";
	$servername = "localhost";
	$password = "nopassword";
	$dbname = "kogiran";
  $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
	$string = $pdo->quote($string);
	$pdo = null;
  return $string;
}
function displayDate($date,$format=null) {
  if(!$date || $date == "0000-00-00 00:00:00") {
    return "";
  } else {
    if($format == null) {
      return date("d-m-y H:i:s",strtotime($date));
    } else {
      return date($format,strtotime($date));
    }
  }
}
function isEmpty($str) {
	if(!$str) {
		echo "N/A";
	} else {
		echo $str;
	}
}
function site(){
  $result = executeQuery("SELECT * FROM site");
  return $result->fetch();
}
function getSocial($type){
  $result = executeQuery("SELECT site_".$type." FROM site");
  $row = $result->fetch();
  if(!$row['site_'.$type]){
    echo "";
  } else {
    echo "<a href=\"".$row['site_'.$type]."\" target=\"_blank\" class=\"".$type."\"><i class=\"bx bxl-".$type."\" title=\"".$type."\"></i></a>";
  }
}
if(isset($_POST['func'])){
  $function = $_POST['func'];
  if($function == "mail"){
    $name = escapeString($_POST['name']);
		$email = escapeString($_POST['email']);
		$subject = escapeString($_POST['subject']);
		$txt = escapeString($_POST['message'])."<br>From: ".$name."<".$email.">";

    $header = "From: kogiran.org";
    $header .= "\r\n" . "Content-type: text/html; charset=UTF-8 \r\n";
    $message_header = '<html>
                  	<head>
                  		<title>kogiran.org</title>
                  	</head>
                  	<body>';
  	$message_footer = '----------------------------------------------------------------------------------<br>
  			This is an auto notification from System. Please do not reply.
  		</body>
  	</html>';

		// $email = "admin@kogiran.org";
    $email = "fauzihashim86@gmail.com";
		$message = "<p>Dear Admin,</p>
		<p>".$subject."</p>
    <p>".$txt."</p>
		<p>Regards.</p>";
		$body =  $message_header.$message.$message_footer;
		// mail($email,$subject,$body,$header);
    // $to = "fauzihashim86@gmail.com";
    // $headers = "From: ".$email;
    if(mail($email,$subject,$body,$header)){
      executeQuery("INSERT INTO message(msg_from,msg_email,msg_subject,msg_content)VALUES('$name','$email','$subject','$txt')");
      echo "success";
    } else {
      echo "fail";
    }
  } else if($function == "send"){
    ?>
    <div class="row">
      <div class="col-md-12">
        <div class="form-group">
          <label for="name">Full Name <b class="text-danger">*</b></label>
          <input type="text" class="form-control" id="name" name="name">
        </div>
      </div>
      <div class="col-md-6 col-sm-12">
        <div class="form-group">
          <label for="email">Email <b class="text-danger">*</b></label>
          <input type="email" class="form-control" id="email" name="email">
        </div>
      </div>
      <div class="col-md-6 col-sm-12">
        <div class="form-group">
          <label for="subject">Subject <b class="text-danger">*</b></label>
          <input type="text" class="form-control" id="subject" name="subject" value="<?php echo $_POST['txt'];?>">
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group">
          <label for="message">Message <b class="text-danger">*</b></label>
          <textarea cols="30" rows="10" class="form-control" id="message" name="message"></textarea>
        </div>
      </div>
      <div class="col-md-6 col-sm-12">
        <div class="form-group">
          <?php
          $num1 = (rand(10,100));
          $num2 = (rand(10,100));
          $sum = $num1+$num2;
          ?>
          <label for="answer">Answer this: <?php echo $num1." + ".$num2." =";?> <b class="text-danger">*</b></label>
          <input type="hidden" id="sum" value="<?php echo $sum;?>">
          <input type="text" class="form-control" id="answer" name="answer">
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <b class="text-danger">*</b> required field.
      </div>
    </div>
    <?php
  }
}
?>

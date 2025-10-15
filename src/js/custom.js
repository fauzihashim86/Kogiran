jQuery(document).ready(function() {
	"use strict";
	// Your custom js code goes here.
	window.onscroll = function() {myFunction()};
	var navbar = document.getElementById("navbar");
	var sticky = 1;//navbar.offsetTop;
	function myFunction() {
		if (window.pageYOffset >= sticky) {
			navbar.classList.add("sticky")
		} else {
			navbar.classList.remove("sticky");
		}
		if (window.pageYOffset > 10) {
			$('#return-to-top').show();
		} else {
			$('#return-to-top').hide();
		}
	}
});
function sendMail(task){
	if(task == "donate"){
		$('html, body').animate({ scrollTop: $('#donate').offset().top }, 'slow');
	} else {
		if(task == "volunteer"){
			txt = "Become KOGIRAN Volunteer";
		} else if(task == "partner"){
			txt = "Become KOGIRAN Partner";
		} else {
			txt = "";
		}
		$("#modal-md").modal("show");
		fd = new FormData();
	  fd.append('func',"send");
		fd.append('txt',txt);
		$.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
				$("#modal-md .modal-body").html(data);
			}
		});
		$("#subject").val(txt);
	}
}
function isEmail(email) {
  var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
  return regex.test(email);
}
function submitMail(){
	name = $("#name").val();
	email = $("#email").val();
	subject = $("#subject").val();
	message = $("#message").val();
	sum = $("#sum").val();
	answer = $("#answer").val();
	if(!name || !email || !message || !answer){
		alert("All field is required");
	} else if(isEmail(email) == false) {
		alert("Please enter valid email");
	} else if(sum != answer) {
		alert("Wrong answer");
	} else {
		fd = new FormData();
	  fd.append('func',"mail");
	  fd.append('name',name);
		fd.append('email',email);
		fd.append('subject',subject);
		fd.append('message',message);
		$.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
				if(data == "success"){
					alert("Email has been send.");
					location.reload();
				} else {
					alert("Please contact web admin");
				}
			}
		});
	}
}

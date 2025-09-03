<?
extract($_REQUEST);
ob_start();
ob_clean();
session_start();

if(isset($_POST['submit']))
{

	if(empty($_SESSION['letters_code'] ) ||
	  strcasecmp($_SESSION['letters_code'], $_POST['letters_code']) != 0)
	{
		 $errors = "\n The Captcha Verification does not match!!!";
	}
	
			
	if(empty($errors))
	{
		//sms sending code starts //
	
	// sms text starts
	$mobile_msg = ucfirst($name).','.$mobile.','.$email.','.substr($message,0,105);
	// sms text ends
	
	function sms($user_mobile_number, $sms_text){	
	$enquiry = $sms_text;
	$mobileno = $user_mobile_number;
	$enquiry_msg=urlencode($enquiry);
	$sms_api = "http://india.vtel.in/api/v3/index.php?method=sms&api_key=A0f22597fdf559eaf9642e9339ed99ec4&to=".$mobileno."&sender=WEBCBE&message=".$enquiry_msg."&format=php";
	$murl=$sms_api; 
	$ch = curl_init(); 
	curl_setopt($ch, CURLOPT_URL, $murl); 
	curl_setopt($ch, CURLOPT_HEADER, 1);  
	curl_setopt($ch, CURLOPT_RETURNTRANSFER,1); 
		
	$response = curl_exec($ch); 
	$rsep_idcomp = explode('charset=UTF-8',$response);
	
	curl_close($ch);
	$enquiry = str_replace("+", " ", $enquiry);
	$rsep_id = $rsep_idcomp[1].",".$rsep_idusr[1];
	return true;
	
}
$reciever_mobile_no='9940975500';
$smssender = sms($reciever_mobile_no, $mobile_msg);
//sms sending code ends //

	
		$messages= '<table width="850"  align="left" cellpadding="0" cellspacing="0" style="font-family:Georgia, "Times New Roman", Times, serif; font-size:12px; ">
  <tr>
    <td><table width="800" border="0" align="left" cellpadding="0" cellspacing="0">
        <tr>
          <td align="center" colspan="3"><table align="center" width="100%">
              <tr>
                <td align="left" height="50" style="font-size:22px; font-weight:bold; color:#3b488b;">Future Era</td>
                
              </tr>
            </table></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left" colspan="2" style="color:#3b488b; font-size:13px; font-weight:bold;">Enquiry From '.$name.'</td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="30%" align="left" style=" font-size:12px; font-weight:bold;">Name</td>
          <td width="65%" align="left">'.$name.'</td>
        </tr>
        <tr>
          <td height="40" >&nbsp;</td>
          <td align="left" style=" font-size:12px; font-weight:bold;">Email id</td>
          <td align="left">'.$email.'</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left" style=" font-size:12px; font-weight:bold;">Mobile number</td>
          <td align="left">'.$mobile.'</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left" style=" font-size:12px; font-weight:bold;">Message</td>
          <td align="left">'.$message.'</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left">Warm Regards, </td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left">Future Era</td>
          <td>&nbsp;</td>
        </tr>
        
      </table></td>
  </tr>
</table>';

$subject="Enquiry From ".$name;
$to="info@futureera.in";

// Additional headers

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: '.$name.' <'.$email.'>' . "\r\n";
		
$res1=mail($to , $subject, $messages, $headers);
if($res1)
{
	$msg="Your Details Are Mailed Successfully. We Will Contact You As Soon As Possible!!!";
}
}



}
//echo $messages;

?>
<!doctype html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Futureera</title>
<meta charset="utf-8" />
<!-- Meta -->
<meta name="keywords" content="" />
<meta name="author" content="" />
<meta name="robots" content="" />
<meta name="description" content="" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="shortcut icon" href="images/favicon.ico" />
<link rel="stylesheet" media="screen" href="js/bootstrap/bootstrap.min.css" type="text/css" />
<link rel="stylesheet" href="js/mainmenu/menu.css" type="text/css" />
<link rel="stylesheet" href="css/default.css" type="text/css" />
<link rel="stylesheet" href="css/layouts.css" type="text/css" />
<link rel="stylesheet" href="css/shortcodes.css" type="text/css" />
<link rel="stylesheet" media="screen" href="css/responsive-leyouts.css" type="text/css" />
<link rel="stylesheet" href="js/masterslider/style/masterslider.css" />
<link rel="stylesheet" href="css/font-awesome/css/font-awesome.min.css" />
<link rel="stylesheet" type="text/css" href="css/Simple-Line-Icons-Webfont/simple-line-icons.css" media="screen" />
<link rel="stylesheet" href="css/et-line-font/et-line-font.css" />
<link href="js/animations/css/animations.min.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" type="text/css" href="js/cubeportfolio/cubeportfolio.min.css" />
<link href="js/owl-carousel/owl.carousel.css" rel="stylesheet" />
<link rel="stylesheet" href="js/ytplayer/ytplayer.css" />
<link rel="stylesheet" href="js/custom-scrollbar/jquery.mCustomScrollbar.css" />
<link rel="stylesheet" type="text/css" href="js/tabs/assets/css/responsive-tabs.css" />
<link rel="stylesheet" type="text/css" href="js/smart-forms/smart-forms.css" />
</head>

<body>
<div class="site_wrapper">
  <? include "header.php" ?>
  
  <!-- end of masterslider -->
  <div class="clearfix"></div>
  <section>
    <div class="header-inner two">
      <div class="inner text-center">
      
      </div>
      <div class="overlay bg-opacity-5"></div>
      <img src="images/contact-us-header-img.jpg" alt="" class="img-responsive" /> </div>
  </section>
  <br>
  <div class="clearfix"></div>
  <section>
    <div class="pagenation-holder">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
           
          </div>
          <div class="col-md-4 text-right">
            <div class="pagenation_links"><a href="index.php">Home </a><i> / </i> Contact Us</div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <div class="clearfix margin-top3"></div>
  <section class="sec-padding">
    <div class="container">
      <div class="row">
        <div class="col-md-8">
          <div class="smart-forms bmargin"> <br />
            <br />
            <? if($errors!='') { ?>
            <p> <em><strong>
              <?=$errors?>
              </strong></em> </p>
            <? } ?>
            <? if($msg!='') { ?>
            <p> <em><strong>
              <?=$msg?>
              </strong></em> </p>
            <? } ?>
            <form name="form1" method="post" action="#" id="smart-form">
              <div>
                <div class="section">
                  <label class="field prepend-icon">
                    <input type="text" name="name" id="name" class="gui-input" placeholder="Name" />
                    <span class="field-icon"><i class="fa fa-user"></i></span> </label>
                </div>
                <!-- end section -->
                
                <div class="section">
                  <label class="field prepend-icon">
                    <input type="text" name="email" id="email" class="gui-input" placeholder="Email" />
                    <span class="field-icon"><i class="fa fa-envelope"></i></span> </label>
                </div>
                <!-- end section -->
                
                <div class="section colm colm6">
                  <label class="field prepend-icon">
                    <input type="text" name="mobile" id="mobile" class="gui-input" placeholder="Mobile Number" />
                    <span class="field-icon"><i class="fa fa-phone-square"></i></span> </label>
                </div>
                <!-- end section --> 
                
                <!-- end section -->
                
                <div class="section">
                  <label class="field prepend-icon">
                    <textarea class="gui-textarea" id="message" name="message" placeholder="Message"></textarea>
                    <span class="field-icon"><i class="fa fa-comments"></i></span> </label>
                </div>
                <!-- end section -->
                <div class="section"> <img src="captcha_code_file.php?rand=<?php echo rand(); ?>" id='captchaimg' style=" border: 1px solid #ccc; height:32px; width:90px;">&nbsp;<a href='javascript: refreshCaptcha();'><img src="images/refresh.gif"></a>&nbsp;
                  <input type="text" name="letters_code" id="6_letters_code" value="" size="6" tabindex="1" placeholder="Captcha Code" style="border:1px solid #ccc; width:150px !important; height:33px;"/>
                </div>
                
                <!-- end .result  section --> 
                
              </div>
              <!-- end .form-body section -->
              <div class="form-footer">
                <button type="submit" name="submit" value="Send Enquiry" data-btntext-sending="Sending..." class="button btn-primary orange-2" onClick="return checkForm(this)">Submit </button>
                <button type="reset" class="button"> Cancel </button>
              </div>
              <!-- end .form-footer section -->
            </form>
          </div>
          <!-- end .smart-forms section --> 
        </div>
        <div class="col-md-4 col-sm-12 colmargin clearfix">
        <h4 class="uppercase footer-title less-mar3" style="color:#333">Futureera</h4>
               <div class="clearfix"></div>
        <ul class="address-info no-border">
          <li><img src="images/office-icon.png">&nbsp;&nbsp;No.1042/1, First Floor, Bharathiyar Road, <br><font style="padding-left:8%">P.N Palayam, Coimbatore - 641037.</font></li>
          <li><img src="images/mobile-icon.png">&nbsp;&nbsp;  (+91) 99409 75500 , 97915 93609  </li>
                     <li><img src="images/phone-icon.jpg">&nbsp;&nbsp;  0422 4399300 </li>
          <li class="last"><i class="fa fa-envelope"></i>  info@futureera.in </li>
        </ul>
        
        <div id="map" class="map">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d823.3064353020875!2d76.9856213502285!3d11.01403770113936!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba859b5364644d9%3A0x28e8e475258bcddd!2sFUTURE+ERA!5e0!3m2!1sen!2sin!4v1448457614614" width="100%" height="300" frameborder="0" style="border:0" allowfullscreen></iframe>
    </div>
      </div>
        
        <div class="clearfix"></div>
  
  
      </div>
    </div>
  </section>
  
  <div class="clearfix"></div>
  <div class="clearfix margin-top3"></div>
  <? include "footer.php"?>
  <a href="#" class="scrollup"></a><!-- end scroll to top of the page--> 
  
</div>
<!--end sitewraper--> 

<!-- ========== Js Files ========== --> 

<script type="text/javascript" src="js/universal/jquery.js"></script> 
<script src="js/bootstrap/bootstrap.min.js" type="text/javascript"></script> 
<script src="js/mainmenu/customeUI.js"></script> 
<script src="js/mainmenu/jquery.sticky.js"></script> 
<script src="js/scrolltotop/totop.js"></script> 
<script src="js/custom-scrollbar/jquery.mCustomScrollbar.concat.min.js"></script> 
<script src="js/tabs/assets/js/responsive-tabs.min.js" type="text/javascript"></script> 
<script src="js/scripts/functions.js" type="text/javascript"></script>
</div>
<!--end thumb-->

</div>
</section>
</div>
</div>
</div>
<!-- ========== end demo panel ========== --> 
<script type="text/javascript">
function checkForm(form1)
{
	
	if(document.form1.name.value.length == 0)
	{
		alert("Please Enter Your Name");
		document.form1.name.focus(); 
	    return false;
	}
	
	if(document.form1.email.value.length == 0)
	{
		alert("Please Enter Your Email");
		document.form1.email.focus(); 
	    return false;
	}
	if(document.form1.email.value.search(/^\w+((-\w+)|(\.\w+))*\@[A-Za-z0-9]+((\.|-)[A-Za-z0-9]+)*\.[A-Za-z0-9]+$/) == -1)
	{
	alert("Please Enter Valid Email-Id");
	document.form1.email.value = "";
	document.form1.email.focus();
	return false;
	}
	if(document.form1.mobile.value.length == 0)
	{
		alert("Please Enter Your Mobile Number");
		document.form1.mobile.focus(); 
	    return false;
	}
	if(isNaN(document.form1.mobile.value)){
		alert("Please Enter Valid Mobile Number");
		document.form1.mobile.value = "";
		document.form1.mobile.focus();
		return false;
	}
	if(document.form1.mobile.value.length <10)
	{
		alert("Mobile Number Must Be 10 Digits");
		document.form1.mobile.focus(); 
	    return false;
	}
	if(document.form1.message.value.length == 0)
	{
		alert("Please Enter Your Message");
		document.form1.message.focus(); 
	    return false;
	}
	if(document.form1.letters_code.value.length == 0)
	{
		alert("Please Enter Captcha Verification Code");
		document.form1.letters_code.focus(); 
	    return false;
	}
	
}
</script> 
<!--java script for captcha image refresh starts--> 
<script language='JavaScript' type='text/javascript'>
function refreshCaptcha()
{
	var img = document.images['captchaimg'];
	img.src = img.src.substring(0,img.src.lastIndexOf("?"))+"?rand="+Math.random()*1000;
}
</script> 

 <!--Start Google Analytic Code -->
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-70714403-1', 'auto');
  ga('send', 'pageview');

</script>
 <!--End Google Analytic Code -->

<!--java script for captcha image refresh ends-->
</body>
</html>
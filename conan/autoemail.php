<?php

date_default_timezone_set("Asia/Manila");
set_time_limit(0);
ini_set('memory_limit', '-1');

include_once('config_ini.php');
include_once('error_handler.php');
include_once('adodb5/adodb.inc.php');
include_once('mailer/class.phpmailer.php');

$conn = ADONewConnection("mysqli");
$oDbConn = $conn->Connect($hostname, $hostusername, $hostpasswd);

// $mail_to = 'paul.abarientos@msl.com.ph;marmon.mondoc@msl.com.ph;rainier.martinez@msl.com.ph;jonathan.delacruz@msl.com.ph;joseph.sy@msl.com.ph;aljon.belista@msl.com.ph;gelo.orosa@msl.com.ph;christorey.agravante@msl.com.ph;tommy.varela@msl.com.ph;cassiopeia.fulgencio@msl.com.ph';
// $mail_cc = 'carmichael.delacruz@msl.com.ph';

$mail_to = 'paul.abarientos@msl.com.ph';
$mail_cc = 'abarientos.paul@gmail.com';


if($oDbConn == false){
	echo "\n\tQUERY => \n\tERRORNO => ".$conn->ErrorNo()."\n\tERRORMSG => ".$conn->ErrorMsg(),E_USER_ERROR;
	echo "local:{$hostname}||user:{$hostusername}||pwd:{$hostpasswd}";
	trigger_error("local:{$hostname}||user:{$username}||pwd:{$passwd}\n\tQUERY ERR=> Conn error \n\tERRORNO => ".$conn->ErrorNo()."\n\tERRORMSG => ".$conn->ErrorMsg(),E_USER_ERROR);die;
	
}else{

    if(function_exists('shell_exec')) {
       echo "exec is enabled";
       }else{
		 echo "exec is not enabled";
	}

	$qry_server = "SELECT * FROM {$hostdbase}.tblserver WHERE status='0' AND email_success ='0'";

	$rs_server = $conn->Execute($qry_server);	
	if(!$rs_server){
		echo trigger_error("\n\tQUERY ERR=> {$qry_server} \n\tERRORNO => ".$conn->ErrorNo()."\n\tERRORMSG => ".$conn->ErrorMsg(),E_USER_ERROR);	
	}else{

		if($rs_server->RecordCount()>0){

			while (!$rs_server->EOF) {		

				$htmlBody = "";

		        $htmlBody .= "<p style='font-family: Calibri, Geneva, sans-serif; align:justify;'>Dear Team,</p>";
				$htmlBody .= "<p style='font-family: Calibri, Geneva, sans-serif; align:justify;'>Good day, one of our server is having connection difficulties. Server details below: </p>";
					
		        $rec_id = $rs_server->fields['id'];
		        $server_location = $rs_server->fields['server_location'];
		        $ip_address = $rs_server->fields['ip_address'];
		        $last_checked = $rs_server->fields['last_checked'];

				$htmlBody .= "<p style='font-family: Calibri, Geneva, sans-serif; align:justify;'>Server Location: <strong>".$server_location."</strong>";
				$htmlBody .= "<br>IP Address: <strong>".$ip_address."</strong>";
				$htmlBody .= "<br>Last Checked: <strong>".$last_checked."</strong></p>";

                automail('Server connection error', $htmlBody , $mail_to, $mail_cc,$rec_id);

                $rs_server->MoveNext();

               }
				
			}else{
				exit;
			}	

		}

	}



function automail($subject,$msg,$mail_to,$mail_cc,$rec_id)
{	
	global $hostname,$hostusername,$hostpasswd,$hostdbase,$conn;

	$msgcontent='';
	$mail = new PHPMailer();
	
	$mail->IsSMTP();
	$mail->SMTPDebug = 2;

	//gmail setup
	$mail->Host = "smtp.gmail.com"; 
	$mail->SMTPAuth = true;
	$mail->Username = "correctiveaction.noreply@gmail.com";
	$mail->Password = "ffuajbnmcsddcovo";
	$mail->Port = "465";
	$mail->SMTPSecure = 'ssl';

	$mail->From = "correctiveaction.noreply@gmail.com";
	$mail->FromName = 'MSL-SERVER AND WEBSITE MONITORING';


	$email_addresses = explode(";",$mail_to);

    foreach($email_addresses as $email)
    { 	if(!empty($email))
		{
			$mail->AddAddress($email);	
		}
    }

	//$mail->AddBCC('abarientos.paul@gmail.com');

	$mail->IsHTML(true);

	//$mail->AddAttachment($value);

	$mail->AddCC($mail_cc);
	
	$mail->Subject = $subject;

	$msg .= "<br><br>";
	$msg .= "This is an auto-generated email. Please do not reply.";

	$mail->Body = $msg;
	
	$now = date('Y-m-d H:i:s');


	if(!$mail->Send()){
		print_r(error_get_last());
		echo '<br>SENDING EMAIL FAILED'.chr(10);
		echo $mail_to;		
		$err  =	"=====================".chr(10);
		$err .= "SENDING EMAIL FAILED".chr(10);
		$err .=	date('Y-m-d H:i:s', time()).chr(10);
		$err .= $mail_to.chr(10);

		//$err .=	$mailtouser.chr(10);
		write(MAILLOG,$err);

		 $last_emailed = "SEND EMAIL FAILED"." ".date('Y-m-d h:i:s A', time());

		 //$qry_car = "UPDATE {$hostdbase}.trx03_feedback_car SET last_emailed = '{$last_emailed}' WHERE car_id='{$car_id}'";
		 //$rs_car = $conn->Execute($qry_car);


	}else{
		echo '<br>SEND EMAIL SUCCESS'.chr(10);
		$success  =	"=====================".chr(10);
		$success .=	date('Y-m-d H:i:s', time()).chr(10);
		$success .=	"SEND EMAIL SUCCESS ".chr(10);
		$success .= "TO: ".$mail_to.chr(10);
		$success .= "CC TO: ".$mail_cc.chr(10);

		// foreach ($arr_del as $key => $value) {
		// 	$success .=	$value.chr(10); //comment to live log
		// 	echo $mail_to.' delete: '.$value.chr(10);
		// 	$rs  = $conn->Execute($value);
		// 	if(!$rs){
		// 		trigger_error("\n\tQUERY ERR=> {$value} \n\tERRORNO => ".$conn->ErrorNo()."\n\tERRORMSG => ".$conn->ErrorMsg(),E_USER_ERROR);	
		// 	}
		// }
		
		 write(MAILLOG,$success);

		 $last_emailed = "SEND EMAIL SUCCESS"." ".date('Y-m-d h:i:s A', time());

		 $qry_server = "UPDATE {$hostdbase}.tblserver SET email_success = '1' WHERE id='{$rec_id}'";
		 $rs_server = $conn->Execute($qry_server);	

	}

}

function write($filename='',$msg='')
{		
	$fp = fopen($filename, "a+");
	fwrite($fp, $msg);
	fclose($fp);		
}

?>

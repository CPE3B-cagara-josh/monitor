<?php

// user defined error handling function
function userErrorHandler($errno, $errmsg, $filename, $linenum, $vars)
{
	define (ERRFILENAME		,"error.log");						
	define (ERRLOGPATH		,realpath(dirname(__FILE__)).'/logs/' . ERRFILENAME);

	// timestamp for the error entry
	$dt = date("Y-m-d H:i:s");

	// define an assoc array of error string
	// in reality the only entries we should
	// consider are E_WARNING, E_NOTICE, E_USER_ERROR,
	// E_USER_WARNING and E_USER_NOTICE
	$errortype = array (
	E_ERROR           => "Error",
	E_WARNING         => "Warning",
	E_PARSE           => "Parsing Error",
	E_NOTICE          => "Notice",
	E_CORE_ERROR      => "Core Error",
	E_CORE_WARNING    => "Core Warning",
	E_COMPILE_ERROR   => "Compile Error",
	E_COMPILE_WARNING => "Compile Warning",
	E_USER_ERROR      => "User Error",
	E_USER_WARNING    => "User Warning",
	E_USER_NOTICE     => "User Notice",
	E_STRICT          => "Runtime Notice",
	E_DEPRECATED	  => "Deprecated"
	);
	// set of errors for which a var trace will be saved
//	$user_errors = array(E_USER_ERROR, E_USER_WARNING, E_USER_NOTICE);
	$user_errors = array(E_USER_ERROR,E_ERROR,E_DEPRECATED);

	$err  = $dt . ",";
	$err .= $cIP . ",";
	$err .= $errno . ",";
	$err .= $errortype[$errno] . ",";
	$err .= $errmsg . ",";
	$err .= $filename . ",";
	$err .= $linenum ;
	$err = addslashes($err);
	
	// save to the error log, and e-mail me if there is a critical user error
	 $errLog = "========================================\n";
    $errLog .= "[DATETIME] " 		. $dt . 			"\n";
    $errLog .= "[SERVERADDR] " 	. $cIP . 		"\n";
    $errLog .= "[ERRORNUM] " 		. $errno .		 "\n";
    $errLog .= "[ERRORTYPE] " 	. $errortype[$errno] . "\n";
    $errLog .= "[ERRORMSG] " 		. $errmsg . 	"\n";
    $errLog .= "[SCRIPTNAME] " 	. $filename . 	"\n";
    $errLog .= "[SCRIPTLINENUM] " . $linenum . 	"\n\n";
	#echo $errLog;
	error_log($errLog, 3, ERRLOGPATH);
}


// we will do our own error handling
error_reporting(0);
//error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);
$old_error_handler = set_error_handler("userErrorHandler", E_ALL & ~E_DEPRECATED);

//$old_error_handler = set_error_handler("userErrorHandler", E_ALL&~E_NOTICE);
////$old_error_handler = set_error_handler("userErrorHandler", E_ALL);
//$old_error_handler = set_error_handler("userErrorHandler", E_USER_ERROR);



$GLOBALS['ErrTxt'] = "";
?>
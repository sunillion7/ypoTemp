<?php
/* For maintaining common settings and includes */

/* JS min library file */
require_once 'JSMin.php';

/* Include functions */
require_once 'functions.php';

/* current directory path */
$rootPath = $currentDirectory = $_SERVER['DOCUMENT_ROOT'] . "/";
$currentYear = date('Y');

/* Generate CSP Nonce */
$cspNonce = base64_encode(random_bytes(16));

/* Set Content Security Policy (Report-Only to prevent breaking production initially) */
$cspRules = [
	"default-src 'self'",
	"script-src 'self' 'nonce-$cspNonce' 'strict-dynamic' https://forms.yourpractice.online https://www.ypo.education https://assets.yourpractice.online https://www.google.com https://www.gstatic.com https://www.google-analytics.com https://connect.facebook.net",
	"style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
	"img-src 'self' data: https://assets.yourpractice.online https://www.facebook.com",
	"font-src 'self' data: https://fonts.gstatic.com",
	"frame-src 'self' https://www.ypo.education https://www.google.com https://www.youtube.com https://player.vimeo.com",
	"connect-src 'self' https://www.google-analytics.com",
	"report-uri /csp-report.php",
	"report-to csp-endpoint"
];
header('Report-To: {"group":"csp-endpoint","max_age":10886400,"endpoints":[{"url":"/csp-report.php"}]}');
header("Content-Security-Policy: " . implode("; ", $cspRules));

/* Current Protocol */
$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$currentURL = $_SERVER['REQUEST_URI'];

/* Current Domain URL */
$currentDomain = $protocol . $_SERVER['HTTP_HOST'];

/* Developer Mode */
$developerMode = "off";
if (isset($_GET['ydevmode']) && $_GET['ydevmode'] == 'on') {
	$developerMode = $_GET['ydevmode'];
	$currentDirectory = "/";
	error_reporting(E_ALL);
	ini_set("display_errors", "on");
} else {
	error_reporting(0);
	ini_set("display_errors", "off");
}

/* Hide Tracking codes */
$hideTrackingCodes = "off";
if (isset($_GET['htc']) && $_GET['htc'] == 'on') {
	$hideTrackingCodes = $_GET['htc'];
}

/* Includes path */
DEFINE('COMMON_PATH', $currentDirectory . "common/");

/* CMS Form js file */
DEFINE('CMS_FORM_JS', "https://forms.yourpractice.online/js/ypo-cms-forms-functions-min.js");

/* Assets Domain URL */
DEFINE('ASSETS_URL', 'https://assets.yourpractice.online/');

/* Scripts path */
/* DEFINE('SCRIPTS_PATH', ASSETS_URL."scripts/"); */
DEFINE('SCRIPTS_PATH', COMMON_PATH.'js/');

/* Loading icon */
DEFINE('LOADER_SMALL', '/loading/');
DEFINE('LOADER_IMG', ASSETS_URL.'1937/loader-small.gif');

/* Accessibility Statement URL */
DEFINE('ACCESSIBILITY_STATEMENT_URL', 'https://common.yourpractice.online/ada/website-accessibility-statement.php');

/* Browsers download links and icons */
DEFINE('IE_BROWSER', 'https://www.microsoft.com/en-in/download/internet-explorer.aspx');
DEFINE('IE_BROWSER_ICON', ASSETS_URL . '1937/internet-explorer.png');
DEFINE('CHROME_BROWSER', 'https://www.google.com/intl/en_in/chrome/');
DEFINE('CHROME_BROWSER_ICON', ASSETS_URL . '1937/google-chrome.png');
DEFINE('FIREFOX_BROWSER', 'https://www.mozilla.org/en-US/firefox/new/');
DEFINE('FIREFOX_BROWSER_ICON', ASSETS_URL . '1937/firefox.png');
DEFINE('SAFARI_BROWSER', 'https://support.apple.com/downloads/safari');
DEFINE('SAFARI_BROWSER_ICON', ASSETS_URL . '1937/safari.png');


/* Common Setting file */
require_once $rootPath . 'configs/settings.php';

/* Images path constant */
$localhostIps = array('127.0.0.1', '::1');
if (!in_array($_SERVER['REMOTE_ADDR'], $localhostIps)) {
	if (empty(trim($cmsWebsiteId))) {
		echo "<div style='background:#7b1b1b;color:#fff;text-align:center;padding:10px 0;border-radius:5px;'>Please enter CMS Website ID in configs/settings file.</div>";
		exit;
	}
	$cmsWebsiteId = trim($cmsWebsiteId);
	DEFINE('ASSETS_PATH', ASSETS_URL . "$cmsWebsiteId/");
	DEFINE('IMG_PATH', ASSETS_URL . "$cmsWebsiteId/");
	DEFINE('THREE_D_IMG_PATH', ASSETS_URL . "$cmsWebsiteId/$threeDImagesFolderName/");
	Define('OG_IMAGE', ASSETS_URL . "$cmsWebsiteId/" . $ogImageplaceholder);
} else {
	$imagesFolderName = trim($imagesFolderName);
	$imagesFolderName = trim($imagesFolderName, '/');
	DEFINE('ASSETS_PATH', "/");
	DEFINE('IMG_PATH', "/$imagesFolderName/");
	DEFINE('THREE_D_IMG_PATH', "/$threeDImagesFolderName/");
	Define('OG_IMAGE', "/$imagesFolderName/" . $ogImageplaceholder);
}

/* Canonical URL code starts */
$url_parts = parse_url($_SERVER['REQUEST_URI']);
if(isset($url_parts['query'])){
	parse_str($url_parts['query'], $url_params);
}else{
	$url_params = array();
}

$remove_params = array('dfw', 'htc', 'ydevmode');
foreach($url_params as $key => $val){
	if (in_array($key, $remove_params)){
		unset($url_params[$key]);
	}
}

$query_string_params = '';
if(!empty($url_params)) {
	$query_string_params = "?".http_build_query($url_params);
}

$request_uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$canonical_url = $_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['HTTP_HOST'].$request_uri.$query_string_params;

/* Canonical URL code ends */
$protocol = isset($_SERVER['HTTPS']) && 
$_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
$base_url = $protocol . $_SERVER['HTTP_HOST'] . '/';

// Hide PHP
function hide_email($email) {
	global $cspNonce;
	$character_set = '+-.0123456789@ABCDEFGHIJKLMNOPQRSTUVWXYZ_abcdefghijklmnopqrstuvwxyz';
	$key = str_shuffle($character_set);
	$cipher_text = '';
	$id = 'e' . rand(1, 999999999);
	for ($i = 0; $i < strlen($email); $i += 1) $cipher_text .= $key[strpos($character_set, $email[$i])];
	$script = 'var a="' . $key . '";var b=a.split("").sort().join("");var c="' . $cipher_text . '" ;var d="" ;';
	$script .= 'for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));';
	$script .= 'document.getElementById("' . $id . '").innerHTML="<a href=\\" mailto:"+d+"\\">"+d+"</a>"';
	$script = '<script nonce="' . $cspNonce . '">/*<![CDATA[*/' . $script . '/*]]>*/</script>';
	return '<span id="' . $id . '">[javascript protected email address]</span>' . $script;
}

/* Current Protocol */
$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$currentURL = $_SERVER['REQUEST_URI'];

//Current Domain URL
$currentDomain = $protocol . $_SERVER['HTTP_HOST'];
//Current Page URL
$pageUrl = $currentDomain . $currentURL;

// Check URL ends with '?' or '&'
if (preg_match('/\?/', $_SERVER['REQUEST_URI'])) {
	$idUrl =  $_SERVER['REQUEST_URI'] . "&";
} else {
	$idUrl = "/?";
} ?>
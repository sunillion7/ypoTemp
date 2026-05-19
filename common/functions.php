<?php
/* Function to get minified content of js files */
function compressJs($array_name, $is_dev_mode) {
	global $cspNonce;
	$jsFiles = $GLOBALS[$array_name];
	$buffer = "";
	if ($is_dev_mode == 'on') {
		foreach ($jsFiles as $file) {
			$buffer .= "<script src='$file' nonce='$cspNonce' defer></script>";
		}
	} else {
		$cacheDir = $_SERVER['DOCUMENT_ROOT'] . '/cache/';
		$cacheFile = $cacheDir . 'compressed-' . md5(implode(',', $jsFiles)) . '.js';
		$cacheValid = true;
		
		// Check if cache exists and is newer than all source files
		if (file_exists($cacheFile)) {
			$cacheTime = filemtime($cacheFile);
			foreach ($jsFiles as $file) {
				if (file_exists($file) && filemtime($file) > $cacheTime) {
					$cacheValid = false;
					break;
				}
			}
		} else {
			$cacheValid = false;
		}

		if (!$cacheValid) {
			foreach ($jsFiles as $file) {
				if (file_exists($file)) {
					$buffer .= fileGetContents($file) . "\n";
				}
			}
			$minified = JSMin::minify($buffer);
			if (!is_dir($cacheDir)) {
				mkdir($cacheDir, 0755, true);
			}
			file_put_contents($cacheFile, $minified);
		}
		
		$cacheUrl = str_replace($_SERVER['DOCUMENT_ROOT'], '', $cacheFile);
		$buffer = "<script src='$cacheUrl' nonce='$cspNonce' defer></script>";
	}
	if (isset($buffer) && $buffer != '') {
		return $buffer;
	} else {
		return 1;
	}
}

/* Function to get file content */
function fileGetContents($file){
	return file_get_contents($file);
}

/* Function to get CMS Form Script */
function getCMSFormScript(){
	global $cspNonce;
	$cmsFormConfigs = '';
	$cs_json_path = $_SERVER['DOCUMENT_ROOT'] . "/configs/cs/fm.json";
	if (!file_exists($cs_json_path)) {
		$cmsFormConfigs = "alert('Form Configuration Requirements is missed. Please contact to Technical Team.');";
	} else {
		$recaptchaConfig = fileGetContents($cs_json_path);
		$cmsFormConfigs = "$(document).ready(function(e) {
			$('body').YPOCMSFormsPlugin({
				websiteDateFormat: 'd-M-Y',
				websiteTimeFormat: 'h:i A',
				confirmOnNavigation: false,
				pageBreak: false,
				recaptchaConfig: JSON.stringify(" . $recaptchaConfig . ")
			});
		});";
	}
	$cmsFormConfigs = trim(preg_replace('/\s\s+/', ' ', $cmsFormConfigs));
	echo "<script nonce='$cspNonce'>$cmsFormConfigs</script>";
} ?>
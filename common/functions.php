<?php
/* Function to get minified content of js files */
function compressJs($array_name, $is_dev_mode) {
	$jsFiles = $GLOBALS[$array_name];
	$buffer = "";
	if ($is_dev_mode == 'on') {
		foreach ($jsFiles as $file) {
			$buffer .= "<script src='$file' defer></script>";
		}
	} else {
		foreach ($jsFiles as $file) {
			$buffer .= fileGetContents($file);
		}
		if (isset($buffer) && $buffer != '') {
			$buffer = "<script>" . JSMin::minify($buffer) . "</script>";
		}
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
	echo "<script>$cmsFormConfigs</script>";
} ?>
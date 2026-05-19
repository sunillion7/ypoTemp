<?php
/* For maintaining css */
function compress($buffer) {
	global $imagesFolderName, $cmsWebsiteId, $threeDImagesFolderName, $localhostIps;
	$buffer = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $buffer);
	$buffer = str_replace(array(': ', ' {', '{ ', ' }', '} ', '; ', ', '), array(':', '{', '{', '}', '}', ';', ','), $buffer);
	$buffer = str_replace(array("\r\n", "\r", "\n", "\t", '  ', '    '), '', $buffer);
	if(!in_array($_SERVER['REMOTE_ADDR'], $localhostIps)){
		$local_paths = array("/$imagesFolderName/", "/$threeDImagesFolderName/");
		$assets_paths = array(ASSETS_URL."$cmsWebsiteId/", ASSETS_URL."$cmsWebsiteId/$threeDImagesFolderName/");
		$buffer = str_replace($local_paths, $assets_paths, $buffer);
	}
	return trim($buffer);
}

/* Adding individual page css files */
if(isset($pageRelatedCssFiles) && !empty($pageRelatedCssFiles)){
	$css_files = array_merge($css_files, $pageRelatedCssFiles);
}
global $cspNonce;

/* Process and Inline Critical CSS */
if (isset($criticalCssFiles) && !empty($criticalCssFiles)) {
	$criticalBuffer = "";
	foreach ($criticalCssFiles as $file) {
		if (file_exists(CSS_PATH.$file)) {
			$criticalBuffer .= file_get_contents(CSS_PATH.$file);
		}
	}
	if ($criticalBuffer !== "") {
		echo '<style nonce="'.$cspNonce.'">' . compress($criticalBuffer) . '</style>' . "\n";
	}
}

if ($developerMode == 'on') {
	for($i=0; $i<count($css_files); $i++){
		$cssId = 'dev-css-' . $i;
		echo '<link id="'.$cssId.'" rel="preload" href="'.CSS_PATH.$css_files[$i].'" as="style">';
		echo '<script nonce="'.$cspNonce.'">document.getElementById("'.$cssId.'").addEventListener("load", function() { this.rel = "stylesheet"; });</script>';
		echo '<noscript><link href="'.CSS_PATH.$css_files[$i].'" rel="stylesheet"></noscript>';
	}
} else {
	$cacheDir = $_SERVER['DOCUMENT_ROOT'] . '/cache/';
	$cacheFile = $cacheDir . 'compressed-' . md5(implode(',', $css_files)) . '.css';
	$cacheValid = true;
	
	if (file_exists($cacheFile)) {
		$cacheTime = filemtime($cacheFile);
		foreach ($css_files as $file) {
			if (file_exists(CSS_PATH.$file) && filemtime(CSS_PATH.$file) > $cacheTime) {
				$cacheValid = false;
				break;
			}
		}
	} else {
		$cacheValid = false;
	}

	if (!$cacheValid) {
		$buffer = "";
		foreach ($css_files as $file) {
			if (file_exists(CSS_PATH.$file)) {
				$buffer .= file_get_contents(CSS_PATH.$file);
			}
		}
		$minified = compress($buffer);
		if (!is_dir($cacheDir)) {
			mkdir($cacheDir, 0755, true);
		}
		file_put_contents($cacheFile, $minified);
	}
	
	$cacheUrl = str_replace($_SERVER['DOCUMENT_ROOT'], '', $cacheFile);
	echo '<link id="prod-css" rel="preload" href="'.$cacheUrl.'" as="style">';
	echo '<script nonce="'.$cspNonce.'">document.getElementById("prod-css").addEventListener("load", function() { this.rel = "stylesheet"; });</script>';
	echo '<noscript><link href="'.$cacheUrl.'" rel="stylesheet"></noscript>';
} ?>
<?php
global $cspNonce, $developerMode, $pageHasCMSForm;

/* 1. Load jQuery Core (Nonced and Deferred) */
if (defined('JQUERY_LIBRARY_FILE')) {
	echo '<script src="' . JQUERY_LIBRARY_FILE . '" nonce="' . $cspNonce . '" defer></script>' . "\n";
}

/* For maintaining Javascript */
/* 2. Load and Compress Common JS Files */
if (isset($commonJsFiles) && !empty($commonJsFiles)) {
	echo compressJs('commonJsFiles', $developerMode) . "\n";
}

/* 3. Load and Compress Page-Specific JS Files */
if (isset($pageRelatedJsFiles) && !empty($pageRelatedJsFiles)) {
	echo compressJs('pageRelatedJsFiles', $developerMode) . "\n";
}

/* 4. Load CMS Form Scripts (Only if required on this page) */
if (isset($pageHasCMSForm) && $pageHasCMSForm === 'true') {
	echo '<script src="' . CMS_FORM_JS . '" nonce="' . $cspNonce . '" defer></script>' . "\n";
	getCMSFormScript();
}

/* Tracking Code at bottom of the Page */
if ($hideTrackingCodes == "off") {
	require_once 'configs/tracking-codes-before-closing-body-tag.php';
} ?>
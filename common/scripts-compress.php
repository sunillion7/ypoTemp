<?php
/* For maintaining Javascript */
/* Adding individual page js files */
if (isset($pageRelatedJsFiles) && !empty($pageRelatedJsFiles)) {
	$commonJsFiles = array_merge($pageRelatedJsFiles, $commonJsFiles);
}
/* CMS Form configs */
if(isset($pageHasCMSForm) && $pageHasCMSForm == 'true'){
	array_push($commonJsFiles, CMS_FORM_JS);
	getCMSFormScript();
}
/* JS Code */
echo compressJs('commonJsFiles', $developerMode);
/* Tracking Code at bottom of the Page */
if ($hideTrackingCodes == "off") {
	require_once 'configs/tracking-codes-before-closing-body-tag.php';
} ?>
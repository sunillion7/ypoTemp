<!-- CSS Theme Configuration starts -->
<style>
	:root {
		--cmsWebsiteId: <?php echo $cmsWebsiteId ?>;
		--themeOneBg: <?php echo $themeOneBg ?>;
		--themeTwoBg: <?php echo $themeTwoBg ?>;
		--themeThreeBg: <?php echo $themeThreeBg ?>;
		--themeFourBg: <?php echo $themeFourBg ?>;
		--fontDark: <?php echo $fontDark ?>;
		--fontLight: <?php echo $fontLight ?>;
		--siteFontColor: <?php echo $siteFontColor ?>;
		--headingFont: <?php echo $headingFont ?>;
		--siteFont: <?php echo $siteFont ?>;
	}
</style>
<?php require_once 'common/css.php'; ?>
<?php if ($developerMode == 'on') {
	echo "<script src='".JQUERY_LIBRARY_FILE."'></script>";
} else {
	echo "<script>".fileGetContents(JQUERY_LIBRARY_FILE)."</script>";
}
echo "<script>URLEndsWith = '".$URLEndsWith."'</script>";
?>
<!-- Javascript configuration starts -->
<?php $jsConfig = "jQuery(function($){
	$('body').ypoPlugin({
		themeOneBg: '$themeOneBg',
		multiMedia: '$multiMedia',
		scroller: $scroller,
		scrollProgress: $scrollProgress,
		mobileMenu: $mobileMenu,
		slideMenu: $slideMenu,
		slideType: '$slideType',
		mobileMenuStartsFrom: '$mobileMenuStartsFrom',
		siteMap: $siteMap,
		siteMapUrl: '$siteMapUrl',
		countryCode: $countryCode,
		showCountryCode: $showCountryCode,
		phoneNumbers: $phoneNumbers,
		phoneInfos: $phoneInfos,
		phoneLinks: $phoneLinks,
		faxNumbers: $faxNumbers,
		faxInfos: $faxInfos,
		responseHeight: $responseHeight,
		responseHeight_upto: $responseHeight_upto,
		responseList: $responseList,
		swapBanner: $swapBanner,
		swapBanner_after: $swapBanner_after,
		accordion: $accordion,
		stickyHeader: $stickyHeader,
		stickySection: $stickySection,
		stickyShow: $stickyShow,
		onView: $onView,
		onViewList: $onViewList,
		parallaxEffect: $parallaxEffect,
		parallaxList: $parallaxList,
		autoLink: $autoLink,
		autoLocation: ".json_encode($autoLocation, JSON_UNESCAPED_SLASHES).",
		autoLinkList: ".json_encode($autoLinkList, JSON_UNESCAPED_SLASHES).",
		accessibility: $accessibility,
		fontResize: $fontResize,
		fontResizeList: $fontResizeList,
		removeElements: $removeElements,
		removeId: $removeId,
		removeClass: $removeClass
	});
});";
$jsConfig = trim(preg_replace('/\s\s+/',' ', $jsConfig)); ?>
<script><?php echo $jsConfig; ?></script>
<?php echo compressJs('headJsFiles', $developerMode); ?>
<!-- Use this file to add any custom code needs to be add in head tag -->
<?php require_once 'configs/head-tag-common.php'; ?>
<link rel="dns-prefetch" href="https://assets.yourpractice.online" crossorigin>
<link rel="dns-prefetch" href="https://ckm.yourpractice.online" crossorigin>
<link rel="dns-prefetch" href="https://www.google-analytics.com" crossorigin>
<link rel="preload" as="font" href="<?php echo ASSETS_PATH; ?>fonts/fontello.woff2" type="font/woff2" fetchpriority="high" crossorigin>
<link rel="preload" as="font" href="<?php echo ASSETS_PATH; ?>fonts/fontello.woff" type="font/woff" fetchpriority="high" crossorigin>
<script type="speculationrules">
	{
		"prerender":[{
			"source": "document",
			"where": { "and": [{ "href_matches": "/*" }] },
			"eagerness": "moderate"
		}]
	}
</script>
<!-- Keep this below code at bottom -->
<?php if ($hideTrackingCodes == "off") {
	require_once 'configs/tracking-codes-before-closing-head-tag.php';
} else if ($hideTrackingCodes != "off") {
	echo '<meta name="robots" content="noindex, nofollow">';
} ?>
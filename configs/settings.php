<?php
/* For maintaining settings */

/* Site Language */
$siteLanguage = "en-US";

/* Website Variables */
$siteName = "";
$seoLocation = "";
$seoDoctor = "";
$reviewUrl = "";

/* Common Variables */
$frameworkVersion = '2.0';
$cmsWebsiteId = ""; // CMS website ID
$imagesFolderName = "images"; // Local images folder name
$threeDImagesFolderName = "3d-images"; // 3D images folder name
$copyRightText = "Copy right text goes here"; // Copy right text goes here
$breadCrumbHomeTitle = "Breadcrumb Home link title"; // Breadcrumb Home link title
$breadCrumbSeparator = "//"; // Breadcrumb Separator
$googleCaptchaTheme = "light"; // Goolge Captcha Theme goes here
$URLEndsWith = '/'; // Website URL ends with Ex: ".html" or "/"
$seoUrl = "" . $URLEndsWith;

/* Default SEO Variables */
$pageTitle = "";
$pageDescription = "";
$pageKeywords = "";
$ogImageplaceholder = "og-placeholder.jpg";

/* CSS Variables */
$themeOneBg = "#58c0c1";
$themeTwoBg = "#c0eae8";
$themeThreeBg = "#b3b3b3";
$themeFourBg = "#a9ece6";
$fontDark = "#000000";
$fontLight = "#ffffff";
$siteFontColor = "#555555";
$headingFont = "'Larsseit', sans-serif";
$siteFont = "'Larsseit', sans-serif";

/* YPO Education Client ID */
$multiMedia =  '';

/* Bottom/Top Scroller */
$scroller = 'true'; // Avaliable options are true/false
$scrollProgress = 'true';

/*  Mobile Menu */
$mobileMenu = 'true'; // Avaliable options are true/false
$slideMenu = 'false'; // Avaliable options are true/false
$slideType = ''; // Slide type, Avaliable options are left/right
$mobileMenuStartsFrom = '640'; // Mention the width from where mobile menu starts, ex: 480

/*  Sitemap */
$siteMap = 'true'; // Avaliable options are true/false
$siteMapUrl = '/sitemap' . $URLEndsWith; // Enter sitemap url to generate Sitemap ex: '/sitemap_url/'

/* Country Code */
$showCountryCode = 'false'; // Avaliable options are true/false
$countryCode = '["+1"]'; // Phone numbers country codes,  Enter each value in double quotes separated by comma

/* Website Phone Numbers */
$phoneNumbers = '["(xxx) xxx-xxxx"]'; // Enter each value in double quotes separated by comma
$phoneInfos  = '["Telephone Number of ' . $siteName . '"]'; // Enter each value in double quotes separated by comma
$phoneLinks = '["/contact' . $seoUrl . '"]'; // Enter each value in double quotes separated by comma

/* Website Fax Numbers */
$faxNumbers = '["(xxx) xxx-xxxx"]'; // Enter each value in double quotes separated by comma
$faxInfos = '["Fax Number of ' . $siteName . '"]'; // Enter each value in double quotes separated by comma

/* Banners Responsive height */
$responseHeight = 'false'; // Avaliable options are true/false
$responseHeight_upto = '480';
$responseList = '["#Banner"]'; // Enter each value in double quotes separated by comma

/* Swap Banners */
$swapBanner = 'false'; // Avaliable options are true/false
$swapBanner_after = '480';

/* Accordions */
$accordion = 'true'; // Avaliable options are true/false

/* Sticky */
$stickyHeader = 'false'; // Avaliable options are true/false
$stickySection = "('header')";
$stickyShow = "('')";

/* Parallax Effect */
$onView = 'false'; // Avaliable options are true/false
$onViewList = "('')"; // Enter multiple values with in single quotes separated by comma
$parallaxEffect = 'false'; // Avaliable options are true/false
$parallaxList = "('')"; // Enter multiple values with in single quotes separated by comma

/* AI AutoLink */
$autoLink = 'false'; // Avaliable options are true/false
$autoLocation = []; /* Example: ["White Plains" => "/white-plains-ny/", "New York" => "/new-york-ny/"] */
$autoLinkList = []; /* Example: ["Hip Arthritis" => "/hip-arthritis".$seoUrl,	"Hip Resurfacing" => "/hip-resurfacing".$seoUrl] */

/* Accessibliity */
$accessibility = 'true'; // Avaliable options are true/false
$fontResize = 'false'; // Avaliable options are true/false
$fontResizeList = "('#Container *, #Container h1, #Container h2, #Container h3, #Container h4, #Container p, #Container span, #Container li, #Container div, #Container strong')"; // Enter multiple values with in single quotes separated by comma
$removeElements = "('.home #Banner-Container, [class$=More] span, [class$=Appoint] span, [class$=Tabs] span, [class$=List]:not(.keysList,.expList) span, .Intra-Tabs, #Location, .conMap')"; // Enter multiple values with in single quotes separated by comma
$removeId = "('#Slider1, #Slider2, #flexisel1, #flexisel2')"; // Enter multiple values with in single quotes separated by comma
$removeClass = "('slider rslides')"; // Enter multiple values with in single quotes separated by space

/* Refrences */
/* -------------------- */
/*
- For Assets Path: <?php echo ASSETS_PATH; ?>
- For Image Path: <?php echo IMG_PATH; ?>
- For 3D Image Path: <?php echo THREE_D_IMG_PATH; ?>
- For Hide Email: <?php echo hide_email('info@ypo.com'); ?>
- For Fetch Domain: <?php echo $currentDomain; ?>
- For Fetch Current Page URL: <?php echo $pageUrl; ?>
*/
/* -------------------- */

/* JS Files Path Constant */
DEFINE('JS_PATH', $currentDirectory . "js/");

/* CSS Files Path Constant */
DEFINE('CSS_PATH', $currentDirectory . "css/");

/* Jquery Library File Path */
DEFINE('JQUERY_LIBRARY_FILE', JS_PATH . "jquery-3.7.1.min.js");

/* Include CSS File Names */
$css_files = array("fonts.css", "common.css", "menu.css", "style.css");

/* Include common js files which require in head tag for all pages except Jquery Library file */
$headJsFiles = array(
	SCRIPTS_PATH . "ie-validate.js", // Default files, don't do delete or update
	SCRIPTS_PATH . "ypo-functions.js", // Default files, don't do delete or update
	//JS_PATH."filename.js", // Example to include Js file in head tag in all pages
);

/* Include common js files which require for all pages except Jquery Library file */
$commonJsFiles = array(
	//JS_PATH."jsfilename.js", // Example to include Js file in all pages
	SCRIPTS_PATH . "common-functions.js", // Default files, don't do delete or update
	SCRIPTS_PATH . "jquery-lazy-min.js", // Default files, don't do delete or update
	SCRIPTS_PATH . "jquery-lazy-plugins-min.js", // Default files, don't do delete or update
	SCRIPTS_PATH . "html5.js", // Default files, don't do delete or update
);

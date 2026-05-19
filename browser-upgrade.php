<?php
// Common file include
require_once 'common/common.php';
// Make true if the page has CMS form
$pageHasCMSForm = 'false';
// Please include page related js files here
$pageRelatedJsFiles = array(JS_PATH . "functions.js");
// Please include page related files here
$pageRelatedCssFiles = array("inner.css", "browser.css", "accessibility.css");
// Keep h1 tag text here
$pageHeading = "Browser Upgarde Recommended";
$metaInfo = $pageHeading . " | " . $pageTitle; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once 'includes/head-tag-meta.php'; ?>
    <title><?php echo $metaInfo; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="<?php echo $pageKeywords; ?>">
    <meta property="og:title" content="<?php echo $metaInfo; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="<?php echo OG_IMAGE; ?>">
    <link rel="canonical" href="<?php echo $canonical_url; ?>">
    <?php require_once 'includes/head-tag-main.php'; ?>
</head>

<body>
    <?php if ($accessibility) {
        require_once 'includes/accessibility.php';
    } ?>
    <main id="Container">
        <?php require_once 'includes/header.php'; ?>
        <div id="Banner-Container" role="presentation">
            <div id="Banner">
                <h1><?php echo $pageHeading; ?></h1>
            </div>
        </div>
        <div id="Navigation-Container">
            <div id="Navigation"><a href="/"><?php echo $breadCrumbHomeTitle; ?></a> <?php echo $breadCrumbSeparator; ?> <?php echo $pageHeading; ?></div>
        </div>
        <div id="Content-Container" data-skip="Content">
            <div id="Content">
                <div class="tableDiv">
                    <div id="Article" class="tableCell">
                        <article class="textMain ypocms noSupport">
                            <h2>Our website no longer supports Internet Explorer 8 (IE 8) or lower.</h2>
                            <p>To continue using, please upgrade your browser to <a href="<?php echo IE_BROWSER; ?>" target="_blank">Internet Explorer 9 (IE 9) or higher</a>, or use <a href="<?php echo CHROME_BROWSER; ?>" target="_blank">Goolge Chrome</a> or <a href="<?php echo FIREFOX_BROWSER; ?>" target="_blank">Firefox</a> or <a href="<?php echo SAFARI_BROWSER; ?>" target="_blank">Safari</a> browsers.</p>
                            <p>Use the links below to upgrade your existing browser.</p>
                            <div class="browsers">
                                <ul>
                                    <li><a href="<?php echo IE_BROWSER; ?>" target="_blank" rel="nofollow"><img loading="lazy" src="<?php echo IE_BROWSER_ICON; ?>" alt="Internet Explorer" width="100" height="60" decoding="async"><span>Internet Explorer</span></a></li>
                                    <li><a href="<?php echo CHROME_BROWSER; ?>" target="_blank" rel="nofollow"><img loading="lazy" src="<?php echo CHROME_BROWSER_ICON; ?>" alt="Google Chrome" width="100" height="60" decoding="async"><span>Google Chrome</span></a></li>
                                    <li><a href="<?php echo FIREFOX_BROWSER; ?>" target="_blank" rel="nofollow"><img loading="lazy" src="<?php echo FIREFOX_BROWSER_ICON; ?>" alt="Mozilla Firefox" width="100" height="60" decoding="async"><span>Mozilla Firefox</span></a></li>
                                    <li><a href="<?php echo SAFARI_BROWSER; ?>" target="_blank" rel="nofollow"><img loading="lazy" src="<?php echo SAFARI_BROWSER_ICON; ?>" alt="Apple Safari" width="100" height="60" decoding="async"><span>Apple Safari</span></a></li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once 'includes/footer.php'; ?>
    </main>
    <?php require_once 'common/scripts-compress.php' ?>
</body>

</html>
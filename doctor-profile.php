<?php
// Common file include
require_once 'common/common.php';
// Make true if the page has CMS form
$pageHasCMSForm = 'false';
// Please include page related js files here
$pageRelatedJsFiles = array(JS_PATH . "functions.js");
// Please include Page related css files here, to add multiple style sheets keep each style sheet name in double quotes separated by comma.
$pageRelatedCssFiles = array("inner.css", "accordion.css", "profile.css", "accessibility.css");
// Keep h1 tag text here
$pageHeading = "Doctor Name";
$metaInfo = $pageHeading . " | " . $pageTitle; ?>
<!DOCTYPE html>
<html lang="<?php echo $siteLanguage; ?>">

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
            <div id="Navigation"><a href="/"><?php echo $breadCrumbHomeTitle; ?></a> <?php echo $breadCrumbSeparator; ?> <a href="/about<?php echo $seoUrl; ?>">About Us</a> <?php echo $breadCrumbSeparator; ?> <?php echo $pageHeading; ?></div>
        </div>
        <div id="Content-Container" data-skip="Content">
            <div id="Content">
                <div class="tableDiv">
                    <div id="Article" class="tableCell">
                        <article class="textMain ypocms">
                            <h2 class="drTitle drMobile"><?php echo $pageHeading; ?></h2>
                            <div class="drImg"><img src="" alt="" loading="lazy" decoding="async"></div>
                            <h2 class="drTitle drDesk"><?php echo $pageHeading; ?></h2>
                            <p>Coming soon</p>
                            <div class="accordion">
                                <div class="accordTitle"><a href="javascript:void(0);">Heading</a></div>
                                <div class="accordContent">Paragraph Text Goes here</div>
                                <div class="accordTitle"><a href="javascript:void(0);">Heading</a></div>
                                <div class="accordContent">Paragraph Text Goes here</div>
                            </div>
                            <p class="hr"></p>
                            <div class="relatedTabs">
                                <h4>Related Links</h4>
                                <ul>
                                    <li><a href="/online-appointment<?php echo $seoUrl; ?>">Request An Appointment</a></li>
                                    <li><a href="<?php echo $reviewUrl; ?>">Patient Testimonials</a></li>
                                    <li><a href="/patient-education-videos<?php echo $seoUrl; ?>">Patient Education Videos</a></li>
                                    <li><a href="/services<?php echo $seoUrl; ?>">Services</a></li>
                                    <li><a href="/contact<?php echo $seoUrl; ?>">Practice Locations</a></li>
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
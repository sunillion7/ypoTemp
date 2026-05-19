<?php
// Common file include
require_once 'common/common.php';
// Make true if the page has CMS form
$pageHasCMSForm = 'false';
// Please include page related js files here
$pageRelatedJsFiles = array(JS_PATH . "functions.js");
// Please include Page related css files here, to add multiple style sheets keep each style sheet name in double quotes separated by comma.
$pageRelatedCssFiles = array("inner.css", "accessibility.css");
// Keep h1 tag text here
$pageHeading = "Patient Education Videos";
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
            <div id="Navigation"><a href="/"><?php echo $breadCrumbHomeTitle; ?></a> <?php echo $breadCrumbSeparator; ?> <a href="/patient-info<?php echo $seoUrl; ?>">Patient Info</a> <?php echo $breadCrumbSeparator; ?> <?php echo $pageHeading; ?></div>
        </div>
        <div id="Content-Container" data-skip="Content">
            <div id="Content">
                <div class="tableDiv">
                    <div id="Article" class="tableCell">
                        <article class="textMain ypocms">
                            <h2 class="noDisplay"><?php echo $pageHeading; ?></h2>
                            <p>Explore this section for resources on patient education animations.</p>
                            <p>Welcome to our patient education video library! Our video animations provide information about various medical conditions including anatomy, symptoms, and treatment procedures in presentations that are simple and easy for patients to understand. We are happy to discuss your condition and treatment options in greater detail and answer any questions you may have. Please call our office at <span class="tel1 textMainBold"></span> to make an appointment.</p>
                            <p>Click on the desired multimedia patient education videos to learn more on various conditions and surgical management.</p>
                            <div class="multiBorder">
                                <iframe src="" title="Patient Education Videos" id="ypoedu-container" name="ypoedu-container" loading="lazy" aria-hidden="false" tabindex="0"></iframe>
                            </div>
                            <p><span class="textMainBold">Disclaimer:</span> All information presented on this page is intended for informational purposes only and not for the purpose of rendering medical advice. The information contained herein is not intended to provide medical advice, diagnose, treat, cure or prevent any disease.</p>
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
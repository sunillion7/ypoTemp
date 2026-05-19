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
$pageHeading = "Privacy";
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
            <div id="Navigation"><a href="/"><?php echo $breadCrumbHomeTitle; ?></a> <?php echo $breadCrumbSeparator; ?> <?php echo $pageHeading; ?></div>
        </div>
        <div id="Content-Container" data-skip="Content">
            <div id="Content">
                <div class="tableDiv">
                    <div id="Article" class="tableCell">
                        <article class="textMain ypocms">
                            <h2 class="noDisplay"><?php echo $pageHeading; ?></h2>
                            <h3><?php echo $copyRightText; ?></h3>
                            <?php require_once 'YPOApi/YPOApi.php';
                            $params = new stdClass();
                            $params->specialty_id = '6943';
                            $obj = new YPOApi();
                            $content = $obj->content($params);
                            $doctor_practice_location = "<b>" . $copyRightText . "</b>";
                            $content = str_replace("<p><p>", '<p>', $content);
                            $content = str_replace("</p></p>", '</p>', $content);
                            $content = str_replace("<h1>Privacy Policy</h1>", '', $content);
                            $content = str_replace("<h2>Google Analytics - Cookies</h2>", "<h3>Google Analytics - Cookies</h3>", $content);
                            $content = str_replace("[Doctor Name, Practice Name, Location]", $doctor_practice_location, $content);
                            echo $content; ?>
                            <!-- Start cookies popup code -->
                            <div class="relatedTabs"><ul><li><a href="javascript:void(0);" id="load-ypo-cc-manager">Update Cookies Consent</a></li></ul></div>
                            <!-- End cookies popup code -->
                        </article>
                    </div>
                    <?php require_once 'includes/sidebar.php'; ?>
                </div>
            </div>
        </div>
        <?php require_once 'includes/footer.php'; ?>
    </main>
    <?php require_once 'common/scripts-compress.php' ?>
</body>

</html>
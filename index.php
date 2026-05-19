<?php
// Common file include
include 'common/common.php';
// Make true if the page has CMS form
$pageHasCMSForm = 'false';
// Please include page related js files here
$pageRelatedJsFiles = array(JS_PATH."responsiveslides.js",JS_PATH."functions.js");
// Please include Page related css files here, to add multiple style sheets keep each style sheet name in double quotes separated by comma.
$pageRelatedCssFiles = array("home.css", "accessibility.css");
// Keep h1 tag text here
$pageHeading = $siteName;
$metaInfo = $pageHeading . " | " . $pageTitle; ?>
<!DOCTYPE html>
<html lang="<?php echo $siteLanguage; ?>">

<head>
    <?php include 'includes/head-tag-meta.php'; ?>
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="<?php echo $pageKeywords; ?>">
    <meta property="og:title" content="<?php echo $metaInfo; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="<?php echo OG_IMAGE; ?>">
    <link rel="canonical" href="<?php echo $canonical_url; ?>">
    <?php include 'includes/head-tag-main.php'; ?>
    <link rel="preload" as="image" href="<?php echo ASSETS_PATH; ?>banner1-bg.webp" fetchpriority="high">
</head>

<body>
    <?php if ($accessibility) {
        include 'includes/accessibility.php';
    } ?>
    <main id="Container" class="home">
        <?php include 'includes/header.php'; ?>
        <div id="Banner-Container" role="presentation">
            <div id="Banner">
                <ul id="Slider1" class="rslides">
                    <li class="slider banner1 visible">
                        <div class="theme-L"></div>
                        <div class="theme-R"></div>
                        <div class="bannerDiv">
                            <div class="bannerHead">Banner 1<span>Goes Here</span></div>
                            <div class="bannerText">
                                <p>Coming soon</p>
                            </div>
                            <div class="bannerMore"><a href="">Learn More</a></div>
                        </div>
                    </li>
                    <li class="slider lazyBackground banner2" data-bg="<?php echo IMG_PATH; ?>banner2-bg.webp">
                        <div class="theme-L"></div>
                        <div class="theme-R"></div>
                        <div class="bannerDiv">
                            <div class="bannerHead">Banner 2<span>Goes Here</span></div>
                            <div class="bannerText">
                                <p>Coming soon</p>
                            </div>
                            <div class="bannerMore"><a href="">Learn More</a></div>
                        </div>
                    </li>
                </ul>
                <div class="bannerTabs">
                    <ul>
                        <li><a href="javascript:void(0);"><span>01</span></a></li>
                        <li><a href="javascript:void(0);"><span>02</span></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <section class="lazy" style="height: 2000px;"></section>
        <?php include 'includes/footer.php'; ?>
    </main>
    <?php include 'common/scripts-compress.php' ?>
</body>

</html>
<?php
// Common file include
require_once 'common/common.php';
// Make true if the page has CMS form
$pageHasCMSForm = 'false';
// Please include page related js files here
$pageRelatedJsFiles = array(JS_PATH . "easy-responsive-tabs.js", JS_PATH . "functions.js");
// Please include Page related css files here, to add multiple style sheets keep each style sheet name in double quotes separated by comma.
$pageRelatedCssFiles = array("inner.css", "easy-responsive-tabs.css", "testimonial.css", "accessibility.css");
// Keep h1 tag text here
$pageHeading = "{title}";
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
            <div id="Navigation"><a href="/"><?php echo $breadCrumbHomeTitle; ?></a> <?php echo $breadCrumbSeparator; ?> {breadcrumb}</div>
        </div>
        <div id="Content-Container" data-skip="Content">
            <div id="Content">
                <div class="tableDiv">
                    <div id="Article" class="tableCell">
                        <article class="textMain ypocms">
                            <h2 class="noDisplay"><?php echo $pageHeading; ?></h2>
                            <div class="write-review"><a href="#review" data-icon="&#xf27b;">Submit Testimonials</a></div>
                            <div class="clearFloat"></div>
                            <div class="revMain">
                                <div id="HorizontalTab" class="responsiveTabs">
                                    <ul class="resp-tabs-list docTab">
                                        <li id="docTab_tab_item-0"><a href="javascript:void(0);">Website Reviews</a></li>
                                        <li id="docTab_tab_item-1"><a href="javascript:void(0);">Other Reviews</a></li>
                                    </ul>
                                    <div class="resp-tabs-container docTab">
                                        <div>
                                            <div class="reviewList">{content}</div>
                                        </div>
                                        <div>
                                            <div class="reviewList">
                                                <p>Coming soon</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="hr"></p>
                            <h2 id="review">Write a review</h2>
                            <p>If you're interested in submitting a testimonial for <a href="/doctor-name<?php echo $seoUrl; ?>"><?php echo $drName; ?></a>, please use the form below to do so.</p> //TODO: Need to update a Link
                            <p>Thanks!</p>
                            <p class="PDFtext">Fields marked (<span class="mandatory">*</span>) are required</p>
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
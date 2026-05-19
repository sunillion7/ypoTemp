<?php
// Common file include
include 'common/common.php';
// Make true if the page has CMS form
$pageHasCMSForm = 'false';
// Please include page related js files here
$pageRelatedJsFiles = array(JS_PATH . "functions.js");
// Please include Page related css files here, to add multiple style sheets keep each style sheet name in double quotes separated by comma.
$pageRelatedCssFiles = array("inner.css", "accessibility.css");
// Keep h1 tag text here
$pageHeading = "Online Appointment";
$metaInfo = $pageHeading . " | " . $pageTitle; ?>
<!DOCTYPE html>
<html lang="<?php echo $siteLanguage; ?>">

<head>
    <?php include 'includes/head-tag-meta.php'; ?>
    <title><?php echo $metaInfo; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="<?php echo $pageKeywords; ?>">
    <meta property="og:title" content="<?php echo $metaInfo; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="<?php echo OG_IMAGE; ?>">
    <link rel="canonical" href="<?php echo $canonical_url; ?>">
    <?php include 'includes/head-tag-main.php'; ?>
</head>

<body>
    <?php if ($accessibility) {
        include 'includes/accessibility.php';
    } ?>
    <main id="Container">
        <?php include 'includes/header.php'; ?>
        <div id="Banner-Container" role="presentation">
            <div id="Banner">
                <h1><?php echo $pageHeading; ?></h1>
            </div>
        </div>
        <div id="Navigation-Container">
            <div id="Navigation"><a href="/"><?php echo $breadCrumbHomeTitle; ?></a> <?php echo $breadCrumbSeparator; ?> <a href="/contact<?php echo $seoUrl; ?>">Contact Us</a> <?php echo $breadCrumbSeparator; ?> <?php echo $pageHeading; ?></div>
        </div>
        <div id="Content-Container" data-skip="Content">
            <div id="Content">
                <div class="tableDiv">
                    <div id="Article" class="tableCell">
                        <article class="textMain ypocms">
                            <h2 class="noDisplay"><?php echo $pageHeading; ?></h2>
                            <p>To request an appointment, please enter the information and press the "Submit" button when you are through.</p>
                            <p class="PDFtext">(<span class="mandatory">*</span>) Your name and phone number or emails are required fields, so that we can contact you to confirm your appointment</p>
                        </article>
                    </div>
                    <?php include 'includes/sidebar.php'; ?>
                </div>
            </div>
        </div>
        <?php include 'includes/footer.php'; ?>
    </main>
    <?php include 'common/scripts-compress.php' ?>
</body>

</html>
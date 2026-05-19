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
$pageHeading = "First Visit Guide";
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
                            <div class="relatedTabs">
                                <ul>
                                    <li><a href="/contact<?php echo $seoUrl; ?>">Contact Us</a></li>
                                    <li><a href="/online-appointment<?php echo $seoUrl; ?>">Request an Appointment</a></li>
                                </ul>
                            </div>
                            <p>When you come for your appointment, please bring the following</p>
                            <ul>
                                <li>Driver&rsquo;s License or a valid ID</li>
                                <li>Insurance information</li>
                                <li>Referral Letter (if required)</li>
                                <li>Reports, X-rays, MRIs, CT scans, etc. and any other relevant information</li>
                                <li>List of medications (if any)</li>
                            </ul>
                            <p class="hTag4">To cancel an appointment,</p>
                            <p>Telephone the office during business hours and allow at least 1 days' notice so that we can offer your appointment time to patients on our waiting list.</p>
                            <p>We recognize that your time is valuable, and we make every effort to run on time. Occasionally emergencies or patients require a little more time, and these cause scheduling delays beyond our control. We apologize if we keep you waiting.</p>
                            <div class="relatedTabs">
                                <p class="hr"></p>
                                <p class="hTag4">Related Links</p>
                                <ul>
                                    <li><a href="/patient-forms<?php echo $seoUrl; ?>">Patient Forms</a></li>
                                    <li><a href="/post-op-instructions<?php echo $seoUrl; ?>">Post-Op Instructions</a></li>
                                    <li><a href="/insurance-info<?php echo $seoUrl; ?>">Insurance Info</a></li>
                                    <li><a href="/online-appointment<?php echo $seoUrl; ?>">Request An Appointment</a></li>
                                    <li><a href="/contact<?php echo $seoUrl; ?>">Practice Locations</a></li>
                                </ul>
                            </div>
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
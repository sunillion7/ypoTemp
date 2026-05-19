<?php
// Common file include
require_once 'common/common.php';
// Make true if the page has CMS form
$pageHasCMSForm = 'false';
// Please include page related js files here
$pageRelatedJsFiles = array(JS_PATH . "easy-responsive-tabs.js", JS_PATH . "functions.js");
// Please include Page related css files here, to add multiple style sheets keep each style sheet name in double quotes separated by comma.
$pageRelatedCssFiles = array("inner.css", "easy-responsive-tabs.css", "contact.css", "accessibility.css");
// Keep h1 tag text here
$pageHeading = "Contact Us";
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
                            <h2 class="docTitle">Doctor Name <span class="docSpec">Coming soon</span> <span class="docOrg">Coming soon</span></h2>
                            <p>For all appointments and inquiries, please call <span class="tel1 textMainBold"></span> or <a href="/online-appointment<?php echo $seoUrl; ?>">click here</a> to request an appointment online.</p>
                            <p class="textMainBold">We are happy to hear from you. Please contact us using the information below:</p>
                            <?php require_once 'includes/contact.php'; ?>
                            <div class="contDetails">
                                <ul>
                                    <li class="conPhone"><span class="textMainBold">Phone:</span> <span class="tel1"></span></li>
                                    <li class="conFax"><span class="textMainBold">Fax:</span> <span class="fax1"></span></li>
                                </ul>
                            </div>
                            <p class="hr"></p>
                            <h3>First Visit Guide</h3>
                            <p class="textMainBold">Please arrive 10-15 minutes early for your appointment for registration and to fill in a health questionnaire.</p>
                            <p>When you come for your appointment, please bring the following:</p>
                            <ul>
                                <li>Driver&rsquo;s License or a valid ID</li>
                                <li>Insurance information</li>
                                <li>Referral Letter (if required)</li>
                                <li>Reports, X-rays, MRIs, CT scans, etc. and any other relevant information</li>
                                <li>List of medications (if any)</li>
                            </ul>
                            <h4>If you need to cancel an appointment</h4>
                            <p>Telephone the office during business hours and allow at least 1 days&rsquo; notice so that we can offer your appointment time to patients on our waiting list.</p>
                            <p>We recognize that your time is valuable, and we make every effort to run on time. Occasionally, emergencies or patients require a little more time, and these cause scheduling delays beyond our control. We apologize if we keep you waiting.</p>
                            <p class="hr"></p>
                            <h3 class="img-c" data-icon="&#xe800;"> Email us anytime</h3>
                            <p class="PDFtext img-c">Fields marked (<span class="mandatory">*</span>) are required</p>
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
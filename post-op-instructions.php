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
$pageHeading = "Post Op Instructions";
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
                            <p>Your doctor will give you specific postoperative instructions depending on your type of surgery. Here are some of the basic general instructions you need to follow after any surgery:</p>
                            <ul>
                                <li>Take pain-relieving and other medications as advised. Pain-relieving medication should be taken with food. After the first 48 hours of surgery, take the pain medication only when needed.</li>
                                <li>Do not drink alcohol, drive a vehicle, operate any machinery, or sign a legal document for the first 24 hours after the surgery as the effects of the sedative and/or the anesthesia administered during the surgery may last for the first 24 hours of the surgery.</li>
                                <li>Use ice packs to control swelling. However, make sure that the ice bag does not leak into the dressing. Ice packs can be used liberally for the first 48 hours and even later if required.</li>
                                <li>Follow the specific restriction of activity, as advised. Remember that it is easier to prevent developing pain rather than managing it once it has already developed. Rest for a few days after the surgery and keep the operated extremity elevated, above the level of your heart, to control swelling.</li>
                                <li>Keep the dressing clean and dry to promote wound healing.</li>
                                <li>Try to begin physical therapy a day or two after the surgery. Exercises in the first week are usually aimed at regaining joint motion. Strengthening exercises are initiated later. Regular exercises are critical for a successful outcome. </li>
                                <li>Eat a healthy diet and drink plenty of non-alcoholic and non-caffeinated drinks.</li>
                                <li>Schedule your follow-up appointment with your doctor as advised.</li>
                            </ul>
                            <p class="textMainBold">Please consult your doctor immediately if you experience any of the following symptoms:</p>
                            <ul>
                                <li>Increased drainage from the incision</li>
                                <li>Increased redness around the operated area</li>
                                <li>Increased swelling that does not decrease with ice and elevation</li>
                                <li>Foul odor</li>
                                <li>Fever greater than 101&deg;F</li>
                                <li>Coldness, numbness, or blanched white or bluish color of the fingers or toes</li>
                                <li>Sudden calf pain or shortness of breath</li>
                                <li>Chest pain</li>
                            </ul>
                            <div class="relatedTabs">
                                <p class="hr"></p>
                                <p class="hTag4">Related Links</p>
                                <ul>
                                    <li><a href="/first-visit-guide<?php echo $seoUrl; ?>">First Visit Guide</a></li>
                                    <li><a href="/patient-forms<?php echo $seoUrl; ?>">Patient Forms</a></li>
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
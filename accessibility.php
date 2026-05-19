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
$pageHeading = "Accessibility";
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
                            <h3>Accessibility - Guides And Resources to access the website</h3>
                            <h4>Accessibility Features</h4>
                            <p class="textMainBold">Several ways to navigate the website</p>
                            <ul>
                                <li>Using keyboard shortcuts.</li>
                                <li>Keyboard-Only Navigation - Using the Tab button, navigate until you have reached the link below. (You can use Shift+Tab to navigate back one step).</li>
                                <li>Using <a href="<?php echo $siteMapUrl; ?>">Sitemap</a></li>
                            </ul>
                            <p class="textMainBold">Skip to Content Navigation</p>
                            <p>A Skip to content link is located at the top left hand corner, along with other accessibility features, to enable those using screen readers or text browsers to skip the navigation features and jump directly to the main content.</p>
                            <p class="textMainBold">Text Size</p>
                            <p>Besides adjusting the zoom feature of your preferred browser, people can also take advantage of the three-text size (small, medium, and large) links on the accessibility section located on the top right hand corner of the page.</p>
                            <p class="textMainBold">Color Contrast Theme</p>
                            <p>There is an option for people with vision disabilities where one can adjust the color theme. There is the normal color theme and the inverted color theme.</p>
                            <h4>Access Keys</h4>
                            <p>Access Keys which are assigned to some main links are as follows:</p>
                            <p>Alt+Shift+access key | Alt+access key | Example: Alt+Shift+H</p>
                            <div class="accessKeys"></div>
                            <h4>How can you view the slides?</h4>
                            <ul class="accessImages">
                                <li>Slides in website can be viewed by using controls, where you can click play button " <span data-icon="&#xe815;"></span> " and watch slideshow.</li>
                                <li>Click pause button " <span data-icon="&#xe814;"></span> " whenever you want to stop slideshow.</li>
                                <li>You can view previous slides and next slides by clicking previous button " <span data-icon="&#xe80e;"></span> " and next button " <span data-icon="&#xe810;"></span> "</li>
                                <li>The above process is same for reading "Patient Testimonials" which is in Home page.</li>
                            </ul>
                            <h4>What browser is this site best viewed in?</h4>
                            <p>This website is compatible with the Mozilla Firefox, Google Chrome and latest versions of Microsoft Internet Explorer.</p>
                            <h4>Assistive Technology: Screen Readers</h4>
                            <ul>
                                <li>Screen Access For All (SAFA) - Free - <a href="https://safa-reader.software.informer.com/download/" target="_blank" rel="nofollow">https://safa-reader.software.informer.com/download/</a></li>
                                <li>Non Visual Desktop Access (NVDA) - <a href="https://www.nvda-project.org/" target="_blank" rel="nofollow">https://www.nvda-project.org/</a></li>
                                <li>System Access To Go - Free - <a href="https://www.satogo.com/" target="_blank" rel="nofollow">https://www.satogo.com/</a></li>
                                <li>Thunder - Free - <a href="https://www.screenreader.net/" target="_blank" rel="nofollow">https://www.screenreader.net/</a></li>
                                <li>JAWS - Commercial - <a href="https://www.freedomscientific.com/Downloads/JAWS" target="_blank" rel="nofollow">https://www.freedomscientific.com/Downloads/JAWS</a></li>
                                <li>Supernova - Commercial - <a href="https://www.yourdolphin.co.uk/productdetail.asp?id=1" target="_blank" rel="nofollow">https://www.yourdolphin.co.uk/productdetail.asp?id=1</a></li>
                                <li>Window-Eyes - Commercial - <a href="https://www.gwmicro.com/Window-Eyes/" target="_blank" rel="nofollow">https://www.gwmicro.com/Window-Eyes/</a></li>
                            </ul>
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
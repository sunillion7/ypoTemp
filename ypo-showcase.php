<?php
// Common file include
require_once 'common/common.php';
// Make true if the page has CMS form
$pageHasCMSForm = 'false';
// Please include page related js files here
$pageRelatedJsFiles = array(JS_PATH . "functions.js");
// Please include Page related css files here, to add multiple style sheets keep each style sheet name in double quotes separated by comma.
$pageRelatedCssFiles = array("inner.css", "ypo-showcase.css", "accessibility.css");
// Keep h1 tag text here
$pageHeading = "YPO Showcase";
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
            <div id="Navigation"><a href="/"><?php echo $breadCrumbHomeTitle; ?></a> <?php echo $breadCrumbSeparator; ?> <a href="/patient-info<?php echo $seoUrl; ?>">Patient Info</a> <?php echo $breadCrumbSeparator; ?> <a href="/useful-links<?php echo $URLEndsWith; ?>">Useful Links</a> <?php echo $breadCrumbSeparator; ?> <?php echo $pageHeading; ?></div>
        </div>
        <div id="Content-Container" data-skip="Content">
            <div id="Content">
                <div class="tableDiv">
                    <div id="Article" class="tableCell">
                        <article class="textMain ypocms">
                            <?php $host = $_SERVER['HTTP_HOST'];
                            $website_string = $host;
                            $xmldoc = simplexml_load_file("https://www.yourpracticeonline.com.au/showcase/showcase.xml");
                            if ($xmldoc->showcase) {
                                $i = 0;
                                foreach ($xmldoc->showcase as $item) {
                                    $client = $item->item;
                                    $showcase[$i]['title'] = (string) $client->title;
                                    $showcase[$i]['link'] = (string) $client->link;
                                    $showcase[$i]['description'] = (string) $client->description;
                                    $showcase[$i]['image'] = (string) $client->image;
                                    $showcase[$i]['pubDate'] = (string) $client->pubDate;
                                    $showcase[$i]['category'] = (string) $client->category;
                                    $showcase[$i]['order'] = (string) $client->order;
                                    $showcase[$i]['type'] = (string) $client->type;
                                    $i++;
                                }
                            }
                            $showcase = array();
                            function seoShuffle($items, $string) {
                                mt_srand(strlen($string));
                                for ($i = count($items) - 1; $i > 0; $i--) {
                                    $j = @mt_rand(0, $i);
                                    $tmp = $items[$i];
                                    $items[$i] = $items[$j];
                                    $items[$j] = $tmp;
                                }
                            }
                            seoShuffle($showcase, $website_string); ?>
                            <h2>Most recent website developments</h2>
                            <div class="showcase">
                                <?php for ($s = 0; $s < count($showcase); $s++) {
                                    $link = $showcase[$s]['link'];
                                    $title = $showcase[$s]['title'];
                                    $description = $showcase[$s]['description'];
                                    $image = $showcase[$s]['image'];
                                    $pubDate = $showcase[$s]['pubDate'];
                                    $category = $showcase[$s]['category'];
                                    $order = $showcase[$s]['order'];
                                    $type = $showcase[$s]['type'];
                                    if ($s % 2 == 0) { ?>
                                        <div class="ypoMain ypo-l">
                                            <div class="ypoImg"><a href="<?php echo $link; ?>" target="_blank"><img src="<?php echo $image; ?>" loading="lazy" alt="<?php echo $title; ?>" width="200" height="185" decoding="async"></a></div>
                                            <div class="ypoDiv">
                                                <h4><a href="<?php echo $link; ?>" target="_blank" class="sho-header"><?php echo $title; ?></a></h4>
                                                <p><?php echo $description; ?></p>
                                                <p><a href="<?php echo $link; ?>" target="_blank" class="bodytext-link"><?php echo $link; ?></a></p>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div class="ypoMain ypo-r">
                                            <div class="ypoImg"><a href="<?php echo $link; ?>" target="_blank"><img src="<?php echo $image; ?>" loading="lazy" alt="<?php echo $title; ?>" width="200" height="185" decoding="async"></a></div>
                                            <div class="ypoDiv">
                                                <h4><a href="<?php echo $link; ?>" target="_blank" class="sho-header"><?php echo $title; ?></a></h4>
                                                <p><?php echo $description; ?></p>
                                                <p><a href="<?php echo $link; ?>" target="_blank" class="bodytext-link"><?php echo $link; ?></a></p>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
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
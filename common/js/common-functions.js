jQuery(function ($) {
    const lazyElements = document.querySelectorAll(".lazy");
    const lazyBackgrounds = document.querySelectorAll(".lazyBackground");
    const lazyVideos = document.querySelectorAll("video.lazyVideo");

    if (!("IntersectionObserver" in window)) {
        if ($.fn.lazy) {
            $(".lazy").lazy();
        } else {
            loadElements(lazyElements);
        }
        loadBackgrounds(lazyBackgrounds);
        loadVideos(lazyVideos);
        return;
    }

    /* ---------- Standard Elements (Images, Iframes) ---------- */
    const lazyObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            if (el.dataset.src) el.src = el.dataset.src;
            if (el.dataset.srcset) el.srcset = el.dataset.srcset;
            el.classList.remove("lazy");
            observer.unobserve(el);
        });
    }, { rootMargin: "300px 0px", threshold: 0 });

    /* ---------- BackgroundImages ---------- */
    const lazyBackgroundObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const bg = el.dataset.bg;
            if (bg) {
                el.style.backgroundImage = `url("${bg}")`;
            }
            el.classList.add("visible");
            observer.unobserve(el);
        });
    }, { rootMargin: "200px 0px", threshold: 0.25 });
    /* ---------- Videos ---------- */
    const lazyVideoObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const video = entry.target;
            if (video.dataset.loaded) return;

            video.dataset.loaded = "true";

            const sources = [
                { src: video.dataset.webm, type: "video/webm" },
                { src: video.dataset.mp4, type: "video/mp4" }
            ];

            sources.forEach(item => {
                if (!item.src) return;
                const source = document.createElement("source");
                source.src = item.src;
                source.type = item.type;
                video.appendChild(source);
            });

            video.load();

            if (video.hasAttribute("autoplay")) {
                video.play().catch(() => { });
            }

            video.classList.remove("lazyVideo");
            observer.unobserve(video);
        });
    }, { rootMargin: "200px 0px", threshold: 0.25 });

    lazyElements.forEach(el => lazyObserver.observe(el));
    lazyBackgrounds.forEach(el => lazyBackgroundObserver.observe(el));
    lazyVideos.forEach(el => lazyVideoObserver.observe(el));

    /* ---------- Helpers ---------- */
    function loadElements(elements) {
        elements.forEach(el => {
            if (el.dataset.src) el.src = el.dataset.src;
            if (el.dataset.srcset) el.srcset = el.dataset.srcset;
            el.classList.remove("lazy");
        });
    }
    function loadBackgrounds(elements) {
        elements.forEach(el => {
            const bg = el.dataset.bg;
            if (bg) {
                el.style.backgroundImage = `url("${bg}")`;
            }
            el.classList.add("visible");
        });
    }
    function loadVideos(elements) {
        elements.forEach(video => {
            if (video.dataset.loaded) return;
            video.dataset.loaded = "true";
            const sources = [
                { src: video.dataset.webm, type: "video/webm" },
                { src: video.dataset.mp4, type: "video/mp4" }
            ];
            sources.forEach(item => {
                if (!item.src) return;
                const source = document.createElement("source");
                source.src = item.src;
                source.type = item.type;
                video.appendChild(source);
            });
            video.load();
            if (video.hasAttribute("autoplay")) {
                video.play().catch(() => { });
            }
            video.classList.remove("lazyVideo");
        });
    }
});

/* Forming ADA Access Keys Functions */
/* Collect shortcuts from all <a> IDs ending with -lnk */
const linkShortcuts = {};
$('a[id$="-lnk"]').each(function () {
    const $link = $(this);
    const key = $link.attr('data-accesskey'); /* e.g. "s" or "h" */
    if (key) {
        linkShortcuts[key.toLowerCase()] = this; /* store the actual DOM element */
    }
});
/* One global keydown listener */
document.addEventListener('keydown', function (event) {
    if (event.altKey) {
        const pressedKey = event.key.toLowerCase();
        const link = linkShortcuts[pressedKey];
        if (link) {
            event.preventDefault();
            /* navigate safely to its href */
            window.location.href = link.href;
            /* or use link.click(); if you prefer */
        }
    }
});
/* Forming ADA Access Keys Functions */
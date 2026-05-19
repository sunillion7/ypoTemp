if (window.location.pathname !== '/admin') {
    var s = document.createElement('script');
    s.async = true;
    s.src = "https://www.googletagmanager.com/gtag/js?id=G-";
    s.crossOrigin = "anonymous";
    document.head.appendChild(s);
}
/* Load GA4 */
window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }
// Initialize GA4
gtag('js', new Date());
gtag('config', 'G-'); // replace with your GA4 Measurement ID

(function (w, d, s, l, i) {
    w[l] = w[l] || [];
    w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
    var f = d.getElementsByTagName(s)[0], j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
    j.async = true;
    j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
    j.crossOrigin = "anonymous";
    f.parentNode.insertBefore(j, f);
})(window, document, 'script', 'dataLayer', 'GTM-'); // replace with your GTM ID
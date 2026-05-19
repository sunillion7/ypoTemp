$(document).ready(function () {
	if (!$("#Sidebar").length) {
		$('#Container').addClass('noSidebar');
	}
	/* ----- Banner JS ----- */
	if($("#Slider1").length) {
		$("#Slider1").responsiveSlides({
			auto: true,
			pause: true,
			speed: 1000,
			timeout: 6000,
			namespace: 'Banner',
			manualControls: '.bannerTabs'
		});
	}
});

window.addEventListener('DOMContentLoaded', function loadFunctionJs() {
	if ($("#Slider2").length) {
		$("#Slider2").responsiveSlides({
			auto: true,
			pause: true,
			speed: 1000,
			timeout: 6000,
			namespace: 'Review',
			manualControls: '.Intra-Tabs'
		});
	}
	/* ----- Scroll JS ----- */
	if($("#flexisel1").length) {
		$("#flexisel1").flexisel({
			visibleItems: 5
			,itemsToScroll: 1
			,animationSpeed: 1500
			,infinite: true
			,navigationTargetSelector: null
			,autoPlay: {
				enable: true
				,interval: 5000
				,pauseOnHover: true
			}
			,responsiveBreakpoints: {
				portrait: {
					changePoint: 480
					,visibleItems: 1
					,itemsToScroll: 1
				}
				,landscape: {
					changePoint: 640
					,visibleItems: 2
					,itemsToScroll: 1
				}
				,phablet: {
					changePoint: 780
					,visibleItems: 3
					,itemsToScroll: 1
				}
				,tablet: {
					changePoint: 840
					,visibleItems: 4
					,itemsToScroll: 1
				}
			}
		});
	}
    window.addEventListener('scroll', loadFunctionJs);
    window.removeEventListener('scroll', loadFunctionJs);
});
if ($("#HorizontalTab").length) {
	$('#HorizontalTab').easyResponsiveTabs({
		tabidentify: 'docTab'
	});
}
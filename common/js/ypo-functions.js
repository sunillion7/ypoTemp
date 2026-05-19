(function ($, window) {
	$.fn.ypoPlugin = function (options) {
		var settings = $.extend({
			themeOneBg: "",
			themeTwoBg: "",
			multiMedia: "",
			scroller: false,
			scrollProgress: false,
			mobileMenu: false,
			slideMenu: false,
			slideType: "",
			mobileMenuStartsFrom: "",
			siteMap: false,
			siteMapUrl: "",
			countryCode: [],
			showCountryCode: false,
			phoneNumbers: [],
			phoneInfos: [],
			phoneLinks: [],
			faxNumbers: [],
			faxInfos: [],
			responseHeight: false,
			responseHeight_upto: "",
			responseList: [],
			swapBanner: false,
			swapBanner_after: "",
			accordion: false,
			stickyHeader: false,
			stickySection: [],
			stickyShow: [],
			onView: false,
			onViewList: [],
			parallaxEffect: false,
			parallaxList: "",
			autoLink: false,
			autoLocation: [],
			autoLinkList: [],
			accessibility: false,
			fontResize: false,
			fontResizeList: [],
			removeElements: [],
			removeId: [],
			removeChildId: [],
			removeClass: [],
			removeChildClass: [],
			removeAttrClass: [],
			removeAttrStyle: [],
			disableMobileLink: []
		}, options);
		return this.each(function () {
			const themeOneBg = settings.themeOneBg;
			const multiMedia = settings.multiMedia;
			const scroller = settings.scroller;
			const scrollProgress = settings.scrollProgress;
			const mobileMenu = settings.mobileMenu;
			const slideMenu = settings.slideMenu;
			const slideType = settings.slideType;
			const mobileMenuStartsFrom = settings.mobileMenuStartsFrom;
			const siteMap = settings.siteMap;
			const siteMapUrl = settings.siteMapUrl;
			const countryCode = settings.countryCode;
			const showCountryCode = settings.showCountryCode;
			const phoneNumbers = settings.phoneNumbers;
			const phoneInfos = settings.phoneInfos;
			const phoneLinks = settings.phoneLinks;
			const phoneNumbers_length = phoneNumbers.length;
			const countryCode_length = countryCode.length;
			const phoneInfos_length = phoneInfos.length;
			const phoneLinks_length = phoneLinks.length;
			const faxNumbers = settings.faxNumbers;
			const faxNumbers_length = faxNumbers.length;
			const faxInfos = settings.faxInfos;
			const faxInfos_length = faxInfos.length;
			const responseHeight = settings.responseHeight;
			const responseHeight_upto = settings.responseHeight_upto;
			const responseList = settings.responseList;
			const responseList_length = responseList.length;
			const swapBanner = settings.swapBanner;
			const swapBanner_after = settings.swapBanner_after;
			const accordion = settings.accordion;
			const stickyHeader = settings.stickyHeader;
			const stickySection = settings.stickySection;
			const stickyShow = settings.stickyShow;
			const onView = settings.onView;
			const onViewList = settings.onViewList;
			const parallaxEffect = settings.parallaxEffect;
			const parallaxList = settings.parallaxList;
			const host = window.location.origin;
			const url = window.location.href;
			const urlId = url.split("#").pop();
			const autoLink = settings.autoLink;
			const autoLinkList = settings.autoLinkList;
			const autoLocation = settings.autoLocation;
			const accessibility = settings.accessibility;
			const removeElements = settings.removeElements;
			const removeId = settings.removeId;
			const removeChildId = settings.removeChildId;
			const removeClass = settings.removeClass;
			const removeChildClass = settings.removeChildClass;
			const removeAttrClass = settings.removeAttrClass;
			const removeAttrStyle = settings.removeAttrStyle;
			const disableMobileLink = settings.disableMobileLink;
			const fontResize = settings.fontResize;
			const fontResizeList = settings.fontResizeList;
			const $win = $(window);
			const $doc = $(document);
			let i, j, dfw_mode, dfw_font, msg, skipId;
			const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
			let pCount = 1, fCount = 1;
			let stickyHeight, navbarHeight, stickyAnchor;
			if (accessibility) {
				var checkMode = getCookie("dfw_website");
				if (checkMode == "" || checkMode == "undefined") {
					setCookie("dfw_website", "accessible_off");
				}
				var dfw = getCookie("dfw_website");
			}
			$(window).on('load resize', function () {
				if (!$(stickySection).length) return;
				const height = $(stickySection).outerHeight();
				navbarHeight = height;
				stickyAnchor = stickyShow !== '' ? height : navbarHeight;
			});

			window.addEventListener('DOMContentLoaded', () => {
				const scripts = document.scripts;
				for (let i = 0; i < scripts.length; i++) {
					const script = scripts[i];
					if (!script.src || script.async || script.defer) continue;
					script.async = true;
					script.crossOrigin = 'anonymous';
				}
			});
			function scripLength(scriptUrl) {
				var srcLen = $("script").filter(function () {
					return $(this).attr("src") == scriptUrl;
				}).length;
				return srcLen;
			}
			function addScript(scriptUrl) {
				if (scripLength(scriptUrl) === 0) {
					var addJS = document.createElement("script");
					addJS.async = true;
					addJS.crossOrigin = 'anonymous';
					addJS.src = scriptUrl;
					document.getElementsByTagName("body")[0].appendChild(addJS);
				}
			}

			if (scroller && dfw === "accessible_off") {
				$("body").append(`<div id="Scroller" aria-label="Go to Down"><a href="#" role="button">Scroller</a><span>Bottom</span></div>`);
				const $scroller = $("#Scroller");
				const $label = $scroller.find("span");
				let lastScrollTop = 0;
				function setScrollUp() {
					$scroller.removeClass("scrollDown").addClass("scrollUp").attr("aria-label", "Back to Top");
					$label.text("Top");
				}
				function setScrollDown() {
					$scroller.removeClass("scrollUp").addClass("scrollDown").attr("aria-label", "Go to Down");
					$label.text("Bottom");
				}
				function handleScroll() {
					const scrollTop = window.scrollY;
					const viewportBottom = scrollTop + window.innerHeight;
					const docHeight = document.documentElement.scrollHeight;
					if (scrollTop > lastScrollTop) {
						setScrollDown();
					} else if (scrollTop < lastScrollTop) {
						setScrollUp();
					}
					if (scrollTop < 150) {
						$scroller.hide();
					} else if (viewportBottom > docHeight - 200) {
						setScrollUp();
						$scroller.show();
					} else {
						$scroller.show();
					}
					lastScrollTop = scrollTop;
				}
				function throttle(fn, delay = 100) {
					let last = 0;
					return () => {
						const now = Date.now();
						if (now - last >= delay) {
							last = now;
							fn();
						}
					};
				}
				$win.on("scroll", throttle(handleScroll, 100));
				handleScroll();
				$doc.on("click", "#Scroller", function (e) {
					e.preventDefault();
					const isUp = $(this).hasClass("scrollUp");
					$("html, body").animate({ scrollTop: isUp ? 0 : document.documentElement.scrollHeight }, 900);
				});
			}
			if (scrollProgress && dfw == "accessible_off") {
				const scrollStatus = document.getElementById("Scroller");
				let updateScrollProgress = () => {
					const scrollTop = document.documentElement.scrollTop;
					const calcHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
					const scrollValue = Math.min(100, Math.max(0, Math.round((scrollTop / calcHeight) * 100)));
					scrollStatus.style.display = scrollTop > 100 ? "grid" : "none";
					scrollStatus.style.background = "conic-gradient(" + themeOneBg + " " + scrollValue + "%,#fff " + scrollValue + "%)";
				};
				window.addEventListener("scroll", throttle(updateScrollProgress, 100), {
					passive: true
				});
				window.addEventListener("load", updateScrollProgress);
				scrollStatus.addEventListener("click", () => {
					window.scrollTo({ top: 0, behavior: "smooth" });
				});
			}

			$(".menu ul").not(".menu ul ul", ".menu ul ul ul").addClass("subMenu");
			$(".menu ul ul").not(".menu ul ul ul").addClass("subChildMenu");
			$(".menu ul ul ul").addClass("childSubMenu");
			$(".menu ul li").has("ul.subChildMenu").addClass("subParentMenu");
			$(".menu ul ul li").has("ul.childSubMenu").addClass("childParentMenu");
			// Mobile menu functions start
			var trigger_mobile_menu_click = true;
			var append_menu = true;
			$win.on("resize", function () {
				if ($win.width() <= mobileMenuStartsFrom) {
					$("#Mobile-Menu").css({ "display": "block" });
					$("#Main-Menu").css({ "display": "none" });
				} else {
					$("#Main-Menu").css({ "display": "block" });
					$("#Mobile-Menu").css({ "display": "none" });
				}
			}).resize();
			if (mobileMenu || slideMenu) {
				if (mobileMenu && slideMenu) {
					alert('Please Select Either "Mobile Menu" OR "Slide Menu"');
					return false;
				}
				if (append_menu) {
					$(".menu").clone().appendTo(".Wrapper");
					$(".Wrapper").find("ul.menu").addClass("parentMenu");
					$(".Wrapper").find("ul").removeClass("menu");
					$(".Wrapper").find("li").removeAttr("class");
					$(".Wrapper").find("li").removeAttr("style");
					$(".Wrapper").find("a").removeAttr("class");
					$(".Wrapper").find("*").removeAttr("data-accesskey");
					$(".Wrapper").find("*").removeAttr("data-icon");
					$(".Wrapper").find("span").contents().unwrap();
					$(".Wrapper .subMenu").parent(this).addClass("parentList");
					$(".Wrapper .subMenu ul").parent(this).addClass("subParentList").find("ul").removeClass("subMenu").addClass("childMenu");
					$(".Wrapper .subMenu").parent(this).find("a:first").attr("href", "#").attr("role", "button");
					$(".Wrapper .subMenu ul").parent(this).find("a:first").attr("href", "#").attr("role", "button");
					$(".parentList, .subParentList").find("a:first").addClass("dropMenu");
					$(".dropMenu").each(function () {
						$(this).on("click", function (e) {
							e.preventDefault();
							$(this).parent("li").toggleClass("actMenu");
							$(this).next("ul").toggleClass("is-expanded");
						});
					});
					append_menu = false;
				}
				if (mobileMenu) {
					$(".Wrapper").addClass("mobileMenu");
					if (trigger_mobile_menu_click) {
						$doc.on("click", ".toggleMenu", function () {
							$(".Wrapper").toggleClass("is-expanded");
						});
						trigger_mobile_menu_click = false;
					}
				} else if (slideMenu) {
					$(".Wrapper").addClass("slideMenu");
					$(".Wrapper").prepend('<div class="menuClose"><a href="#" role="button">Close <span></span></a></div>');
					if (trigger_mobile_menu_click) {
						$(".toggleMenu").click(function () {
							$(".Wrapper").toggleClass("showMenu");
							$("#Container").toggleClass("slideContainer");
						});
						trigger_mobile_menu_click = false;
					}
					$doc.on("click", ".menuClose", function (e) {
						e.preventDefault();
						$("#Container").removeClass("slideContainer");
						$(".Wrapper").removeClass("showMenu");
					});
					if (slideType == "right") {
						$("#Container").addClass("slideRight");
					} else if (slideType == "left") {
						$("#Container").addClass("slideLeft");
					}
				}
			}
			if (isMobile) {
				$(".menu li:has(ul) > a").on("click", function (e) {
					e.preventDefault();
				});
				if (disableMobileLink) {
					$(disableMobileLink).children("a").on("click", e => e.preventDefault());
				}
			}
			// Mobile menu functions ends

			// Sitemap functions start
			if (siteMap && siteMapUrl === window.location.pathname) {
				$(".menu").clone().appendTo("#siteMap");
				$("#siteMap").find("*").removeAttr("class data-accesskey style data-icon");
				$("#siteMap").find("span").contents().unwrap();
				$("#siteMap").find("> ul > li").each(function () {
					const text = $(this).find("a").first().text().toLowerCase().replace(/[^a-z0-9 ]+/g, "").trim().replace(/\s+/g, "-");
					$(this).attr("id", `site-${text}`);
				});
			} else if (siteMap && !siteMapUrl) {
				alert("Please provide sitemap page URL in config file");
			}
			// Sitemap functions ends

			if (phoneNumbers_length != "undefined" || phoneNumbers != "") {
				var aria_label;
				var number_format = [];
				var number_length = [];
				var aria_number = [];
				var aria_format = [];
				for (i = 0; i < phoneNumbers_length; i++) {
					aria_number[i] = phoneNumbers[i];
					aria_number[i] = aria_number[i].replace(/\s/g, "");
					aria_number[i] = aria_number[i].replace(/[^0-9 ]+/g, "");
					aria_label = aria_number[i].split("").join(" ");
					number_format[i] = aria_label;
					aria_format[i] = number_format[i].substr(0, 6) + "." + number_format[i].substr(5, 7) + "." + number_format[i].substr(11, number_length[i]);
				}
				if (showCountryCode) {
					if (countryCode_length > 1) {
						for (i = 0; i < countryCode_length; i++) {
							phoneNumbers[i] = countryCode[i] + " " + phoneNumbers[i];
						}
					} else {
						for (i = 0; i < phoneNumbers_length; i++) {
							phoneNumbers[i] = countryCode + " " + phoneNumbers[i];
						}
					}
				}
				if (isMobile) {
					if (countryCode_length > 1) {
						for (i = 0; i < phoneNumbers_length; i++) {
							j = pCount++;
							if (aria_number[i].substr(0, 1) == "0") {
								aria_number[i] = aria_number[i].substr(1, number_length[i]);
							}
							if (phoneInfos_length > 1) {
								$(".tel" + j).html('<a href="tel:' + countryCode[i] + aria_number[i] + '" aria-label="' + aria_format[i] + " - " + phoneInfos + '">' + phoneNumbers[i] + "</a>");
							} else {
								$(".tel" + j).html('<a href="tel:' + countryCode[i] + aria_number[i] + '" aria-label="' + aria_format[i] + " - " + phoneInfos[i] + '">' + phoneNumbers[i] + "</a>");
							}
						}
					} else {
						for (i = 0; i < phoneNumbers_length; i++) {
							j = pCount++;
							if (aria_number[i].substr(0, 1) == "0") {
								aria_number[i] = aria_number[i].substr(1, number_length[i]);
							}
							if (phoneInfos_length > 1) {
								$(".tel" + j).html('<a href="tel:' + countryCode + aria_number[i] + '" aria-label="' + aria_format[i] + " - " + phoneInfos + '">' + phoneNumbers[i] + "</a>");
							} else {
								$(".tel" + j).html('<a href="tel:' + countryCode + aria_number[i] + '" aria-label="' + aria_format[i] + " - " + phoneInfos[i] + '">' + phoneNumbers[i] + "</a>");
							}
						}
					}
				} else {
					if (phoneLinks_length > 1) {
						for (i = 0; i < phoneNumbers_length; i++) {
							j = pCount++;
							if (phoneInfos_length > 1) {
								$(".tel" + j).html('<a href="' + phoneLinks[i] + '" aria-label="' + aria_format[i] + " - " + phoneInfos[i] + '">' + phoneNumbers[i] + "</a>");
							} else {
								$(".tel" + j).html('<a href="' + phoneLinks[i] + '" aria-label="' + aria_format[i] + " - " + phoneInfos + '">' + phoneNumbers[i] + "</a>");
							}
						}
					} else {
						for (i = 0; i < phoneNumbers_length; i++) {
							j = pCount++;
							if (phoneInfos_length > 1) {
								$(".tel" + j).html('<a href="' + phoneLinks + '" aria-label="' + aria_format[i] + " - " + phoneInfos[i] + '">' + phoneNumbers[i] + "</a>");
							} else {
								$(".tel" + j).html('<a href="' + phoneLinks + '" aria-label="' + aria_format[i] + " - " + phoneInfos + '">' + phoneNumbers[i] + "</a>");
							}
						}
					}
				}
			}
			if (faxNumbers_length != "undefined" || faxNumbers != "") {
				var aria_fax = [];
				for (i = 0; i < faxNumbers_length; i++) {
					aria_fax[i] = faxNumbers[i];
					aria_fax[i] = aria_fax[i].replace(/\s/g, "");
					aria_fax[i] = aria_fax[i].replace(/[^0-9 ]+/g, "");
				}
				if (showCountryCode) {
					if (countryCode_length > 1) {
						for (i = 0; i < countryCode_length; i++) {
							faxNumbers[i] = countryCode[i] + " " + faxNumbers[i];
						}
					} else {
						for (i = 0; i < faxNumbers_length; i++) {
							faxNumbers[i] = countryCode + " " + faxNumbers[i];
						}
					}
				}
				for (i = 0; i < faxNumbers_length; i++) {
					j = fCount++;
					if (faxInfos_length > 1) {
						$(".fax" + j).html('<a href="#" role="button" class="ypo-fax-link" aria-label="' + faxInfos[i] + '">' + faxNumbers[i] + "</a>");
					} else {
						$(".fax" + j).html('<a href="#" role="button" class="ypo-fax-link" aria-label="' + faxInfos + '">' + faxNumbers[i] + "</a>");
					}
				}
				$doc.on("click", ".ypo-fax-link", function(e) { e.preventDefault(); });
			}
			if (stickyHeader && !isMobile && dfw == "accessible_off") {
				const $sticky = $(stickySection);
				let lastScrollTop = 0;
				let navbarHeight = 0;
				let stickyHeight = 0;
				let stickyAnchor = 0;
				let ticking = false;
				function calculateHeights() {
					navbarHeight = $sticky.outerHeight();
					if (stickyShow) {
						stickyHeight = navbarHeight - $(stickyShow).outerHeight();
						stickyAnchor = navbarHeight;
					} else {
						stickyHeight = navbarHeight;
						stickyAnchor = navbarHeight;
					}
				}
				/* ------------------------- Reset Sticky (Mobile) -------------------------- */
				function resetSticky() {
					$sticky.removeClass("stickyHeader stickyUp stickyDown stickyAnimate stickyActive").css("top", "");
				}
				/* ------------------------- Handle Scroll -------------------------- */
				function handleScroll() {
					const st = $win.scrollTop();
					if (Math.abs(st - lastScrollTop) <= 5) {
						ticking = false;
						return;
					}
					if (st > 50) {
						$sticky.addClass("stickyActive");
					} else {
						$sticky.removeClass("stickyActive stickyAnimate");
					}
					// Scroll Down
					if (st > lastScrollTop && st > navbarHeight) {
						$sticky.addClass("stickyAnimate stickyUp").removeClass("stickyDown").css("top", lastScrollTop > stickyHeight ? -stickyHeight : 0);
					}
					// Scroll Up
					else {
						if (st < navbarHeight && st < 50) {
							$sticky.removeClass("stickyAnimate");
						} else {
							$sticky.addClass("stickyAnimate");
						}

						if (st + $win.height() < $doc.height()) {
							$sticky.removeClass("stickyUp").addClass("stickyDown").css("top", 0);
						}
					}
					lastScrollTop = st;
					ticking = false;
				}
				/* ------------------------- Scroll Listener (RAF) -------------------------- */
				function onScroll() {
					if (!ticking) {
						requestAnimationFrame(handleScroll);
						ticking = true;
					}
				}
				/* ------------------------- Resize Listener -------------------------- */
				function onResize() {
					if ($win.width() <= 640) {
						resetSticky();
						return;
					}
					calculateHeights();
					$sticky.addClass("stickyHeader");
				}
				/* ------------------------- Init -------------------------- */
				$win.on("load resize", onResize);
				$win.on("scroll", onScroll);
				onResize(); // initial
			}
			if (urlId && dfw === "accessible_off") {
				const isValidId = /^[a-zA-Z0-9- ]+$/.test(urlId);
				const $target = isValidId ? $(`#${urlId}`) : null;
				if (urlId !== url && $target?.length) {
					const offsetTop = $target.offset().top;
					const scrollTop = stickyHeader ? offsetTop - stickyAnchor : offsetTop;
					$("html, body").delay(500).animate({ scrollTop });
				}
			}
			$doc.on("click", 'a[href^="#"]', function () {
				const linkId = this.getAttribute("href");
				if (!linkId || linkId === "#") return;
				const $target = $(linkId);
				if (!$target.length) return;
				const offsetTop = $target.offset().top;
				const scrollTop = stickyHeader && dfw === "accessible_off" ? offsetTop - stickyAnchor : offsetTop;
				$("html, body").stop().animate({ scrollTop }, 500);
			});
			$("[data-icon]").each(function () {
				$(this).addClass("font-icon");
			});
			if ((onView || parallaxEffect) && dfw == "accessible_off") {
				if (parallaxEffect && onView) {
					if (onViewList != "" && parallaxList != "") {
						$(onViewList).addClass("onView");
						$(parallaxList).addClass("onView");
					} else if (onViewList == "" && parallaxList != "") {
						alert('Please add List to add class "onView"');
					} else if (onViewList != "" && parallaxList == "") {
						alert('Please add List to add class "Parallax"');
					} else if (onViewList == "" && parallaxList == "") {
						alert("Please add List to respective effect");
					}
				} else if (onView && !parallaxEffect) {
					if (onViewList != "") {
						$(onViewList).addClass("onView");
					} else {
						alert('Please add List to add class "onView"');
					}
				} else if (parallaxEffect && !onView) {
					if (parallaxList != "") {
						$(parallaxList).addClass("onView");
					} else {
						alert('Please add List to add class "Parallax"');
					}
				}
				var $animation_elements = $(".onView");
				
				if ("IntersectionObserver" in window) {
					var inViewObserver = new IntersectionObserver(function(entries) {
						entries.forEach(function(entry) {
							if (entry.isIntersecting) $(entry.target).addClass("inView");
							else $(entry.target).removeClass("inView");
						});
					}, { rootMargin: "0px", threshold: 0 });

					var inMidViewObserver = new IntersectionObserver(function(entries) {
						entries.forEach(function(entry) {
							if (entry.isIntersecting) $(entry.target).addClass("inMidView");
							else $(entry.target).removeClass("inMidView");
						});
					}, { rootMargin: "-50% 0px", threshold: 0 });

					$animation_elements.each(function() {
						inViewObserver.observe(this);
						inMidViewObserver.observe(this);
					});
				} else {
					var check_if_in_view = function() {
						var window_height = $win.height();
						var window_top = $win.scrollTop();
						var window_bottom = window_top + window_height;
						$.each($animation_elements, function () {
							var $element = $(this);
							var element_height = $element.outerHeight();
							var element_middle = $win.scrollTop() + window_height / 2;
							var element_top = $element.offset().top;
							var element_bottom = element_top + element_height;
							
							if (element_top <= window_bottom && element_bottom >= window_top) $element.addClass("inView");
							else $element.removeClass("inView");
							
							if (element_top <= element_middle && element_bottom >= element_middle) $element.addClass("inMidView");
							else $element.removeClass("inMidView");
						});
					};
					$win.on("scroll resize", check_if_in_view);
					$win.trigger("scroll");
				}
			}
			if (parallaxEffect && dfw == "accessible_off" && !isMobile) {
				if (parallaxList != "") {
					$(parallaxList).attr("data-type", "background");
				}
				$('[data-type="background"]').each(function () {
					var $bgObj = $(this);
					var bgNode = this;
					var speed = $bgObj.data("speed") || 2;
					var ticking = false;
					$win.on('scroll', function () {
						if (!ticking) {
							window.requestAnimationFrame(function () {
								var yPos = -($win.scrollTop() / $bgObj.data("speed"));
								var coords = "50% " + yPos + "px";
								$bgObj.css({
									backgroundPosition: coords
								});
								var yPos = -(window.scrollY / speed);
								bgNode.style.backgroundPosition = "50% " + yPos + "px";
								ticking = false;
							});
							ticking = true;
						}
					}).scroll();
				});
			}
			if (accordion && dfw === "accessible_off") {
				const $titles = $(".accordion").find(".accordTitle");
				const $contents = $(".accordion").find(".accordContent");
				const openAccordion = ($title) => {
					$titles.removeClass("showAccord");
					$contents.removeClass("is-expanded");
					$title.addClass("showAccord");
					$title.next(".accordContent").addClass("is-expanded");
				};
				const scrollToTitle = ($title) => {
					const offsetTop = $title.offset().top;
					const top =
						stickyHeader && dfw === "accessible_off" ? offsetTop - stickyAnchor : offsetTop;
					$("html, body").stop().animate({ scrollTop: top }, 400);
				};
				const urlAccord = getUrlParameter("accord");
				if (urlAccord) {
					const $target = $("#" + urlAccord);
					if ($target.length) {
						openAccordion($target);
						scrollToTitle($target);
					}
				}
				$titles.filter(".showAccord").next(".accordContent").addClass("is-expanded");
				$doc.on("click", ".accordion .accordTitle", function (e) {
					e.preventDefault();
					const $content = $(this).next(".accordContent");
					const isOpen = $(this).hasClass("showAccord");
					const lockedScroll = window.scrollY;
					$titles.removeClass("showAccord");
					$contents.removeClass("is-expanded");
					if (!isOpen) {
						$(this).addClass("showAccord");
						$content.addClass("is-expanded");
					}
					requestAnimationFrame(() => {
						window.scrollTo({ top: lockedScroll });
					});
					const href = $(this).find("a").attr("href");
					if (href === "#" || href === "javascript:void(0);") {
						return false;
					}
				});
			} else {
				$('.accordTitle a[href="#"], .accordTitle a[href="javascript:void(0);"]').each(function () {
					$(this).contents().unwrap();
				});
			}

			if (autoLink) {
				(function () {
					let rawMap;
					try {
						rawMap = typeof autoLinkList === "string" ? JSON.parse(autoLinkList) : autoLinkList;
					} catch (e) {
						console.error("Invalid autoLinkList JSON");
						return;
					}
					const TARGET_SELECTOR = ".textMain";
					const SKIP_TAGS = ["A", "SCRIPT", "STYLE", "NOSCRIPT", "H2", "H3", "H4", "H5", "H6"];
					const SITE_ORIGIN = window.location.origin;
					const pagePath = window.location.pathname.replace(/\/+$/, "");
					/* ---------- helpers ---------- */
					const trim = s => s.replace(/\/+$/, "");
					const hasLoc = (p, loc) => trim(p).endsWith(trim(loc));
					/* ---------- detect active location ---------- */
					let activeLocation = null;
					Object.values(autoLocation).forEach(loc => {
						if (hasLoc(pagePath, loc)) {
							activeLocation = loc;
						}
					});
					/* ---------- build word map ---------- */
					const wordMap = {};
					/* medical keywords */
					Object.entries(rawMap).forEach(([text, url]) => {
						let finalUrl = trim(url);
						if (activeLocation && !hasLoc(finalUrl, activeLocation)) {
							finalUrl = trim(finalUrl) + activeLocation;
						}
						wordMap[text.toLowerCase()] = SITE_ORIGIN + trim(finalUrl) + "/";
					});
					/* location keywords */
					Object.entries(autoLocation).forEach(([city, slug]) => {
						let base = pagePath;
						if (activeLocation) {
							base = base.replace(new RegExp(trim(activeLocation) + "$"), "");
							wordMap[city.toLowerCase()] = SITE_ORIGIN + trim(base) + trim(activeLocation) + "/";
						} else {
							wordMap[city.toLowerCase()] = SITE_ORIGIN + trim(base) + slug;
						}
					});
					/* ---------- regex ---------- */
					const escapeRegex = s => s.replace(/[.*+?^${}()|[\]\\]/g, "\\$&").replace(/\s+/g, "\\s+");
					const keywords = Object.keys(wordMap).sort((a, b) => b.length - a.length).map(escapeRegex).join("|");
					if (!keywords) return;
					const regex = new RegExp(`\\b(${keywords})\\b`, "gi");
					/* ---------- linkify ---------- */
					function linkify(node) {
						if (SKIP_TAGS.includes(node.nodeName) || node.classList?.contains("textMainBold")) return;
						if (node.nodeType === Node.TEXT_NODE) {
							if (!regex.test(node.textContent)) return;
							const frag = document.createDocumentFragment();
							let lastIndex = 0;
							node.textContent.replace(regex, (match, _, offset) => {
								frag.appendChild(
									document.createTextNode(node.textContent.slice(lastIndex, offset))
								);
								const a = document.createElement("a");
								a.textContent = match;
								a.href = wordMap[match.toLowerCase()];
								a.className = "auto-link";
								frag.appendChild(a);
								lastIndex = offset + match.length;
							});
							frag.appendChild(
								document.createTextNode(node.textContent.slice(lastIndex))
							);
							node.replaceWith(frag);
							return;
						}
						[...node.childNodes].forEach(linkify);
					}
					function run() {
						document.querySelectorAll(TARGET_SELECTOR).forEach(el => {
							if (!el.dataset.autolinked) {
								el.dataset.autolinked = "true";
								linkify(el);
							}
						});
					}
					/* ---------- init ---------- */
					document.addEventListener("DOMContentLoaded", () => {
						setTimeout(run, 100);
					});
					const observer = new MutationObserver(run);
					observer.observe(document.body, { childList: true, subtree: true });
				})();
			}
			
			if (responseHeight) {
				if (responseList != "") {
					var bannerWidth = [];
					var bannerHeight = [];
					for (i = 0; i < responseList_length; i++) {
						if ($(responseList[i]).length >= 1) {
							$(responseList[i]).attr("data-height", $(responseList[i]).css("height").replace(/[^-\d\.]/g, ""));
						}
					}
					$win.on("resize", function responseBanner() {
						for (i = 0; i < responseList_length; i++) {
							if ($(responseList[i]).length >= 1) {
								var windowWidth = $win.width();
								bannerWidth[i] = $(responseList[i]).css("max-width").replace(/[^-\d\.]/g, "");
								bannerHeight[i] = $(responseList[i]).attr("data-height");
								var resBan = (bannerHeight[i] / bannerWidth[i]) * windowWidth;
								if (windowWidth < bannerWidth[i]) {
									if (windowWidth <= responseHeight_upto) {
										$(responseList[i]).removeAttr("style");
									} else {
										$(responseList[i]).height(resBan);
									}
								} else {
									$(responseList[i]).removeAttr("style");
								}
							}
						}
					}).resize();
				} else {
					alert("Please mention which div you want response height");
				}
			}

			if (swapBanner && dfw == "accessible_off") {
				$win.on("resize", function checkWidth() {
					var windowWidth = $win.width();
					if (windowWidth <= swapBanner_after) {
						$(".home").find("#Banner-Container").attr("id", "Banner-Container-S");
					} else {
						$(".home").find("#Banner-Container-S").attr("id", "Banner-Container");
					}
				}).resize();
			}
			function sendIframeMessage(type, value, action_type) {
				if (action_type == undefined) {
					action_type = "unload";
				}
				$("iframe").each(function (k, el) {
					if (action_type == "load") {
						msg = '{"action":"' + type + '","action_type":"load","value":"' + value + '"}';
					} else {
						msg = '{"action":"' + type + '","action_type":"unload","value":"' + value + '"}';
					}
					el.contentWindow.postMessage(msg, "*");
				});
			}
			sendIframeMessage("", "");
			if (getCookie("accept-ypo-website-cookies") == "" || getCookie("accept-ypo-website-cookies") == undefined) {
				$win.on("resize", function () {
					var windowWidth = $win.width();
					if (windowWidth > 640) {
						$("footer").css("padding-bottom", "150px");
					} else {
						$("footer").css("padding-bottom", "250px");
					}
				}).resize();
			} else {
				$("footer").removeAttr("style");
			}
			$doc.on('click', '.gdpCookie .cookie-main .cookie-button .accept', function () {
				$("footer").removeAttr("style");
			});
			if (accessibility) {
				$win.on("resize", function () {
					var windowWidth = $win.width();
					if (isMobile || windowWidth <= 640) {
						$("#Accessibility").hide("fast");
					} else {
						$("#Accessibility").show("fast");
					}
				}).resize();
				var adaBody = getCookie("ada_hide");
				var dfwBody = getCookie("dfw_hide");
				if (adaBody == "adaHide") {
					$("#adaClose").text("Unhide");
				} else {
					$("#adaClose").text("Hide");
				}
				if (dfwBody == "dfwHide") {
					$("#dfwClose").text("Unhide");
				} else {
					$("#dfwClose").text("Hide");
				}
				if ((adaBody == "" && dfwBody == "dfwUnHide") || (adaBody == "" && dfwBody == "dfwHide")) {
					$(".dfwOn").addClass("dfwActive");
					$(".dfwOff").removeClass("dfwActive");
				}
				if ((dfwBody == "" && adaBody == "adaUnHide") || (dfwBody == "" && adaBody == "adaHide")) {
					$(".dfwOff").addClass("dfwActive");
					$(".dfwOn").removeClass("dfwActive");
				}
				if (adaBody == "" && dfwBody == "") {
					$(".dfwOff").addClass("dfwActive");
					$("#dfwClose").text("Hide");
				}
				if (dfwBody == "" && adaBody == "adaHide") {
					$(".dfwOff").addClass("adaHide");
					$(".dfwOff.dfwActive.adaHide .adaOn").find("a").attr("tabindex", -1);
				}
				if (adaBody == "" && dfwBody == "dfwHide") {
					$(".dfwOn").addClass("dfwHide");
					$(".dfwOn.dfwActive.dfwHide li").find("a").attr("tabindex", -1);
				}
				$doc.on("click", "#dfwClose", function (e) {
					e.preventDefault();
					$(".dfwOn").toggleClass("dfwHide");
					var dfwClose = $(this).text();
					if (dfwClose == "Hide") {
						$(this).text("Unhide");
						setCookie("dfw_hide", "dfwHide");
						$(".dfwOn.dfwActive.dfwHide li").find("a").attr("tabindex", -1);
					} else {
						$(this).text("Hide");
						setCookie("dfw_hide", "dfwUnHide");
						$(".dfwOn.dfwActive li").find("a").removeAttr("tabindex");
					}
				});
				$doc.on("click", "#adaClose", function (e) {
					e.preventDefault();
					$(".dfwOff").toggleClass("adaHide");
					var adaClose = $(this).text();
					if (adaClose == "Hide") {
						$(this).text("Unhide");
						setCookie("ada_hide", "adaHide");
						$(".dfwOff.dfwActive.adaHide .adaOn").find("a").attr("tabindex", -1);
					} else {
						$(this).text("Hide");
						setCookie("ada_hide", "adaUnHide");
						$(".dfwOff.dfwActive .adaOn").find("a").removeAttr("tabindex");
					}
				});
				$doc.on("click", ".adaOn", function () {
					$("body").removeClass("accessible_off");
					setCookie("ada_hide", "");
					setCookie("dfw_hide", "dfwUnHide");
					dfw_mode = getCookie("bkpMode");
					dfw_font = getCookie("bkpFont");
					if (dfw_mode != "") {
						setCookie("dfw-body", dfw_mode, 30);
						setCookie("dfw_website", "accessible_on", 30);
					} else {
						setCookie("dfw_website", "accessible_on", 30);
						$("body").addClass("accessible_on dfw-whiteMode");
						$("#dfw-WhiteMode").addClass("dfw-active");
						setCookie("dfw_website", "accessible_on", 30);
						setCookie("dfw-body", "dfw-whiteMode", 30);
						sendIframeMessage("contrast", "dfw-whitemode");
					}
					if (dfw_font != "") {
						setCookie("dfw-font", dfw_font, 30);
					}
				});
				$doc.on("click", ".adaOff", function () {
					$("body").addClass("accessible_off");
					$("body").removeClass("accessible_on dfw-greyMode dfw-blackMode dfw-whiteMode");
					setCookie("dfw_hide", "");
					setCookie("ada_hide", "adaUnHide");
					setCookie("dfw_website", "accessible_off", 30);
					dfw_mode = getCookie("dfw-body");
					setCookie("bkpMode", dfw_mode, 30);
					setCookie("dfw-body", "", 30);
					dfw_font = getCookie("dfw-font");
					setCookie("bkpFont", dfw_font, 30);
					setCookie("dfw-font", "reset", 30);
					sendIframeMessage("contrast", "dfw-colormode");
				});
				$doc.on("click", "#dfw-WhiteMode", function (e) {
					e.preventDefault();
					$("body").addClass("accessible_on dfw-whiteMode");
					$("body").removeClass("accessible_off dfw-blackMode dfw-greyMode");
					$(this).addClass("dfw-active");
					$("#dfw-BlackMode").removeClass("dfw-active");
					$("#dfw-GreyMode").removeClass("dfw-active");
					setCookie("dfw_website", "accessible_on", 30);
					sendIframeMessage("contrast", "dfw-whitemode");
					dfw_mode = getCookie("dfw-body");
					setCookie("dfw-body", "dfw-whiteMode", 30);
				});
				$doc.on("click", "#dfw-BlackMode", function (e) {
					e.preventDefault();
					$("body").addClass("accessible_on dfw-blackMode");
					$("body").removeClass("accessible_off dfw-whiteMode dfw-greyMode");
					$(this).addClass("dfw-active");
					$("#dfw-WhiteMode").removeClass("dfw-active");
					$("#dfw-GreyMode").removeClass("dfw-active");
					setCookie("dfw_website", "accessible_on", 30);
					sendIframeMessage("contrast", "dfw-blackmode");
					dfw_mode = getCookie("dfw-body");
					setCookie("dfw-body", "dfw-blackMode", 30);
				});
				$doc.on("click", "#dfw-GreyMode", function (e) {
					e.preventDefault();
					$("body").addClass("accessible_on dfw-greyMode");
					$("body").removeClass("accessible_off dfw-whiteMode dfw-blackMode");
					$(this).addClass("dfw-active");
					$("#dfw-BlackMode").removeClass("dfw-active");
					$("#dfw-WhiteMode").removeClass("dfw-active");
					setCookie("dfw_website", "accessible_on", 30);
					sendIframeMessage("contrast", "dfw-greymode");
					dfw_mode = getCookie("dfw-body");
					setCookie("dfw-body", "dfw-greyMode", 30);
				});
				var recordedBody = getCookie("dfw-body");
				if (recordedBody == "dfw-whiteMode") {
					$("body").addClass("accessible_on dfw-whiteMode");
					$("body").removeClass("accessible_off dfw-blackMode dfw-greyMode");
					$("#dfw-WhiteMode").addClass("dfw-active");
					$("#dfw-BlackMode").removeClass("dfw-active");
					$("#dfw-GreyMode").removeClass("dfw-active");
					sendIframeMessage("contrast", "dfw-whitemode");
				} else if (recordedBody == "dfw-blackMode") {
					$("body").addClass("accessible_on dfw-blackMode");
					$("body").removeClass("accessible_off dfw-whiteMode dfw-greyMode");
					$("#dfw-BlackMode").addClass("dfw-active");
					$("#dfw-WhiteMode").removeClass("dfw-active");
					$("#dfw-GreyMode").removeClass("dfw-active");
					sendIframeMessage("contrast", "dfw-blackmode");
				} else if (recordedBody == "dfw-greyMode") {
					$("body").addClass("accessible_on dfw-greyMode");
					$("body").removeClass("accessible_off dfw-whiteMode dfw-blackMode");
					$("#dfw-GreyMode").addClass("dfw-active");
					$("#dfw-WhiteMode").removeClass("dfw-active");
					$("#dfw-BlackMode").removeClass("dfw-active");
					sendIframeMessage("contrast", "dfw-greymode");
				} else {
					sendIframeMessage("contrast", "dfw-colormode");
				}
				if (dfw == "accessible_on") {
					$("body").addClass("accessible_on");
					$("body").removeClass("accessible_off");
				}
				if (dfw == "accessible_off") {
					$("body").addClass("accessible_off");
					$("body").removeClass("accessible_on");
					sendIframeMessage("contrast", "");
				}
				$(".menu").clone().appendTo(".accessKeys");
				$(".accessKeys ul").find("ul").remove("ul");
				$(".accessKeys").find("ul").removeAttr("class");
				$(".accessKeys").find("li").removeAttr("class");
				$(".accessKeys").find("a").removeAttr("class");
				$(".accessKeys").find("a").removeAttr("id");
				var keys_length = $(".accessKeys li").length;
				for (i = 1; i <= keys_length; i++) {
					var key_text = $(".accessKeys li:nth-child(" + i + ")").html();
					var key_attr = $(".accessKeys li:nth-child(" + i + ") a").attr("data-accesskey").toUpperCase();
					$(".accessKeys li:nth-child(" + i + ")").html(key_text + " - " + key_attr);
				}
				$(".accessKeys ul").append('<li><a href="/accessibility.html">Accessibility</a> - K</li>');
				$(".accessKeys").find("a").removeAttr("data-accesskey");
				var skipCount = $("[data-skip]").length;
				var skipNum = 0;
				$("[data-skip]").each(function () {
					var skipList = $(this).attr("data-skip");
					if (skipCount == skipNum + 1) {
						skipId = $("[data-skip]").eq(0).attr("id");
					} else {
						skipId = $("[data-skip]").eq(skipNum + 1).attr("id");
					}
					$(this).prepend('<div class="dfw-skip"><a href="#' + skipId + '">Skip ' + skipList + "</a></div>");
					skipNum++;
				});
				$('#Accessibility a').each(function (e) {
					attrHref = $(this).attr('href');
					if (attrHref != '#' && attrHref != 'javascript:void(0)') {
						var params = new URLSearchParams(window.location.search);
						const urlWithoutQuery = window.location.origin + window.location.pathname;
						if ($(this).parent('li').attr('class') == 'adaOff') {
							params.set('dfw', 'off');
							$(this).attr('href', urlWithoutQuery + '?' + params.toString());
						}
						if ($(this).parent('li').attr('class') == 'adaOn') {
							params.set('dfw', 'on');
							$(this).attr('href', urlWithoutQuery + '?' + params.toString());
						}
					}
				});
			}
			if ($(accessibility || fontResize) && $('.accessible_on').length) {
				var actSize;
				var recordedFontActive = getCookie("dfw-font");
				if (recordedFontActive == "undefined" || recordedFontActive == "") {
					recordedFontActive = "reset";
				}
				var recordedFontActiveNumber = 0;
				$(".fontsize span").removeClass("dfw-actSize");
				if (recordedFontActive == "reset") {
					$(".fontReset").addClass("dfw-actSize");
					recordedFontActiveNumber = 0;
				} else if (recordedFontActive == "larger") {
					$(".fontPlus").addClass("dfw-actSize");
					recordedFontActiveNumber = 2;
				} else if (recordedFontActive == "largest") {
					$(".fontPlus").addClass("dfw-actSize");
					recordedFontActiveNumber = 4;
				} else if (recordedFontActive == "smaller") {
					$(".fontMinus").addClass("dfw-actSize");
					recordedFontActiveNumber = -2;
				}
				changeFontSize(recordedFontActiveNumber);
				$doc.on("click", ".fontPlus", function (e) {
					e.preventDefault();
					var recordedFontActive = getCookie("dfw-font");
					if (recordedFontActive == "undefined" || recordedFontActive == "") {
						recordedFontActive = "reset";
					}
					$(".fontsize span").removeClass("dfw-actSize");
					if (recordedFontActive == "reset") {
						actSize = "larger";
						changeFontSize(2);
						$(".fontPlus").addClass("dfw-actSize");
					} else if (recordedFontActive == "larger") {
						actSize = "largest";
						changeFontSize(2);
						$(".fontPlus").addClass("dfw-actSize");
					} else if (recordedFontActive == "smaller") {
						actSize = "reset";
						changeFontSize(2);
						$(".fontReset").addClass("dfw-actSize");
					} else {
						$(".fontPlus").addClass("dfw-actSize");
						actSize = recordedFontActive;
					}
					setCookie("dfw-font", actSize, 30);
				});
				$doc.on("click", ".fontReset", function (e) {
					e.preventDefault();
					var recordedFontActive = getCookie("dfw-font");
					if (recordedFontActive == "undefined" || recordedFontActive == "") {
						recordedFontActive = "reset";
					}
					$(".fontsize span").removeClass("dfw-actSize");
					if (recordedFontActive == "smaller") {
						changeFontSize(2);
					} else if (recordedFontActive == "larger") {
						changeFontSize(-2);
					} else if (recordedFontActive == "largest") {
						changeFontSize(-4);
					}
					actSize = "reset";
					$(".fontReset").addClass("dfw-actSize");
					setCookie("dfw-font", actSize, 30);
				});
				$doc.on("click", ".fontMinus", function (e) {
					e.preventDefault();
					var recordedFontActive = getCookie("dfw-font");
					if (recordedFontActive == "undefined" || recordedFontActive == "") {
						recordedFontActive = "reset";
					}
					$(".fontsize span").removeClass("dfw-actSize");
					if (recordedFontActive == "reset") {
						actSize = "smaller";
						changeFontSize(-2);
						$(".fontMinus").addClass("dfw-actSize");
					} else if (recordedFontActive == "larger") {
						actSize = "reset";
						changeFontSize(-2);
						$(".fontReset").addClass("dfw-actSize");
					} else if (recordedFontActive == "largest") {
						actSize = "larger";
						changeFontSize(-2);
						$(".fontPlus").addClass("dfw-actSize");
					} else {
						$(".fontMinus").addClass("dfw-actSize");
						actSize = recordedFontActive;
					}
					setCookie("dfw-font", actSize, 30);
				});
			}
			function changeFontSize(direction) {
				var affectElements = $("#Container *, #Container h1, #Container h2, #Container h3, #Container h4, #Container p, #Container span, #Container li, #Container div, #Container strong, #Container label, #Container input, #Container textarea, #Container legend" + fontResizeList);
				affectElements.each(function () {
					var $this = $(this);
					$this.css("font-size", parseInt($this.css("font-size")) + direction);
				});
				sendIframeMessage("font-size", direction);
			}
			if (dfw == "accessible_on" && removeElements != "") {
				$(removeElements).remove();
			}
			if (dfw == "accessible_on" && removeId != "") {
				$(removeId).removeAttr("id");
			}
			if (dfw == "accessible_on" && removeChildId != "") {
				$(removeChildId).find("*").removeAttr("id");
			}
			if (dfw == "accessible_on" && removeClass != "") {
				$("body").find("*").not("#Access-Container .tableCell").removeClass(removeClass);
			}
			if (dfw == "accessible_on" && removeChildClass != "") {
				$(removeChildClass).find("*").removeAttr("class");
			}
			if (dfw == "accessible_on" && removeAttrClass != "") {
				$(removeAttrClass).not("#Access-Container .tableDiv").removeAttr("class");
			}
			if (dfw == "accessible_on" && removeAttrStyle != "") {
				$(removeAttrStyle).removeAttr("style");
			}
			if ((accessibility || fontResize) && $(".accessible_on").length) {
				window.addEventListener("message", (e) => {
					if (!isJson(e.data)) return;
					const { ada_type } = JSON.parse(e.data);
					if (ada_type !== "load") return;
					const contrastMap = {
						"dfw-blackMode": "dfw-blackmode",
						"dfw-whiteMode": "dfw-whitemode",
						"dfw-greyMode": "dfw-greymode"
					};
					sendIframeMessage("contrast", contrastMap[recordedBody] || "", "load");
					sendIframeMessage("font-size", recordedFontActiveNumber, "load");
				});
			}
			function setCookie(cname, cValue, exDays) {
				var d = new Date();
				d.setTime(d.getTime() + exDays * 24 * 60 * 60 * 1000);
				var expires = "expires=" + d.toGMTString();
				document.cookie = cname + "=" + cValue + "; " + expires + ";path=/";
			}
			function getCookie(cname) {
				var name = cname + "=";
				var ca = document.cookie.split(";");
				for (i = 0; i < ca.length; i++) {
					var c = ca[i];
					while (c.charAt(0) == " ") c = c.substring(1);
					if (c.indexOf(name) != -1) return c.substring(name.length, c.length);
				}
				return "";
			}
			if ($('a[onclick*="getCodeTopic"]').length > 0) {
				const script = document.createElement("script");
				script.textContent = `var cpiic = "${multiMedia}";`;
				script.async = true;
				script.crossOrigin = "anonymous";
				document.body.appendChild(script);
				addScript("https://www.ypo.education/js/jsembedcode.js");
			}
			if ($("iframe").length) {
				const $ypoIframes = $('iframe[src*="www.ypo.education"]');
				addScript($ypoIframes.length ? "https://www.ypo.education/js/ypo-edu-embed.js" : "https://www.ypo.education/js/jsembedcode.js");
				if ($ypoIframes.length) {
					setTimeout(() => {
						setYPOEduIframeHeight('iframe[src*="www.ypo.education"]');
					}, 9000);
				}
			}
		});
	};
})($, this, 0);
function isJson(str) {
	try {
		JSON.parse(str);
	} catch (e) {
		return false;
	}
	return true;
}
/* Get URL Parameter */
var getUrlParameter = function getUrlParameter(Param) {
	var pageURL = window.location.search.substring(1);
	var URLVariables = pageURL.split("&");
	var ParameterName;
	for (i = 0; i < URLVariables.length; i++) {
		ParameterName = URLVariables[i].split("=");
		if (ParameterName[0] === Param) {
			return ParameterName[1] === undefined ? true : decodeURIComponent(ParameterName[1]);
		}
	}
};
// Function to set YPO Education Patient educations videos iframe height
function setYPOEduIframeHeight(queryString) {
	var checkTitle = $(queryString).attr('title');
	if (checkTitle == '' || checkTitle == undefined) {
		var iframeSrc, iframeVideo, iframeValue, iframeName, iframeLength, iframeFind, iframeGet, iframeTitle = '';
		var defaultTitle = 'Patient Education Video from Your Practice Online';
		iframeSrc = $(queryString).attr('src');
		iframeVideo = iframeSrc.split('/');
		iframeFind = iframeVideo.indexOf('video');
		iframeGet = iframeVideo[iframeFind - 1];
		if (iframeGet !== undefined) {
			iframeName = iframeGet.split('-');
			iframeLength = iframeName.length;
			for (i = 0; i < iframeLength - 1; i++) {
				iframeTitle += iframeName[i].substr(0, 1).toUpperCase() + iframeName[i].substr(1) + ' ';
			}
			iframeValue = iframeTitle + 'of ' + defaultTitle;
			$(queryString).attr('title', iframeValue);
		} else {
			$(queryString).attr('title', defaultTitle);
		}
	}
}
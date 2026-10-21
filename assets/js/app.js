/* =====================================================================
   ACRMS client-side behaviour (jQuery + AJAX)
   ===================================================================== */
(function ($) {
    'use strict';

    var BASE = window.ACRMS_BASE || '/';

    $(function () {

        /* ----- Auto-dismiss flash messages after 6 seconds ----------- */
        window.setTimeout(function () {
            $('.alert-dismissible').each(function () {
                var el = this;
                if (window.bootstrap && bootstrap.Alert) {
                    bootstrap.Alert.getOrCreateInstance(el).close();
                }
            });
        }, 6000);

        /* ----- Confirmation prompts for destructive actions ---------- */
        $(document).on('click', '[data-confirm]', function (e) {
            if (!window.confirm($(this).data('confirm'))) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        });

        /* ----- Bootstrap client-side validation ---------------------- */
        $('form.needs-validation').on('submit', function (e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            $(this).addClass('was-validated');
        });

        /* ----- AJAX: live availability check for e-mail addresses ---- */
        var emailTimer = null;
        $(document).on('input', 'input[data-check-email]', function () {
            var $input = $(this);
            var $note  = $('#' + $input.data('check-email'));
            var value  = $.trim($input.val());
            var scope  = $input.data('check-scope') || 'customer';

            window.clearTimeout(emailTimer);
            if (value.length < 5 || value.indexOf('@') === -1) {
                $note.text('').removeClass('text-danger text-success');
                return;
            }

            emailTimer = window.setTimeout(function () {
                $.getJSON(BASE + 'ajax/check-email.php', { email: value, scope: scope })
                    .done(function (res) {
                        if (res && res.available) {
                            $note.text('This e-mail address is available.')
                                 .removeClass('text-danger').addClass('text-success');
                        } else {
                            $note.text('This e-mail address is already registered.')
                                 .removeClass('text-success').addClass('text-danger');
                        }
                    })
                    .fail(function () {
                        $note.text('').removeClass('text-danger text-success');
                    });
            }, 350);
        });

        /* ----- AJAX: dashboard counters refreshed without reload ----- */
        var $stats = $('[data-stat]');
        if ($stats.length && $('body').data('stats-endpoint')) {
            window.setInterval(function () {
                $.getJSON(BASE + $('body').data('stats-endpoint'))
                    .done(function (res) {
                        if (!res || !res.ok) { return; }
                        $stats.each(function () {
                            var key = $(this).data('stat');
                            if (Object.prototype.hasOwnProperty.call(res.stats, key)) {
                                $(this).text(res.stats[key]);
                            }
                        });
                    });
            }, 30000);
        }

        /* ----- AJAX: live service request search --------------------- */
        var searchTimer = null;
        $(document).on('input', '#liveSearch', function () {
            var term  = $.trim($(this).val());
            var scope = $(this).data('scope') || 'admin';
            var $out  = $('#liveSearchResults');

            window.clearTimeout(searchTimer);
            if (term.length < 2) {
                $out.html('<p class="text-secondary small mb-0">Type at least two characters to search.</p>');
                return;
            }

            $out.html('<div class="text-secondary small"><span class="spinner-border spinner-border-sm"></span> Searching&hellip;</div>');
            searchTimer = window.setTimeout(function () {
                $.get(BASE + 'ajax/search-requests.php', { term: term, scope: scope })
                    .done(function (html) { $out.html(html); })
                    .fail(function () {
                        $out.html('<div class="alert alert-danger mb-0">The search could not be completed. Please try again.</div>');
                    });
            }, 300);
        });

        // A query passed from the top-bar search runs immediately.
        if ($.trim($("#liveSearch").val() || "").length >= 2) { $("#liveSearch").trigger("input"); }

        /* ----- Password confirmation matching ------------------------ */
        $(document).on('input', '#confirmpassword, #newpassword, #password', function () {
            var $pwd     = $('#newpassword').length ? $('#newpassword') : $('#password');
            var $confirm = $('#confirmpassword');
            if (!$pwd.length || !$confirm.length || !$confirm.val()) { return; }

            if ($pwd.val() === $confirm.val()) {
                $confirm[0].setCustomValidity('');
                $('#passwordMatchNote').text('Passwords match.')
                    .removeClass('text-danger').addClass('text-success');
            } else {
                $confirm[0].setCustomValidity('Passwords do not match');
                $('#passwordMatchNote').text('Passwords do not match.')
                    .removeClass('text-success').addClass('text-danger');
            }
        });

        /* ----- Reveal / hide password fields ------------------------- */
        $(document).on('click', '.toggle-password', function () {
            var $field = $($(this).data('target'));
            var isPwd  = $field.attr('type') === 'password';
            $field.attr('type', isPwd ? 'text' : 'password');
            $(this).find('i').toggleClass('bi-eye bi-eye-slash');
        });

        /* ----- Highlight the active sidebar entry -------------------- */
        var here = window.location.pathname.split('/').pop();
        $('.app-sidebar .nav-link').each(function () {
            var href = ($(this).attr('href') || '').split('/').pop().split('?')[0];
            if (href && href === here && !$('.app-sidebar .nav-link.active').length) {
                $(this).addClass('active');
            }
        });

        /* ----- Panel sidebar (fixed; slides in on small screens) --- */
        $(document).on("click", "[data-sidebar-toggle]", function () {
            $("body").toggleClass("sidebar-open");
        });
        $(document).on("click", "[data-sidebar-close]", function () {
            $("body").removeClass("sidebar-open");
        });
        $(document).on("keydown", function (e) {
            if (e.key === "Escape") { $("body").removeClass("sidebar-open"); }
        });
        // Keep the active entry in view inside the sidebar's own scroll area.
        var $activeLink = $(".app-sidebar .nav-link.active");
        if ($activeLink.length) {
            var box = $(".app-sidebar .sb-scroll")[0];
            if (box) {
                var linkBox = $activeLink[0].getBoundingClientRect();
                var areaBox = box.getBoundingClientRect();
                if (linkBox.bottom > areaBox.bottom - 20) {
                    box.scrollTop += linkBox.top - areaBox.top - box.clientHeight / 2;
                }
            }
        }

        /* ----- Public navbar: solid once the page scrolls ------------ */
        var $siteNav = $(".site-nav");
        var $toTop   = $(".back-to-top");
        function onScroll() {
            var y = window.scrollY || window.pageYOffset;
            $siteNav.toggleClass("is-solid", y > 40);
            $toTop.toggleClass("is-visible", y > 600);
        }
        if ($siteNav.length || $toTop.length) {
            onScroll();
            $(window).on("scroll", onScroll);
        }
        $siteNav.find(".navbar-collapse").on("show.bs.collapse", function () { $siteNav.addClass("is-solid"); })
                                         .on("hidden.bs.collapse", onScroll);
        $toTop.on("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

        /* ----- Hero background slideshow (uploaded images) ----------- */
        var $slides = $(".hero-slide");
        var $dots   = $(".hero-dots button");
        var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if ($slides.length > 1) {
            var current = 0, timer = null;
            var show = function (i) {
                current = (i + $slides.length) % $slides.length;
                $slides.removeClass("is-active").eq(current).addClass("is-active");
                $dots.removeClass("is-active").attr("aria-current", null)
                     .eq(current).addClass("is-active").attr("aria-current", "true");
            };
            var start = function () {
                if (reduceMotion) { return; }
                window.clearInterval(timer);
                timer = window.setInterval(function () { show(current + 1); }, 6500);
            };
            $dots.on("click", function () { show($(this).index()); start(); });
            start();
        }

        /* ----- Welcome video: play on cover click -------------------- */
        $(document).on("click", ".video-cover", function () {
            var $cover = $(this);
            var video  = $cover.siblings("video")[0];
            if (!video) { return; }
            $cover.addClass("is-hidden");
            video.setAttribute("controls", "controls");
            var p = video.play();
            if (p && p.catch) { p.catch(function () { $cover.removeClass("is-hidden"); }); }
        });
        $("video[data-welcome]").on("ended", function () {
            $(this).siblings(".video-cover").removeClass("is-hidden");
        });

        /* ----- Gallery lightbox ------------------------------------- */
        $(document).on("click", "[data-lightbox]", function () {
            var $m = $("#lightbox");
            $m.find("img").attr("src", $(this).data("lightbox")).attr("alt", $(this).data("caption") || "");
            $m.find(".lb-caption").text($(this).data("caption") || "");
            bootstrap.Modal.getOrCreateInstance($m[0]).show();
        });

        /* ----- Past contract photo viewer --------------------------- */
        $(document).on("click", "[data-contract]", function () {
            var c = $(this).data("contract");
            if (!c || !c.images || !c.images.length) { return; }
            var $m = $("#contractViewer");
            $m.find("#contractViewerTitle").text(c.title);
            $m.find(".cv-meta").text(c.meta || "");
            $m.find(".cv-text").text(c.text || "");
            var $inner = $m.find(".carousel-inner").empty();
            var $thumbs = $m.find(".cv-thumbs").empty();
            $.each(c.images, function (i, img) {
                var $item = $("<div class=\"carousel-item\">").toggleClass("active", i === 0);
                $item.append($("<img>").attr({ src: img.src, alt: img.caption || c.title }));
                if (img.caption) { $item.append($("<div class=\"carousel-caption\">").text(img.caption)); }
                $inner.append($item);
                $thumbs.append($("<button type=\"button\">").toggleClass("active", i === 0)
                    .attr({ "aria-label": "Photo " + (i + 1), "data-bs-target": "#contractCarousel", "data-bs-slide-to": i })
                    .css("background-image", "url(\"" + img.src + "\")"));
            });
            $m.find(".carousel-control-prev, .carousel-control-next").toggle(c.images.length > 1);
            bootstrap.Modal.getOrCreateInstance($m[0]).show();
            bootstrap.Carousel.getOrCreateInstance($("#contractCarousel")[0]).to(0);
        });
        $(document).on("slid.bs.carousel", "#contractCarousel", function (e) {
            $("#contractViewer .cv-thumbs button").removeClass("active").eq(e.to).addClass("active");
        });

        /* ----- File drop zones -------------------------------------- */
        $(".dropzone").each(function () {
            var $zone  = $(this);
            var $input = $zone.find("input[type=file]");
            var $name  = $zone.find(".dz-file span");
            var $title = $($zone.data("title-target") || "#__none");
            $input.on("change", function () {
                var f = this.files && this.files[0];
                $zone.toggleClass("has-file", !!f);
                if (f && this.files.length > 1) {
                    var total = 0;
                    for (var k = 0; k < this.files.length; k++) { total += this.files[k].size; }
                    $name.text(this.files.length + " files selected · " + (total / 1048576).toFixed(1) + " MB");
                } else if (f) {
                    var mb = (f.size / 1048576).toFixed(1);
                    $name.text(f.name + " · " + mb + " MB");
                    if ($title.length && !$.trim($title.val())) {
                        $title.val(f.name.replace(/.[^.]+$/, "").replace(/[_-]+/g, " "));
                    }
                }
            });
            $zone.on("dragenter dragover", function () { $zone.addClass("is-over"); })
                 .on("dragleave drop", function () { $zone.removeClass("is-over"); });
        });

        /* ----- Profile picture preview ------------------------------ */
        $("#profilepic").on("change", function () {
            var f = this.files && this.files[0];
            if (!f || f.type.indexOf("image/") !== 0) { return; }
            $("#avatarInitials").addClass("d-none");
            $("#avatarPreview").attr("src", URL.createObjectURL(f)).removeClass("d-none");
        });

        /* ----- Upload buttons show progress state ------------------- */
        $("form[data-upload-form]").on("submit", function () {
            if (this.checkValidity && !this.checkValidity()) { return; }
            $(this).find("[type=submit]").prop("disabled", true)
                   .html("<span class=\"spinner-border spinner-border-sm\"></span> Uploading&hellip;");
        });

        /* ----- Animated counters ------------------------------------ */
        $("[data-count-to]").each(function () {
            var el = this, target = parseInt($(el).data("count-to"), 10) || 0;
            if (reduceMotion || !("IntersectionObserver" in window)) { el.textContent = target; return; }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (!en.isIntersecting) { return; }
                    io.disconnect();
                    var t0 = null;
                    var step = function (ts) {
                        t0 = t0 || ts;
                        var k = Math.min(1, (ts - t0) / 1200);
                        el.textContent = Math.round(target * (1 - Math.pow(1 - k, 3)));
                        if (k < 1) { window.requestAnimationFrame(step); }
                    };
                    window.requestAnimationFrame(step);
                });
            });
            io.observe(el);
        });

        /* ----- Animate on scroll ------------------------------------ */
        if (window.AOS) {
            AOS.init({ duration: 700, easing: "ease-out-cubic", once: true, offset: 40, disable: reduceMotion });
        }

        /* ----- Print button ------------------------------------------ */
        $(document).on('click', '.btn-print', function (e) {
            e.preventDefault();
            window.print();
        });
    });

})(jQuery);

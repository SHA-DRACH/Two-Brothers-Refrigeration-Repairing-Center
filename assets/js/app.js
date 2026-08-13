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
        $('.acrms-sidebar .nav-link').each(function () {
            var href = ($(this).attr('href') || '').split('/').pop().split('?')[0];
            if (href && href === here && !$('.acrms-sidebar .nav-link.active').length) {
                $(this).addClass('active');
            }
        });

        /* ----- Print button ------------------------------------------ */
        $(document).on('click', '.btn-print', function (e) {
            e.preventDefault();
            window.print();
        });
    });

})(jQuery);

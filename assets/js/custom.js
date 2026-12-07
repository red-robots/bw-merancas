"use strict";

/**
 * Theme JS. jQuery, one ready block, event delegation via $(document).on().
 * Source lives here; gulp customJS compiles it to assets/js/custom.js + custom.min.js.
 */
jQuery(document).ready(function ($) {
  /* ---------- Mobile menu ----------
     Toggles body.open-mobile-menu; Escape closes it. */
  $(document).on('click', '.menu-toggle', function () {
    var open = $('body').toggleClass('open-mobile-menu').hasClass('open-mobile-menu');
    $(this).attr('aria-expanded', open ? 'true' : 'false');
  });
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape' && $('body').hasClass('open-mobile-menu')) {
      $('body').removeClass('open-mobile-menu');
      $('.menu-toggle').attr('aria-expanded', 'false').trigger('focus');
    }
  });

  /* ---------- Accordion (FAQs) ----------
     <button class="accordion__toggle js-accordion-toggle" aria-expanded="false" aria-controls="faq-1">
     <div id="faq-1" class="accordion__panel" hidden>
     /page/#faq-1 arrives with that panel open. */
  $(document).on('click', '.js-accordion-toggle', function () {
    var $btn = $(this);
    var open = $btn.attr('aria-expanded') !== 'true';
    $btn.attr('aria-expanded', open ? 'true' : 'false');
    $('#' + $btn.attr('aria-controls')).prop('hidden', !open);
  });
  if (window.location.hash) {
    $('.js-accordion-toggle[aria-controls="' + window.location.hash.slice(1).replace(/[^\w-]/g, '') + '"]').trigger('click');
  }

  /* ---------- Fade slider (testimonials) ----------
     .js-slider > .js-slide, with optional .js-slider-prev / -next arrows and
     .js-slider-dash indicators. Auto-advances; pauses on hover and focus. */
  $('.js-slider').each(function () {
    var $slider = $(this);
    var $slides = $slider.find('.js-slide');
    var $dashes = $slider.find('.js-slider-dash');
    var count = $slides.length;
    var current = 0;
    var timer = null;
    if (count < 2) {
      return;
    }
    function goTo(i) {
      current = (i + count) % count;
      $slides.removeClass('is-active').eq(current).addClass('is-active');
      $dashes.removeClass('is-active').eq(current).addClass('is-active');
    }
    function stop() {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    }
    function play() {
      stop();
      timer = setInterval(function () {
        goTo(current + 1);
      }, 7000);
    }
    $slider.on('click', '.js-slider-next', function () {
      goTo(current + 1);
      play();
    });
    $slider.on('click', '.js-slider-prev', function () {
      goTo(current - 1);
      play();
    });
    $slider.on('click', '.js-slider-dash', function () {
      goTo($(this).index());
      play();
    });
    $slider.on('mouseenter focusin', stop).on('mouseleave focusout', play);
    play();
  });

  /* ---------- Grantee list (parts-flexible/grantee_list.php) ----------
     Filters the server-rendered rows by name search, core interest and geography,
     and shows them in batches of data-per-page ("Show more"). */
  $('.js-grantees').each(function () {
    var $list = $(this);
    var perPage = parseInt($list.data('per-page'), 10) || 15;
    var limit = perPage;
    var $rows = $list.find('.js-grantee');
    var $search = $list.find('.js-grantees-search');
    var $interest = $list.find('.js-grantees-interest');
    var $geo = $list.find('.js-grantees-geo');
    var $status = $list.find('.js-grantees-status');
    var timer = null;
    function render() {
      var q = $.trim($search.val()).toLowerCase();
      var interest = $interest.val();
      var geo = $geo.val();
      var matches = 0;
      $rows.each(function () {
        var $r = $(this);
        var hit = (!interest || $r.data('interest') === interest) && (!geo || $r.data('geo') === geo) && (!q || String($r.data('name')).indexOf(q) !== -1);
        if (hit) {
          matches++;
        }
        $r.prop('hidden', !hit || matches > limit);
      });
      $list.find('.grantees__empty').prop('hidden', matches > 0);
      $list.find('.grantees__more').prop('hidden', matches <= limit);
      $list.find('.grantees__clear').prop('hidden', !(q || interest || geo));
      $list.toggleClass('is-empty', matches === 0);
      clearTimeout(timer);
      timer = setTimeout(function () {
        $status.text(matches === 1 ? '1 grantee found' : matches + ' grantees found');
      }, 400);
    }
    $search.on('input', function () {
      limit = perPage;
      render();
    });
    $interest.add($geo).on('change', function () {
      limit = perPage;
      render();
    });
    $list.on('click', '.js-grantees-more', function () {
      var shown = $rows.not('[hidden]').length;
      limit += perPage;
      render();
      // move keyboard focus to the first newly shown grantee
      $rows.not('[hidden]').eq(shown).find('a').first().trigger('focus');
    });
    $list.on('click', '.js-grantees-clear', function () {
      $search.val('');
      $interest.val('');
      $geo.val('');
      limit = perPage;
      render();
      $search.trigger('focus');
    });

    // Links can open the list pre-filtered: /grantees/?interest=education&geo=metro-atlanta
    var params = new URLSearchParams(window.location.search);
    if (params.get('interest') && $interest.find('option[value="' + params.get('interest').replace(/[^\w-]/g, '') + '"]').length) {
      $interest.val(params.get('interest'));
    }
    if (params.get('geo') && $geo.find('option[value="' + params.get('geo').replace(/[^\w-]/g, '') + '"]').length) {
      $geo.val(params.get('geo'));
    }
    render();
  });
});
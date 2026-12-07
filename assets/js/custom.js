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
});
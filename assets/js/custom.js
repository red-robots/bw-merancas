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

  /* ---------- Land bank map (parts-flexible/land_bank_map.php) ----------
     A numbered pin per site (data-sites), fitted to show them all. A card's
     "View on map" (.js-lb-show, data-site="3") jumps here zoomed in on that site;
     any other link to #map, or "Show all sites", goes back to the full view. */
  $('.js-lb-map').each(function () {
    if (typeof L === 'undefined') {
      return;
    }
    var el = this;
    var sites = $(el).data('sites') || [];
    var $all = $(el).siblings('.js-lb-all');
    var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var markers = {};
    var bounds = [];
    if (!sites.length) {
      return;
    }
    var map = L.map(el, {
      scrollWheelZoom: false,
      zoomSnap: 0.5
    });
    // OpenStreetMap's own tiles: free, no key (credit line required). Greyed in CSS (.lb-map).
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    function esc(s) {
      return $('<div>').text(s == null ? '' : String(s)).html();
    }
    $.each(sites, function (i, s) {
      var popup = '<p class="lb-popup__name">' + esc(s.name) + '</p>' + (s.acres ? '<p class="lb-popup__row"><span class="lb-popup__label">Acres</span>' + esc(s.acres) + '</p>' : '') + (s.pids ? '<p class="lb-popup__row"><span class="lb-popup__label">' + esc(s.pidLabel) + '</span>' + esc(s.pids) + '</p>' : '');
      var m = L.marker([s.lat, s.lng], {
        title: s.n + '. ' + s.name,
        alt: s.n + '. ' + s.name,
        riseOnHover: true,
        icon: L.divIcon({
          className: '',
          html: '<span class="lb-pin">' + s.n + '</span>',
          iconSize: [32, 32],
          iconAnchor: [16, 16],
          popupAnchor: [0, -14]
        })
      }).bindPopup(popup).addTo(map);
      m.on('popupopen', function () {
        $(m.getElement()).find('.lb-pin').addClass('is-active');
      });
      m.on('popupclose', function () {
        $(m.getElement()).find('.lb-pin').removeClass('is-active');
      });
      markers[s.n] = m;
      bounds.push([s.lat, s.lng]);
    });
    function showAll() {
      map.closePopup();
      if (bounds.length === 1) {
        map.setView(bounds[0], 14, {
          animate: !still
        });
      } else {
        map.fitBounds(bounds, {
          padding: [40, 40],
          animate: !still
        });
      }
      $all.prop('hidden', true);
    }
    function showSite(n) {
      var m = markers[n];
      if (!m) {
        showAll();
        return;
      }
      map.setView(m.getLatLng(), 15, {
        animate: !still
      });
      m.openPopup();
      $all.prop('hidden', false);
    }
    showAll();
    map.on('zoomend moveend', function () {
      // "Show all sites" appears once the visitor has zoomed or panned away from the full view
      if (map.getZoom() > map.getBoundsZoom(L.latLngBounds(bounds), false, L.point(80, 80))) {
        $all.prop('hidden', false);
      }
    });
    $all.on('click', showAll);
    $(document).on('click', 'a[href="#map"]', function () {
      var n = $(this).data('site');
      // let the page jump to the map first, then move the map
      setTimeout(function () {
        map.invalidateSize();
        if (n) {
          showSite(n);
        } else {
          showAll();
        }
        // phones: the map sits under the text, so bring the map itself into view
        var box = el.parentNode.getBoundingClientRect();
        if (box.bottom > window.innerHeight) {
          el.parentNode.scrollIntoView({
            block: 'center',
            behavior: still ? 'auto' : 'smooth'
          });
        }
      }, 50);
    });
  });

  /* ---------- Office map (parts-flexible/contact_form.php) ----------
     One pin at the office (data-lat / data-lng), with a popup and a directions link. */
  $('.js-office-map').each(function () {
    if (typeof L === 'undefined') {
      return;
    }
    var $el = $(this);
    var at = [parseFloat($el.data('lat')), parseFloat($el.data('lng'))];
    var map = L.map(this, {
      scrollWheelZoom: false
    }).setView(at, 15);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    var text = function text(s) {
      return $('<div>').text(s == null ? '' : String(s)).html();
    };
    var popup = '<p class="lb-popup__name">' + text($el.data('name')) + '</p>' + '<p class="lb-popup__row">' + text($el.data('address')).replace(/\n/g, '<br>') + '</p>' + '<p class="lb-popup__row"><a href="' + text($el.data('directions')) + '" target="_blank" rel="noopener">Get directions<span class="sr"> (opens in a new tab)</span></a></p>';
    L.marker(at, {
      title: $el.data('name'),
      alt: $el.data('name'),
      icon: L.divIcon({
        className: '',
        html: '<span class="lb-pin lb-pin--office"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"></path><circle cx="12" cy="9.5" r="2.5"></circle></svg></span>',
        iconSize: [44, 44],
        iconAnchor: [22, 22],
        popupAnchor: [0, -20]
      })
    }).bindPopup(popup).addTo(map);
    // the map box grows to match the form's height after load: keep the pin centered
    var moved = false;
    map.on('dragstart zoomstart', function () {
      moved = true;
    });
    if (window.ResizeObserver) {
      new ResizeObserver(function () {
        map.invalidateSize();
        if (!moved) {
          map.setView(at, 15, {
            animate: false
          });
        }
      }).observe(this);
    }
  });
});
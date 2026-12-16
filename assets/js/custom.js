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

  /* ---------- Scroll reveal ----------
     <section class="js-reveal"> … <div class="reveal" style="--reveal-i: 2">
     When the section's top is in view it gets .is-revealed and its .reveal items
     slide/fade in, staggered by --reveal-i (CSS in _components.scss). <html>.has-reveal
     is set in the head (inc/scripts.php) only when motion is OK. */
  if ($('html').hasClass('has-reveal')) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          revealObserver.unobserve(entry.target);
        }
      });
    }, {
      rootMargin: '0px 0px -15% 0px'
    }); // a margin, not a threshold: tall sections on phones still trigger
    $('.js-reveal').each(function () {
      revealObserver.observe(this);
    });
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
     any other link to #map, or "Show all sites", goes back to the full view.
     Google Maps when a key is set in Global Options → Maps (inc/land-bank.php loads it and
     fires 'bw:google-maps'); otherwise Leaflet + OpenStreetMap. */
  $('.js-lb-map').each(function () {
    var el = this;
    var sites = $(el).data('sites') || [];
    var $all = $(el).siblings('.js-lb-all');
    var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var engine = null; // { showAll(), showSite(n), resize() }
    if (!sites.length) {
      return;
    }
    function esc(s) {
      return $('<div>').text(s == null ? '' : String(s)).html();
    }
    function popupHtml(s) {
      return (s.granted ? '<p class="lb-popup__tag">&#10003; ' + esc(s.granted) + '</p>' : '') + '<p class="lb-popup__name">' + esc(s.name) + '</p>' + (s.acres ? '<p class="lb-popup__row"><span class="lb-popup__label">Acres</span>' + esc(s.acres) + '</p>' : '') + (s.pids ? '<p class="lb-popup__row"><span class="lb-popup__label">' + esc(s.pidLabel) + '</span>' + esc(s.pids) + '</p>' : '');
    }

    // Google Maps: Google's map, our purple numbered pins (HTML buttons), Google's info window.
    function googleEngine() {
      var gm = google.maps;
      var map = new gm.Map(el, {
        gestureHandling: 'cooperative',
        // page scrolls normally; Ctrl/two fingers to move the map
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: true,
        clickableIcons: false
      });
      var bounds = new gm.LatLngBounds();
      var info = new gm.InfoWindow();
      var pins = {};
      var busy = false; // true while the map moves because of our own code

      function Pin(s) {
        this.s = s;
        this.pos = new gm.LatLng(s.lat, s.lng);
        this.setMap(map);
      }
      Pin.prototype = new gm.OverlayView();
      Pin.prototype.onAdd = function () {
        var self = this;
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'lb-pin lb-pin--google' + (this.s.granted ? ' lb-pin--granted' : '');
        btn.textContent = this.s.n;
        btn.setAttribute('aria-label', this.s.n + '. ' + this.s.name);
        gm.OverlayView.preventMapHitsAndGesturesFrom(btn);
        btn.addEventListener('click', function () {
          open(self.s.n);
        });
        this.btn = btn;
        this.getPanes().overlayMouseTarget.appendChild(btn);
      };
      Pin.prototype.draw = function () {
        var p = this.getProjection().fromLatLngToDivPixel(this.pos);
        if (p && this.btn) {
          this.btn.style.left = p.x + 'px';
          this.btn.style.top = p.y + 'px';
        }
      };
      Pin.prototype.onRemove = function () {
        if (this.btn) {
          this.btn.remove();
        }
      };
      function open(n) {
        var pin = pins[n];
        $(el).find('.lb-pin').removeClass('is-active');
        $(pin.btn).addClass('is-active');
        info.setOptions({
          content: '<div class="lb-popup">' + popupHtml(pin.s) + '</div>',
          position: pin.pos,
          pixelOffset: new gm.Size(0, -18)
        });
        info.open({
          map: map
        });
      }
      info.addListener('closeclick', function () {
        $(el).find('.lb-pin').removeClass('is-active');
      });
      $.each(sites, function (i, s) {
        pins[s.n] = new Pin(s);
        bounds.extend(pins[s.n].pos);
      });
      function quietly(fn) {
        busy = true;
        fn();
        gm.event.addListenerOnce(map, 'idle', function () {
          busy = false;
        });
      }
      map.addListener('dragstart', function () {
        $all.prop('hidden', false);
      });
      map.addListener('zoom_changed', function () {
        if (!busy) {
          $all.prop('hidden', false);
        }
      });
      return {
        showAll: function showAll() {
          info.close();
          $(el).find('.lb-pin').removeClass('is-active');
          quietly(function () {
            if (sites.length === 1) {
              map.setCenter(bounds.getCenter());
              map.setZoom(14);
            } else {
              map.fitBounds(bounds, 40);
            }
          });
          $all.prop('hidden', true);
        },
        showSite: function showSite(n) {
          if (!pins[n]) {
            return false;
          }
          quietly(function () {
            map.setZoom(15);
            map.panTo(pins[n].pos);
          });
          open(n);
          $all.prop('hidden', false);
          return true;
        },
        resize: function resize() {}
      };
    }

    // Leaflet + OpenStreetMap (no key).
    function leafletEngine() {
      var markers = {};
      var bounds = [];
      var map = L.map(el, {
        scrollWheelZoom: false,
        zoomSnap: 0.25
      }); // quarter steps: the pins fill the smaller map
      // OpenStreetMap's own tiles: free, no key (credit line required). Greyed in CSS (.lb-map).
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      }).addTo(map);
      $(el).addClass('is-osm');
      $.each(sites, function (i, s) {
        var m = L.marker([s.lat, s.lng], {
          title: s.n + '. ' + s.name,
          alt: s.n + '. ' + s.name,
          riseOnHover: true,
          icon: L.divIcon({
            className: '',
            html: '<span class="lb-pin' + (s.granted ? ' lb-pin--granted' : '') + '">' + s.n + '</span>',
            iconSize: [32, 32],
            iconAnchor: [16, 16],
            popupAnchor: [0, -14]
          })
        }).bindPopup(popupHtml(s)).addTo(map);
        m.on('popupopen', function () {
          $(m.getElement()).find('.lb-pin').addClass('is-active');
        });
        m.on('popupclose', function () {
          $(m.getElement()).find('.lb-pin').removeClass('is-active');
        });
        markers[s.n] = m;
        bounds.push([s.lat, s.lng]);
      });
      map.on('zoomend moveend', function () {
        // "Show all sites" appears once the visitor has zoomed in past the full view
        if (map.getZoom() > map.getBoundsZoom(L.latLngBounds(bounds), false, L.point(80, 80))) {
          $all.prop('hidden', false);
        }
      });
      return {
        showAll: function showAll() {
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
        },
        showSite: function showSite(n) {
          var m = markers[n];
          if (!m) {
            return false;
          }
          map.setView(m.getLatLng(), 15, {
            animate: !still
          });
          m.openPopup();
          $all.prop('hidden', false);
          return true;
        },
        resize: function resize() {
          map.invalidateSize();
        }
      };
    }
    function start(make) {
      if (engine) {
        return;
      }
      engine = make();
      engine.showAll();
    }
    function startGoogle() {
      google.maps.importLibrary('maps').then(function () {
        start(googleEngine);
      });
    }
    if (el.getAttribute('data-provider') === 'google') {
      if (window.bellaworksGoogleMapsLoaded) {
        startGoogle();
      } else {
        document.addEventListener('bw:google-maps', startGoogle);
      }
    } else if (typeof L !== 'undefined') {
      start(leafletEngine);
    } else {
      return;
    }
    $all.on('click', function () {
      if (engine) {
        engine.showAll();
      }
    });
    $(document).on('click', 'a[href="#map"]', function () {
      var n = $(this).data('site');
      // let the page jump to the map first, then move the map
      setTimeout(function () {
        if (!engine) {
          return;
        }
        engine.resize();
        if (!(n && engine.showSite(n))) {
          engine.showAll();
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
});
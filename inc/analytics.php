<?php
/**
 * GA4 key events.
 *
 * The gtag.js base snippet itself is added site-wide by a header/footer
 * snippet plugin (e.g. WPCode / Insert Headers and Footers), not by the theme.
 * This file only adds the key events and keeps local + staging copies out of GA4.
 *
 *  - click_to_call : a tel: link tapped on a touch device, once per session.
 *                    Desktop "taps" are almost all crawlers clicking every link.
 *  - generate_lead : a Gravity Forms submission that GF did not flag as spam.
 *                    GF shows the confirmation for spam too, so the browser
 *                    only fires when the server has stamped the confirmation.
 *
 * SET ME per client: the GA4 measurement ID and the production host names.
 * In GA4, mark click_to_call and generate_lead as key events.
 *
 * @package bellaworks
 */

define( 'BW_GA4_ID', '' );                                         // e.g. 'G-XXXXXXXXXX'
define( 'BW_PRODUCTION_HOSTS', array( 'example.com', 'www.example.com' ) );

/**
 * Only production reports to GA4. Local and staging copies set Google's opt-out flag before gtag loads.
 */
function bellaworks_ga4_optout() {
	if ( ! BW_GA4_ID ) {
		return;
	}
	$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	if ( in_array( $host, BW_PRODUCTION_HOSTS, true ) ) {
		return;
	}
	echo '<script>window["ga-disable-' . esc_js( BW_GA4_ID ) . '"] = true;</script>' . "\n";
}
add_action( 'wp_head', 'bellaworks_ga4_optout', 1 );

/**
 * Mark a genuine (non-spam) submission for the lead event.
 *  - Message confirmations get a data-lead wrapper the footer script looks for.
 *  - Redirect / page confirmations cannot fire from the confirmation, so a short
 *    cookie asks the next page load to report it instead. Never both.
 */
function bellaworks_mark_lead( $confirmation, $form, $entry ) {
	if ( ! function_exists( 'rgar' ) || rgar( $entry, 'status' ) === 'spam' ) {
		return $confirmation;
	}
	$name = rgar( $form, 'title' );
	if ( is_array( $confirmation ) ) {
		setcookie( 'bw_lead', $form['id'] . '|' . $name, time() + 300, '/', '', is_ssl(), false );
		return $confirmation;
	}
	return sprintf(
		'<div data-lead="1" data-form-id="%s" data-form-name="%s">%s</div>',
		esc_attr( $form['id'] ),
		esc_attr( $name ),
		$confirmation
	);
}
add_filter( 'gform_confirmation', 'bellaworks_mark_lead', 10, 3 );

function bellaworks_ga4_events() {
	?>
<script>
(function () {
  if (typeof gtag !== 'function') return;

  // Phone taps: touch devices only, once per session.
  var isTouch = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href^="tel:"]');
    if (!a || !isTouch) return;
    try {
      if (sessionStorage.getItem('bw_called')) return;
      sessionStorage.setItem('bw_called', '1');
    } catch (_) {}
    gtag('event', 'click_to_call', {
      phone_number: a.getAttribute('href').replace('tel:', ''),
      link_text: a.textContent.trim()
    });
  });

  // Lead form.
  function lead(formId, formName, source) {
    gtag('event', 'generate_lead', { form_id: String(formId), form_name: formName || '', source: source });
  }
  if (window.jQuery) {
    jQuery(document).on('gform_confirmation_loaded', function (event, formId) {
      var marker = document.querySelector('[data-lead="1"][data-form-id="' + formId + '"]');
      if (!marker) return;
      lead(formId, marker.getAttribute('data-form-name'), 'confirmation');
    });
  }
  var m = document.cookie.match(/(?:^|; )bw_lead=([^;]*)/);
  if (m) {
    var parts = decodeURIComponent(m[1]).split('|');
    lead(parts[0], parts.slice(1).join('|'), 'redirect');
    document.cookie = 'bw_lead=; Max-Age=0; path=/';
  }
})();
</script>
	<?php
}
add_action( 'wp_footer', 'bellaworks_ga4_events', 100 );

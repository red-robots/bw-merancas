<?php
/**
 * 404.
 *
 * @package bellaworks
 */

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main" role="main">
		<section class="section page-body">
			<div class="wrapper wrapper--narrow">
				<h1 class="page-title"><?php esc_html_e( 'Page not found.', 'bellaworks' ); ?></h1>
				<div class="entry-content">
					<p><?php esc_html_e( "The page you're looking for has moved or no longer exists.", 'bellaworks' ); ?></p>
					<p><?php bellaworks_button( __( 'Back to home', 'bellaworks' ), home_url( '/' ) ); ?></p>
				</div>
			</div>
		</section>
	</main>
</div>

<?php get_footer(); ?>

<?php
/**
 * Default page template. Pages are built from sections the editor adds and
 * reorders in Pages → Edit → "Page Sections" (ACF flexible content, rendered by
 * parts/flexible-content.php). A page with no sections (Privacy Policy, simple
 * text pages) shows its title and the regular editor content.
 *
 * @package bellaworks
 */

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main" role="main">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php if ( function_exists( 'have_rows' ) && have_rows( 'flexible_content' ) ) : ?>
				<?php if ( ! bellaworks_has_hero() ) : ?>
					<header class="page-header">
						<div class="wrapper">
							<h1 class="page-title"><?php the_title(); ?></h1>
						</div>
					</header>
				<?php endif; ?>
				<?php get_template_part( 'parts/flexible-content' ); ?>
			<?php else : ?>
				<section class="section page-body">
					<div class="wrapper wrapper--narrow">
						<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
							<h1 class="page-title"><?php the_title(); ?></h1>
							<div class="entry-content"><?php the_content(); ?></div>
						</article>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</main>
</div>

<?php get_footer(); ?>

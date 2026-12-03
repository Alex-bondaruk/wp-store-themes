<?php
/**
 * Static front page: the page content is built from the theme's home patterns.
 *
 * @package Norm
 */

get_header();
?>
<main class="norm-main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();

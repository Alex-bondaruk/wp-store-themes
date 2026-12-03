<?php
/**
 * Archives: category, tag, author and date listings.
 *
 * @package Pure
 */

get_header();
?>
<main class="pure-container pure-page">
	<h1 class="pure-page__title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="pure-page__lead">', '</div>' ); ?>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();

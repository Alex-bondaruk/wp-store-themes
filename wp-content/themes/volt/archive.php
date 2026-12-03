<?php
/**
 * Archives: category, tag, author and date listings.
 *
 * @package Volt
 */

get_header();
?>
<main class="volt-container volt-page">
	<h1 class="volt-page__title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="volt-page__lead">', '</div>' ); ?>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();

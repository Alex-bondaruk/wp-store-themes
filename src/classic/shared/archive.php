<?php
/**
 * Archives: category, tag, author and date listings.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

get_header();
?>
<main class="{{p}}-container {{p}}-page">
	<h1 class="{{p}}-page__title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="{{p}}-page__lead">', '</div>' ); ?>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();

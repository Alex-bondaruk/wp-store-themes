<?php
/**
 * Site header: logo, menu, search, languages, cart.
 *
 * @package Pure
 */

namespace Pure\Theme;

$pure_cart_count       = cart_count();
$pure_has_search_panel = class_exists( '\StoreKit\Suggest' ) && current_theme_supports( 'storekit-search' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php icon_sprite(); ?>
<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'pure' ); ?></a>
<header class="pure-header">
	<div class="pure-container pure-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<div class="pure-header__logo pure-header__logo--image"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a class="pure-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php bloginfo( 'name' ); ?>
			</a>
		<?php endif; ?>

		<nav id="pure-nav" class="pure-header__nav" aria-label="<?php esc_attr_e( 'Main menu', 'pure' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => '',
					'menu_class'     => 'pure-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<div class="pure-header__tools">
			<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
				<ul class="pure-lang">
					<?php
					pll_the_languages(
						array(
							'show_wrapper'  => false,
							'show_flags'    => false,
							'show_labels'   => 'codes',
							'hide_if_empty' => false,
						)
					);
					?>
				</ul>
			<?php endif; ?>

			<a class="pure-header__action" href="<?php echo esc_url( home_url( '/?s=&post_type=product' ) ); ?>"<?php echo $pure_has_search_panel ? ' data-storekit-search-toggle="pure-search-panel"' : ''; ?>>
				<?php icon( 'search' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'pure' ); ?></span>
			</a>

			<?php if ( class_exists( '\StoreKit\Wishlist' ) ) : ?>
				<?php echo \StoreKit\Wishlist::counter( 'pure-header__action pure-wishlist' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin. ?>
			<?php endif; ?>

			<?php if ( function_exists( 'WC' ) ) : ?>
				<a class="pure-header__action pure-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php icon( 'bag' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'pure' ); ?></span>
					<span class="pure-cart__count" data-count="<?php echo esc_attr( (string) $pure_cart_count ); ?>"><?php echo esc_html( (string) $pure_cart_count ); ?></span>
				</a>
			<?php endif; ?>

			<button type="button" class="pure-header__action pure-header__toggle" aria-expanded="false" aria-controls="pure-nav">
				<?php icon( 'menu' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'pure' ); ?></span>
			</button>
		</div>
	</div>
	<?php if ( $pure_has_search_panel ) : ?>
		<div id="pure-search-panel" class="pure-container pure-header__search" data-storekit-search-panel hidden>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</header>
<div id="content">

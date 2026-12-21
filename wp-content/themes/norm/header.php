<?php
/**
 * Site header: utility strip, logo, search, menu, account, cart and the category pills.
 *
 * @package Norm
 */

namespace Norm\Theme;

$norm_cart_count = cart_count();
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
<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'norm' ); ?></a>
<header class="norm-header">
	<div class="norm-topbar">
		<div class="norm-container norm-topbar__inner">
			<?php $norm_phone = setting( 'phone' ); ?>
			<?php if ( '' !== $norm_phone ) : ?>
				<a class="norm-topbar__phone" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $norm_phone ) ); ?>"><?php echo esc_html( $norm_phone ); ?></a>
			<?php endif; ?>
			<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
				<ul class="norm-lang">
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
		</div>
	</div>

	<div class="norm-container norm-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<div class="norm-header__logo norm-header__logo--image"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a class="norm-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php bloginfo( 'name' ); ?>
			</a>
		<?php endif; ?>

		<?php get_search_form(); ?>

		<nav id="norm-nav" class="norm-header__nav" aria-label="<?php esc_attr_e( 'Main menu', 'norm' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => '',
					'menu_class'     => 'norm-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<div class="norm-header__tools">
			<?php if ( class_exists( '\StoreKit\Wishlist' ) ) : ?>
				<?php echo \StoreKit\Wishlist::counter( 'norm-header__action norm-wishlist' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin. ?>
			<?php endif; ?>

			<?php if ( function_exists( 'WC' ) ) : ?>
				<a class="norm-header__action" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php icon( 'user' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'My account', 'norm' ); ?></span>
				</a>

				<a class="norm-header__action norm-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php icon( 'bag' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'norm' ); ?></span>
					<span class="norm-cart__count" data-count="<?php echo esc_attr( (string) $norm_cart_count ); ?>"><?php echo esc_html( (string) $norm_cart_count ); ?></span>
				</a>
			<?php endif; ?>

			<button type="button" class="norm-header__action norm-header__toggle" aria-expanded="false" aria-controls="norm-nav">
				<?php icon( 'menu' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'norm' ); ?></span>
			</button>
		</div>
	</div>

	<?php category_pills(); ?>
</header>
<div id="content">

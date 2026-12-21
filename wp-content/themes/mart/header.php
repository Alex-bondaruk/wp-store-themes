<?php
/**
 * Site header: utility strip, logo, search, account, cart and the main menu bar.
 *
 * @package Mart
 */

namespace Mart\Theme;

$mart_cart_count = cart_count();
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
<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'mart' ); ?></a>
<header class="mart-header">
	<div class="mart-topbar">
		<div class="mart-container mart-topbar__inner">
			<?php
			// A delivery promise is the shop's own to make: change the text, or return '' to hide the note.
			$mart_note = (string) apply_filters( 'mart_topbar_note', __( 'Free delivery on all orders', 'mart' ) );
			?>
			<?php if ( '' !== $mart_note ) : ?>
				<span class="mart-topbar__note"><?php echo esc_html( $mart_note ); ?></span>
			<?php endif; ?>
			<?php $mart_phone = setting( 'phone' ); ?>
			<?php if ( '' !== $mart_phone ) : ?>
				<a class="mart-topbar__phone" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $mart_phone ) ); ?>"><?php echo esc_html( $mart_phone ); ?></a>
			<?php endif; ?>
			<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
				<ul class="mart-lang">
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

	<div class="mart-container mart-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<div class="mart-header__logo mart-header__logo--image"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a class="mart-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php bloginfo( 'name' ); ?>
			</a>
		<?php endif; ?>

		<?php get_search_form(); ?>

		<div class="mart-header__tools">
			<?php if ( class_exists( '\StoreKit\Wishlist' ) ) : ?>
				<?php echo \StoreKit\Wishlist::counter( 'mart-header__action mart-wishlist' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin. ?>
			<?php endif; ?>

			<?php if ( function_exists( 'WC' ) ) : ?>
				<a class="mart-header__action" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php icon( 'user' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'My account', 'mart' ); ?></span>
				</a>

				<a class="mart-header__action mart-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php icon( 'bag' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'mart' ); ?></span>
					<span class="mart-cart__count" data-count="<?php echo esc_attr( (string) $mart_cart_count ); ?>"><?php echo esc_html( (string) $mart_cart_count ); ?></span>
				</a>
			<?php endif; ?>

			<button type="button" class="mart-header__action mart-header__toggle" aria-expanded="false" aria-controls="mart-nav">
				<?php icon( 'menu' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'mart' ); ?></span>
			</button>
		</div>
	</div>

	<nav id="mart-nav" class="mart-header__nav" aria-label="<?php esc_attr_e( 'Main menu', 'mart' ); ?>">
		<div class="mart-container">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => '',
					'menu_class'     => 'mart-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>
	</nav>
</header>
<div id="content">

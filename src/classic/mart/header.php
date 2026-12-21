<?php
/**
 * Site header: utility strip, logo, search, account, cart and the main menu bar.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

namespace {{P}}\Theme;

${{p}}_cart_count = cart_count();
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
<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', '{{p}}' ); ?></a>
<header class="{{p}}-header">
	<div class="{{p}}-topbar">
		<div class="{{p}}-container {{p}}-topbar__inner">
			<?php
			// A delivery promise is the shop's own to make: change the text, or return '' to hide the note.
			${{p}}_note = (string) apply_filters( '{{p}}_topbar_note', __( 'Free delivery on all orders', '{{p}}' ) );
			?>
			<?php if ( '' !== ${{p}}_note ) : ?>
				<span class="{{p}}-topbar__note"><?php echo esc_html( ${{p}}_note ); ?></span>
			<?php endif; ?>
			<?php ${{p}}_phone = setting( 'phone' ); ?>
			<?php if ( '' !== ${{p}}_phone ) : ?>
				<a class="{{p}}-topbar__phone" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', ${{p}}_phone ) ); ?>"><?php echo esc_html( ${{p}}_phone ); ?></a>
			<?php endif; ?>
			<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
				<ul class="{{p}}-lang">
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

	<div class="{{p}}-container {{p}}-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<div class="{{p}}-header__logo {{p}}-header__logo--image"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a class="{{p}}-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php bloginfo( 'name' ); ?>
			</a>
		<?php endif; ?>

		<?php get_search_form(); ?>

		<div class="{{p}}-header__tools">
			<?php if ( class_exists( '\StoreKit\Wishlist' ) ) : ?>
				<?php echo \StoreKit\Wishlist::counter( '{{p}}-header__action {{p}}-wishlist' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin. ?>
			<?php endif; ?>

			<?php if ( function_exists( 'WC' ) ) : ?>
				<a class="{{p}}-header__action" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php icon( 'user' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'My account', '{{p}}' ); ?></span>
				</a>

				<a class="{{p}}-header__action {{p}}-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php icon( 'bag' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', '{{p}}' ); ?></span>
					<span class="{{p}}-cart__count" data-count="<?php echo esc_attr( (string) ${{p}}_cart_count ); ?>"><?php echo esc_html( (string) ${{p}}_cart_count ); ?></span>
				</a>
			<?php endif; ?>

			<button type="button" class="{{p}}-header__action {{p}}-header__toggle" aria-expanded="false" aria-controls="{{p}}-nav">
				<?php icon( 'menu' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', '{{p}}' ); ?></span>
			</button>
		</div>
	</div>

	<nav id="{{p}}-nav" class="{{p}}-header__nav" aria-label="<?php esc_attr_e( 'Main menu', '{{p}}' ); ?>">
		<div class="{{p}}-container">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => '',
					'menu_class'     => '{{p}}-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>
	</nav>
</header>
<div id="content">

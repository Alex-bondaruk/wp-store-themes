<?php
/**
 * Site header: logo, menu, languages, cart.
 *
 * @package Pure
 */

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
<header class="pure-header">
	<div class="pure-container pure-header__inner">
		<a class="pure-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php bloginfo( 'name' ); ?>
		</a>

		<nav class="pure-header__nav" aria-label="<?php esc_attr_e( 'Main menu', 'pure' ); ?>">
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

			<?php if ( function_exists( 'WC' ) ) : ?>
				<a class="pure-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php esc_html_e( 'Cart', 'pure' ); ?>
					<span class="pure-cart__count"><?php echo esc_html( (string) WC()->cart->get_cart_contents_count() ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>

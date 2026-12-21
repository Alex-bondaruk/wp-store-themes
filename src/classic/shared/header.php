<?php
/**
 * Site header: logo, menu, search, languages, cart.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

namespace {{P}}\Theme;

${{p}}_cart_count       = cart_count();
${{p}}_has_search_panel = class_exists( '\StoreKit\Suggest' ) && current_theme_supports( 'storekit-search' );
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
	<div class="{{p}}-container {{p}}-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<div class="{{p}}-header__logo {{p}}-header__logo--image"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a class="{{p}}-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php bloginfo( 'name' ); ?>
			</a>
		<?php endif; ?>

		<nav id="{{p}}-nav" class="{{p}}-header__nav" aria-label="<?php esc_attr_e( 'Main menu', '{{p}}' ); ?>">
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
		</nav>

		<div class="{{p}}-header__tools">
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

			<a class="{{p}}-header__action" href="<?php echo esc_url( home_url( '/?s=&post_type=product' ) ); ?>"<?php echo ${{p}}_has_search_panel ? ' data-storekit-search-toggle="{{p}}-search-panel"' : ''; ?>>
				<?php icon( 'search' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search', '{{p}}' ); ?></span>
			</a>

			<?php if ( class_exists( '\StoreKit\Wishlist' ) ) : ?>
				<?php echo \StoreKit\Wishlist::counter( '{{p}}-header__action {{p}}-wishlist' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin. ?>
			<?php endif; ?>

			<?php if ( function_exists( 'WC' ) ) : ?>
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
	<?php if ( ${{p}}_has_search_panel ) : ?>
		<div id="{{p}}-search-panel" class="{{p}}-container {{p}}-header__search" data-storekit-search-panel hidden>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</header>
<div id="content">

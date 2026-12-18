<?php
/**
 * Catalog filters: a plain GET form for price, category and attributes on the shop and category pages.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the filter form and the active filters. The filtering itself is WooCommerce's own query (spec 0013).
 */
class Filters {

	public const THEME_SUPPORT = 'storekit-filters';
	public const HANDLE        = 'storekit-filters';

	/**
	 * Registers the shortcode, the request clean-up and the places where classic themes show the form.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_filters', array( self::class, 'render' ) );
		add_action( 'template_redirect', array( self::class, 'clean_request' ) );
		add_action( 'woocommerce_before_shop_loop', array( self::class, 'print_form' ), 5 );
		add_action( 'woocommerce_no_products_found', array( self::class, 'print_no_results' ), 20 );
		add_filter( 'wp_robots', array( self::class, 'robots' ) );
	}

	/**
	 * Whether the current page is one that can be filtered.
	 *
	 * @return bool
	 */
	private static function is_filterable_page(): bool {
		return function_exists( 'is_shop' ) && ( is_shop() || is_product_category() );
	}

	/**
	 * Address of the current list without any filter.
	 *
	 * @return string
	 */
	private static function base_url(): string {
		if ( is_product_category() ) {
			$link = get_term_link( get_queried_object() );
			if ( is_string( $link ) ) {
				return $link;
			}
		}
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	}

	/**
	 * Global attributes whose terms are used by published products, as taxonomy => label and terms.
	 *
	 * @return array<string, array{label: string, terms: array<string, string>}>
	 */
	public static function attributes(): array {
		$key    = 'storekit_filter_terms_' . md5( (string) get_lastpostmodified( 'gmt', 'product' ) . get_locale() );
		$cached = get_transient( $key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$attributes = array();
		foreach ( wc_get_attribute_taxonomies() as $attribute ) {
			$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
			if ( ! taxonomy_exists( $taxonomy ) ) {
				continue;
			}
			$terms = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => true,
				)
			);
			if ( ! is_array( $terms ) || ! $terms ) {
				continue;
			}
			$list = array();
			foreach ( $terms as $term ) {
				$list[ $term->slug ] = $term->name;
			}
			$attributes[ $taxonomy ] = array(
				'label' => wc_attribute_label( $taxonomy ),
				'terms' => $list,
			);
		}
		set_transient( $key, $attributes, DAY_IN_SECONDS );
		return $attributes;
	}

	/**
	 * The filters of the current request, read through WooCommerce and validated.
	 *
	 * @return array{min: string, max: string, cat: string, attrs: array<string, string[]>}
	 */
	public static function state(): array {
		// Read only; every value is cleaned before use.
		$read  = static function ( string $key ): string {
			// phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$value = isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? wc_clean( wp_unslash( $_GET[ $key ] ) ) : '';
			// phpcs:enable
			return is_string( $value ) ? $value : '';
		};
		$min   = $read( 'min_price' );
		$max   = $read( 'max_price' );
		$attrs = array();
		foreach ( \WC_Query::get_layered_nav_chosen_attributes() as $taxonomy => $data ) {
			$attrs[ $taxonomy ] = array_map( 'sanitize_title', (array) $data['terms'] );
		}
		return array(
			'min'   => is_numeric( $min ) ? $min : '',
			'max'   => is_numeric( $max ) ? $max : '',
			'cat'   => is_shop() ? sanitize_title( $read( 'product_cat' ) ) : '',
			'attrs' => $attrs,
		);
	}

	/**
	 * Address that applies a state to the current list. Arguments WooCommerce reads, nothing else.
	 *
	 * @param array{min: string, max: string, cat: string, attrs: array<string, string[]>} $state Filters.
	 * @param array<string, string>                                                        $carry Other arguments to keep.
	 * @return string
	 */
	public static function url_for( array $state, array $carry = array() ): string {
		$args = $carry;
		if ( '' !== $state['min'] ) {
			$args['min_price'] = $state['min'];
		}
		if ( '' !== $state['max'] ) {
			$args['max_price'] = $state['max'];
		}
		if ( '' !== $state['cat'] ) {
			$args['product_cat'] = $state['cat'];
		}
		foreach ( $state['attrs'] as $taxonomy => $slugs ) {
			if ( $slugs ) {
				$name                          = substr( $taxonomy, 3 );
				$args[ 'filter_' . $name ]     = implode( ',', $slugs );
				$args[ 'query_type_' . $name ] = 'or';
			}
		}
		// Sorting stays when filters change.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['orderby'] ) && is_string( $_GET['orderby'] ) ) {
			$args['orderby'] = sanitize_key( wp_unslash( $_GET['orderby'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}
		return add_query_arg( $args, self::base_url() );
	}

	/**
	 * The arguments of a request that a redirect to the clean address must keep: everything that is not a filter
	 * argument this class rebuilds (price, category, attributes, page number, sorting). WooCommerce's own
	 * arguments (the rating filter) and campaign tags (utm_*) are not ours to drop.
	 *
	 * @param array<mixed> $query The request arguments.
	 * @return array<string, string>
	 */
	public static function carried_args( array $query ): array {
		$own   = array( 'min_price', 'max_price', 'product_cat', 'paged', 'orderby' );
		$carry = array();
		foreach ( $query as $key => $value ) {
			if ( ! is_string( $key ) || ! is_string( $value ) || in_array( $key, $own, true ) ) {
				continue;
			}
			if ( 0 === strpos( $key, 'filter_' ) || 0 === strpos( $key, 'query_type_' ) ) {
				continue;
			}
			$carry[ sanitize_key( $key ) ] = sanitize_text_field( wp_unslash( $value ) );
		}
		return $carry;
	}

	/**
	 * The form sends checkboxes as arrays and empty fields; WooCommerce wants comma lists. Redirect to the clean form.
	 *
	 * @return void
	 */
	public static function clean_request(): void {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! self::is_filterable_page() ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$query = $_GET;
		$dirty = false;
		$state = array(
			'min'   => '',
			'max'   => '',
			'cat'   => '',
			'attrs' => array(),
		);
		foreach ( array(
			'min_price' => 'min',
			'max_price' => 'max',
		) as $arg => $field ) {
			if ( isset( $query[ $arg ] ) ) {
				$value = is_string( $query[ $arg ] ) ? trim( wp_unslash( $query[ $arg ] ) ) : '';
				if ( '' === $value || ! is_numeric( $value ) ) {
					$dirty = true;
				} else {
					$state[ $field ] = $value;
				}
			}
		}
		if ( isset( $query['product_cat'] ) ) {
			$cat = is_string( $query['product_cat'] ) ? sanitize_title( wp_unslash( $query['product_cat'] ) ) : '';
			if ( '' === $cat ) {
				$dirty = true;
			}
			$state['cat'] = $cat;
		}
		foreach ( $query as $key => $value ) {
			if ( ! is_string( $key ) || 0 !== strpos( $key, 'filter_' ) ) {
				continue;
			}
			$taxonomy = wc_attribute_taxonomy_name( substr( $key, 7 ) );
			if ( ! taxonomy_exists( $taxonomy ) ) {
				continue;
			}
			if ( is_array( $value ) ) {
				$dirty = true;
			}
			$slugs = array_filter( array_map( 'sanitize_title', array_map( 'strval', array_filter( (array) $value, 'is_scalar' ) ) ) );
			if ( is_string( $value ) ) {
				$slugs = array_filter( array_map( 'sanitize_title', explode( ',', wp_unslash( $value ) ) ) );
			}
			if ( $slugs ) {
				$state['attrs'][ $taxonomy ] = array_values( array_unique( $slugs ) );
			} else {
				$dirty = true;
			}
		}
		if ( $dirty ) {
			wp_safe_redirect( self::url_for( $state, self::carried_args( $query ) ), 302 );
			exit;
		}
	}

	/**
	 * Filtered lists are near-duplicates of the plain list: keep them out of search results.
	 *
	 * @param array<string, bool|string> $robots Robots directives.
	 * @return array<string, bool|string>
	 */
	public static function robots( array $robots ): array {
		if ( current_theme_supports( self::THEME_SUPPORT ) && self::is_filterable_page() && self::is_active( self::state() ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
			unset( $robots['max-image-preview'] );
		}
		return $robots;
	}

	/**
	 * Prints the form where WooCommerce lists products (classic themes).
	 *
	 * @return void
	 */
	public static function print_form(): void {
		echo self::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
	}

	/**
	 * Prints the no-results message where WooCommerce fires its classic hook.
	 *
	 * @return void
	 */
	public static function print_no_results(): void {
		echo self::no_results(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in no_results().
	}

	/**
	 * Tells the visitor that filters hide every product, with a way back; empty when no filter is set.
	 *
	 * @return string
	 */
	public static function no_results(): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! self::is_filterable_page() || ! self::is_active( self::state() ) ) {
			return '';
		}
		$clear = self::url_for(
			array(
				'min'   => '',
				'max'   => '',
				'cat'   => '',
				'attrs' => array(),
			)
		);
		ob_start();
		?>
		<p class="storekit-filters__none"><?php esc_html_e( 'No products match these filters.', 'store-kit' ); ?>
			<a href="<?php echo esc_url( $clear ); ?>"><?php esc_html_e( 'Clear all filters', 'store-kit' ); ?></a></p>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Whether any filter is set.
	 *
	 * @param array{min: string, max: string, cat: string, attrs: array<string, string[]>} $state Filters.
	 * @return bool
	 */
	private static function is_active( array $state ): bool {
		return '' !== $state['min'] || '' !== $state['max'] || '' !== $state['cat'] || (bool) array_filter( $state['attrs'] );
	}

	/**
	 * The active filters as removable items: label and the address without that filter.
	 *
	 * @param array{min: string, max: string, cat: string, attrs: array<string, string[]>} $state Filters.
	 * @return array<int, array{label: string, url: string}>
	 */
	private static function chips( array $state ): array {
		$chips = array();
		if ( '' !== $state['min'] ) {
			/* translators: %s: price. */
			$label   = sprintf( __( 'Price from %s', 'store-kit' ), wp_strip_all_tags( wc_price( (float) $state['min'] ) ) );
			$chips[] = array(
				'label' => $label,
				'url'   => self::url_for( array_merge( $state, array( 'min' => '' ) ) ),
			);
		}
		if ( '' !== $state['max'] ) {
			/* translators: %s: price. */
			$label   = sprintf( __( 'Price up to %s', 'store-kit' ), wp_strip_all_tags( wc_price( (float) $state['max'] ) ) );
			$chips[] = array(
				'label' => $label,
				'url'   => self::url_for( array_merge( $state, array( 'max' => '' ) ) ),
			);
		}
		if ( '' !== $state['cat'] ) {
			$term    = get_term_by( 'slug', $state['cat'], 'product_cat' );
			$chips[] = array(
				'label' => $term instanceof \WP_Term ? $term->name : $state['cat'],
				'url'   => self::url_for( array_merge( $state, array( 'cat' => '' ) ) ),
			);
		}
		foreach ( $state['attrs'] as $taxonomy => $slugs ) {
			foreach ( $slugs as $slug ) {
				$term  = get_term_by( 'slug', $slug, $taxonomy );
				$rest  = array_values( array_diff( $slugs, array( $slug ) ) );
				$attrs = $state['attrs'];
				if ( $rest ) {
					$attrs[ $taxonomy ] = $rest;
				} else {
					unset( $attrs[ $taxonomy ] );
				}
				$chips[] = array(
					'label' => wc_attribute_label( $taxonomy ) . ': ' . ( $term instanceof \WP_Term ? $term->name : $slug ),
					'url'   => self::url_for( array_merge( $state, array( 'attrs' => $attrs ) ) ),
				);
			}
		}
		return $chips;
	}

	/**
	 * Loads the small script that opens the panel at wide widths.
	 *
	 * @return void
	 */
	private static function enqueue(): void {
		wp_enqueue_script(
			self::HANDLE,
			plugins_url( 'assets/js/filters.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array(),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	/**
	 * The filter panel markup; empty when the theme has not opted in or the page is not a product list.
	 *
	 * @return string
	 */
	public static function render(): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! self::is_filterable_page() ) {
			return '';
		}
		self::enqueue();
		$state      = self::state();
		$active     = self::is_active( $state );
		$chips      = self::chips( $state );
		$attributes = self::attributes();
		$categories = is_shop() ? get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => 0,
			)
		) : array();
		$clear      = self::url_for(
			array(
				'min'   => '',
				'max'   => '',
				'cat'   => '',
				'attrs' => array(),
			)
		);
		ob_start();
		?>
		<details class="storekit-filters" data-storekit-filters<?php echo $active ? ' open' : ''; ?>>
			<summary class="storekit-filters__summary"><?php esc_html_e( 'Filters', 'store-kit' ); ?></summary>
			<?php if ( $chips ) : ?>
				<div class="storekit-filters__active">
					<p class="storekit-filters__active-title"><?php esc_html_e( 'Active filters', 'store-kit' ); ?></p>
					<ul class="storekit-filters__chips">
						<?php foreach ( $chips as $chip ) : ?>
							<li><a class="storekit-filters__chip" href="<?php echo esc_url( $chip['url'] ); ?>"><?php echo esc_html( $chip['label'] ); ?> <span aria-hidden="true">&times;</span><span class="screen-reader-text"><?php esc_html_e( '(remove filter)', 'store-kit' ); ?></span></a></li>
						<?php endforeach; ?>
					</ul>
					<a class="storekit-filters__clear" href="<?php echo esc_url( $clear ); ?>"><?php esc_html_e( 'Clear all filters', 'store-kit' ); ?></a>
				</div>
			<?php endif; ?>
			<form class="storekit-filters__form" method="get" action="<?php echo esc_url( self::base_url() ); ?>">
				<?php
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				if ( isset( $_GET['orderby'] ) && is_string( $_GET['orderby'] ) ) :
					?>
					<input type="hidden" name="orderby" value="<?php echo esc_attr( sanitize_key( wp_unslash( $_GET['orderby'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>">
				<?php endif; ?>
				<fieldset class="storekit-filters__group">
					<legend><?php esc_html_e( 'Price', 'store-kit' ); ?></legend>
					<label class="storekit-filters__field">
						<span><?php esc_html_e( 'Minimum price', 'store-kit' ); ?></span>
						<input type="number" name="min_price" min="0" step="any" inputmode="decimal" value="<?php echo esc_attr( $state['min'] ); ?>">
					</label>
					<label class="storekit-filters__field">
						<span><?php esc_html_e( 'Maximum price', 'store-kit' ); ?></span>
						<input type="number" name="max_price" min="0" step="any" inputmode="decimal" value="<?php echo esc_attr( $state['max'] ); ?>">
					</label>
				</fieldset>
				<?php if ( is_array( $categories ) && $categories ) : ?>
					<fieldset class="storekit-filters__group">
						<legend><?php esc_html_e( 'Category', 'store-kit' ); ?></legend>
						<label class="storekit-filters__option"><input type="radio" name="product_cat" value="" <?php checked( '', $state['cat'] ); ?>> <span><?php esc_html_e( 'All categories', 'store-kit' ); ?></span></label>
						<?php foreach ( $categories as $category ) : ?>
							<label class="storekit-filters__option"><input type="radio" name="product_cat" value="<?php echo esc_attr( $category->slug ); ?>" <?php checked( $category->slug, $state['cat'] ); ?>> <span><?php echo esc_html( $category->name ); ?></span></label>
						<?php endforeach; ?>
					</fieldset>
				<?php endif; ?>
				<?php foreach ( $attributes as $taxonomy => $attribute ) : ?>
					<fieldset class="storekit-filters__group">
						<legend><?php echo esc_html( $attribute['label'] ); ?></legend>
						<?php foreach ( $attribute['terms'] as $slug => $name ) : ?>
							<label class="storekit-filters__option"><input type="checkbox" name="filter_<?php echo esc_attr( substr( $taxonomy, 3 ) ); ?>[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $state['attrs'][ $taxonomy ] ?? array(), true ) ); ?>> <span><?php echo esc_html( $name ); ?></span></label>
						<?php endforeach; ?>
					</fieldset>
				<?php endforeach; ?>
				<button type="submit" class="storekit-filters__apply"><?php esc_html_e( 'Apply filters', 'store-kit' ); ?></button>
			</form>
		</details>
		<?php
		return (string) ob_get_clean();
	}
}

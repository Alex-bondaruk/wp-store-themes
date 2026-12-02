<?php
// Polylang languages from project.conf (passed as environment variables).
// Run via scripts/configure.sh. Idempotent.

$languages = PLL()->model->languages;
$wanted    = array(
	array(
		'locale'     => getenv( 'DEFAULT_LOCALE' ),
		'slug'       => getenv( 'DEFAULT_LANG' ),
		'name'       => getenv( 'DEFAULT_LANG_NAME' ),
		'term_group' => 0,
		'flag'       => getenv( 'DEFAULT_LANG_FLAG' ),
	),
	array(
		'locale'     => getenv( 'SECOND_LOCALE' ),
		'slug'       => getenv( 'SECOND_LANG' ),
		'name'       => getenv( 'SECOND_LANG_NAME' ),
		'term_group' => 1,
		'flag'       => getenv( 'SECOND_LANG_FLAG' ),
	),
);

foreach ( $wanted as $args ) {
	if ( $languages->get( $args['slug'] ) ) {
		echo "Language {$args['slug']} already exists.\n";
		continue;
	}
	$result = $languages->add( $args );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	echo "Added language {$args['slug']}.\n";
}

PLL()->model->options['default_lang'] = getenv( 'DEFAULT_LANG' );
PLL()->model->options['force_lang']   = 1; // Second language under /<slug>/ in the URL path.
PLL()->model->options['hide_default'] = 1; // Default language without a prefix.
update_option( 'polylang', PLL()->model->options->get_all() ?? get_option( 'polylang' ) );
echo 'Default language: ' . getenv( 'DEFAULT_LANG' ) . ".\n";

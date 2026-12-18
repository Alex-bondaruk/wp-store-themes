( function () {
	const themes = [
		{
			id: 'pure',
			name: 'Pure',
			text: 'Clean and minimal, light. A calm presentation that suits almost any catalog.',
		},
		{
			id: 'volt',
			name: 'Volt',
			text: 'Dark and high contrast with an animated hero. For technology and gaming.',
		},
		{
			id: 'folio',
			name: 'Folio',
			text: 'Warm editorial look with a serif headline. For lifestyle and design brands.',
		},
		{
			id: 'mart',
			name: 'Mart',
			text: 'Dense marketplace: wide search and a category list beside many products.',
		},
		{
			id: 'norm',
			name: 'Norm',
			text: 'Utility classic: category pills, a photo mosaic and stock notes.',
		},
		{
			id: 'frame',
			name: 'Frame',
			text: 'Block theme: the Pure look built with the Site Editor and WooCommerce Blocks.',
		},
	];
	const pages = [
		[ 'home', 'Home' ],
		[ 'catalog', 'Catalog' ],
		[ 'product', 'Product' ],
		[ 'cart', 'Cart' ],
		[ 'checkout', 'Checkout' ],
		[ 'contacts', 'Contacts' ],
	];
	const sizes = window.GALLERY_IMAGES || {};
	const state = { theme: 'pure', device: 'desktop' };

	const themesBox = document.getElementById( 'themes' );
	const shots = document.getElementById( 'shots' );
	const note = document.getElementById( 'theme-note' );
	const deviceButtons = document.querySelectorAll( '#devices button' );

	function readHash() {
		const [ theme, device ] = window.location.hash
			.replace( '#', '' )
			.split( '/' );
		if ( themes.some( ( t ) => t.id === theme ) ) {
			state.theme = theme;
		}
		if ( 'desktop' === device || 'mobile' === device ) {
			state.device = device;
		}
	}

	function render() {
		const current = themes.find( ( t ) => t.id === state.theme );
		themesBox.querySelectorAll( 'button' ).forEach( ( button ) => {
			button.setAttribute(
				'aria-pressed',
				String( button.dataset.theme === state.theme )
			);
		} );
		deviceButtons.forEach( ( button ) => {
			button.setAttribute(
				'aria-pressed',
				String( button.dataset.device === state.device )
			);
		} );
		note.textContent = current.text;

		shots.className = 'shots shots--' + state.device;
		shots.textContent = '';
		pages.forEach( ( [ key, label ] ) => {
			const size = ( sizes[ state.theme ] || {} )[
				key + '-' + state.device
			];
			if ( ! size ) {
				return;
			}
			const figure = document.createElement( 'figure' );
			const img = document.createElement( 'img' );
			img.src =
				'img/' + state.theme + '/' + key + '-' + state.device + '.webp';
			img.alt =
				current.name +
				' theme, ' +
				label.toLowerCase() +
				' page on ' +
				state.device;
			img.width = size[ 0 ];
			img.height = size[ 1 ];
			img.loading = 'lazy';
			img.decoding = 'async';
			const caption = document.createElement( 'figcaption' );
			caption.textContent = label;
			figure.append( caption, img );
			shots.append( figure );
		} );
	}

	function select( theme, device ) {
		state.theme = theme || state.theme;
		state.device = device || state.device;
		window.history.replaceState(
			null,
			'',
			'#' + state.theme + '/' + state.device
		);
		render();
	}

	themes.forEach( ( theme ) => {
		const button = document.createElement( 'button' );
		button.type = 'button';
		button.dataset.theme = theme.id;
		button.textContent = theme.name;
		button.addEventListener( 'click', () => select( theme.id ) );
		themesBox.append( button );
	} );
	deviceButtons.forEach( ( button ) => {
		button.addEventListener( 'click', () =>
			select( null, button.dataset.device )
		);
	} );

	readHash();
	render();
} )();

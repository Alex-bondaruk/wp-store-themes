// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// Spec: docs/specs/0007-contact-form.md (S0007-AC1, S0007-AC2, S0007-AC4, S0007-AC6, S0007-AC7).
// A valid submission counts against the per-address rate limit, so sending is checked once per run in
// tests/e2e/mail.spec.js (with the mail catcher) and by unit tests; this file covers everything else.
const pages = [
	[ 'uk', '/contacts/', /Ваше ім.я/ ],
	[ 'en', '/en/contacts-en/', /Your name/ ],
];

for ( const [ lang, path, nameLabel ] of pages ) {
	test.describe( `contact form (${ lang })`, () => {
		test( `S0007-AC1: ${ path } shows a form with labelled fields`, async ( {
			page,
		} ) => {
			await page.goto( path );
			const form = page.locator( 'form.storekit-form' );
			await expect( form ).toBeVisible();
			await expect( form.getByLabel( nameLabel ) ).toBeVisible();
			await expect( form.locator( 'input[type="email"]' ) ).toBeVisible();
			await expect( form.locator( 'textarea' ) ).toBeVisible();
			await expect(
				form.getByRole( 'button', { name: /Send message|Надіслати/ } )
			).toBeVisible();
			// The honeypot field is not shown to people.
			await expect( form.locator( '#storekit-website' ) ).toBeHidden();
		} );

		test( `S0007-AC2: ${ path } rejects a too short name with an error message`, async ( {
			page,
		} ) => {
			await page.goto( path );
			const form = page.locator( 'form.storekit-form' );
			await form.locator( '#storekit-name' ).fill( 'O' );
			await form.locator( '#storekit-email' ).fill( 'olena@example.com' );
			await form
				.locator( 'textarea' )
				.fill( 'A message that is long enough to pass.' );
			// The form refuses submissions faster than three seconds.
			await page.waitForTimeout( 3500 );
			await form.getByRole( 'button' ).click();

			await expect( page ).toHaveURL( /storekit_contact=invalid/ );
			await expect(
				page.locator( '.storekit-form__message[role="alert"]' )
			).toBeVisible();
		} );

		test( `S0007-AC4: ${ path } shows the normal answer to a bot and sends nothing`, async ( {
			page,
		} ) => {
			await page.goto( path );
			const form = page.locator( 'form.storekit-form' );
			await form.locator( '#storekit-name' ).fill( 'Bot Bot' );
			await form.locator( '#storekit-email' ).fill( 'bot@example.com' );
			await form
				.locator( 'textarea' )
				.fill( 'Buy cheap things now, please.' );
			await form
				.locator( '#storekit-website' )
				.evaluate(
					( el ) =>
						/** @type {HTMLInputElement} */ (
							el.value = 'http://spam.example'
						)
				);
			await page.waitForTimeout( 3500 );
			await form.getByRole( 'button' ).click();

			await expect( page ).toHaveURL( /storekit_contact=sent/ );
			await expect(
				page.locator( '.storekit-form__message[role="status"]' )
			).toBeVisible();
		} );
	} );
}

test( 'S0007-AC7: the Ukrainian form speaks Ukrainian', async ( { page } ) => {
	await page.goto( '/contacts/?storekit_contact=invalid' );
	await expect(
		page.locator( '.storekit-form__message[role="alert"]' )
	).toContainText( 'Перевірте форму' );
	await expect(
		page.getByRole( 'button', { name: 'Надіслати повідомлення' } )
	).toBeVisible();
} );

for ( const status of [ 'sent', 'invalid', 'expired', 'failed' ] ) {
	test( `S0007-AC6: the ${ status } message has no serious axe violations`, async ( {
		page,
	} ) => {
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		await page.goto( `/contacts/?storekit_contact=${ status }` );
		const results = await new AxeBuilder( { page } ).analyze();
		const serious = results.violations
			.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact || '' )
			)
			.map( ( v ) => `${ v.id }: ${ v.nodes[ 0 ].target.join( ' ' ) }` );
		expect( serious ).toEqual( [] );
	} );
}

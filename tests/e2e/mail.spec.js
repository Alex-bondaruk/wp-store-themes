// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0008-smtp-and-mail-testing.md (S0008-AC5).
// The local and CI stacks send all mail to Mailpit (see docker-compose.yml); MAILPIT_URL overrides its address.
// The contact form allows three messages in ten minutes per address, so the message is sent once per run (with the
// first theme only); running the whole suite many times within ten minutes can exhaust that limit.
const mailpit = process.env.MAILPIT_URL || 'http://localhost:8025';

test.describe( 'outgoing mail', () => {
	test.skip( 'pure' !== prefix, 'One message per run is enough.' );

	test( 'S0008-AC5: a contact form message reaches the mail catcher', async ( {
		page,
		request,
	} ) => {
		const name = `Mail Test ${ Date.now() }`;
		const text = 'Do you deliver to Lviv? This is an automated test.';

		await page.goto( '/contacts/' );
		const form = page.locator( 'form.storekit-form' );
		await form.locator( '#storekit-name' ).fill( name );
		await form.locator( '#storekit-email' ).fill( 'visitor@example.com' );
		await form.locator( 'textarea' ).fill( text );
		// The form refuses submissions faster than three seconds.
		await page.waitForTimeout( 3500 );
		await form.getByRole( 'button' ).click();
		await expect( page ).toHaveURL( /storekit_contact=sent/ );

		/** @type {{ ID: string } | undefined} */
		let found;
		await expect
			.poll(
				async () => {
					const list = await (
						await request.get( `${ mailpit }/api/v1/messages` )
					).json();
					found = list.messages.find(
						( /** @type {{ Subject: string }} */ m ) =>
							m.Subject.includes( name )
					);
					return Boolean( found );
				},
				{ timeout: 15000 }
			)
			.toBe( true );

		const message = await (
			await request.get( `${ mailpit }/api/v1/message/${ found?.ID }` )
		).json();
		expect( message.Text ).toContain( text );
		expect(
			message.ReplyTo.map(
				( /** @type {{ Address: string }} */ a ) => a.Address
			)
		).toEqual( [ 'visitor@example.com' ] );
	} );
} );

// @ts-check
const { test, expect } = require("@playwright/test");
const { prefix } = require("./theme");

// Spec: docs/specs/0004-theme-mart.md (S0004-AC8).
// Only the marketplace theme lists categories beside the products.
test.describe("catalog layout", () => {
	test.skip(
		"mart" !== prefix,
		"Only the marketplace theme has a category list.",
	);
	test.use({ viewport: { width: 1440, height: 900 } });

	test("S0004-AC8: categories sit beside a grid of at least four columns", async ({
		page,
	}) => {
		await page.goto("/shop/");
		const sidebar = page.locator(".mart-shop__sidebar");
		await expect(sidebar).toBeVisible();
		await expect(sidebar.locator(".current-cat")).toHaveCount(1);

		const side = await sidebar.boundingBox();
		const firstCard = await page
			.locator("ul.products li.product")
			.first()
			.boundingBox();
		expect(side && firstCard && side.x + side.width <= firstCard.x).toBe(true);

		const columns = await page
			.locator("ul.products")
			.evaluate(
				(el) => getComputedStyle(el).gridTemplateColumns.split(" ").length,
			);
		expect(columns).toBeGreaterThanOrEqual(4);
	});

	test("S0004-AC8: a category page marks the current category", async ({
		page,
	}) => {
		await page.goto("/shop/");
		await page
			.locator(".mart-categories li:not(.current-cat) a")
			.first()
			.click();
		await expect(page.locator(".mart-categories .current-cat")).toHaveCount(1);
		await expect(page.locator(".mart-categories .current-cat")).not.toHaveText(
			/All products|Усі товари/,
		);
	});
});

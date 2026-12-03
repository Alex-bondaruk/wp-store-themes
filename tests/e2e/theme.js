// CSS prefix of the theme under test: the theme slug doubles as the class prefix (pure -> .pure-hero).
// Run against another theme with THEME_SLUG=volt (the seeded site must have that theme active).
module.exports = { prefix: process.env.THEME_SLUG || 'pure' };

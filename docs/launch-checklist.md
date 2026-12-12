# Launch checklist

Follow the hub's ground rules: say exactly what will change, back up first, wait for David's go-ahead, check afterward, record it.

1. Replace placeholder content with the real content (kept out of this repo).
2. Put the finished theme and plugins on the server. **Deploy step not designed yet** (hub to-do 21); until then it is done by hand with David.
3. Install the standard plugins (`waws-hub/docs/standard-plugins.md`). Delete Hello Dolly and Akismet if the install includes them.
4. Switch Under Construction off at launch (assumed; confirm in `standard-plugins.md`).
5. Run the server's new-site checklist: `impossible-socks-server/docs/new-site-checklist.md` (it includes the XML-RPC rule).
6. Join the standard access: `claude-waws` user and Network secret, Simple History, David's `cdt24` admin
   (see `waws-hub/docs/cloud-access-plan.md` and `impossible-socks-server/docs/admin-accounts.md`).
7. Add the site to In The Loop, Matomo and WHMCS where they apply.
8. Check the live site, record the launch date here, then turn this repo into an archive.

## Garage King additions (2026-10-23)

9. **Forms and tracking must work exactly as on the current site** (`docs/tracking-inventory.md`): install the Tag Manager container, Meta Pixel and the Calendly listener as they are today; keep `/ga` and `/ga-thank-you-page-garage-talk` at the same addresses; decide `/ma`, `/nextdoor` and `/sael` with the client; redirect every retired address. Confirm in Tag Assistant and Google Ads that the lead form, scheduled call and contact form conversions still record (Justin has the Tag Manager, Analytics and Google Ads access).

## Draft content to resolve before launch (added 2026-10-28)
10. **Remove every draft box.** Pages with a dashed "Draft: needs real content from Justin" box (`.gk-draft`): Lifts, Garage Door Installation and Repairs, Floor Coatings, Terms of Use and SMS Terms. Replace the content with Justin's real details first, then delete the box. Search the theme for `gk-draft`.
11. **Replace the sample content:** the before and after slider uses a sample pair of photos (`sample-before-slatwall.jpg`, `sample-after-slatwall.jpg`); the offers and the pop-up are samples (see `docs/later-scope.md`, "Built 2026-10-28").
12. **Terms of Use and SMS Terms** are standard draft language, not legal advice. Justin (or his attorney) must approve them, and confirm the legal name, Texas law, the text messages described, and the mobile-number sharing statement.

## SEO at launch (added 2026-12-11)
- [ ] Install Rank Math; complete title, description, focus keyword and schema for every page (plan: `docs/follow-ups.md` section H)
- [ ] Disable the theme's own meta, share tags and LocalBusiness output (`functions.php`) once Rank Math is active

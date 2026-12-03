=== Brizz Tickets ===
Contributors: brizzme
Tags: tickets, events, checkout, embed, brizz
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Sell tickets for your Brizz events on your own WordPress site — a block and a shortcode that show your event cards and open the Brizz checkout.

== Description ==

[Brizz](https://brizz.me) is where Indians in Germany find and book events. If you organise events on Brizz, this plugin puts your tickets on your own site:

* **A block** — "Brizz Tickets" — and a **shortcode** `[brizz_tickets]`.
* Shows **all your upcoming events** as cards (new events appear by themselves), **one event** as a card or a "Get tickets" button, or a hand-picked set.
* Tapping a card opens the **Brizz checkout on top of your page**. Payments run through Brizz and Stripe; every sale shows in your Brizz dashboard.
* Loads the Brizz widget script only on pages that use it, and tells you the exact host to list on Brizz so the widget is allowed to load.

No account data is stored in WordPress — the plugin keeps one setting (which organiser or event to show by default).

Full guide, with the two-line snippet for sites that are not WordPress: https://brizz.me/host-an-event/your-website

== Installation ==

1. **Install it.** Download `brizz-tickets-<version>.zip` from the newest "wp-v…" release at https://github.com/brizzme/brizz-integrations/releases and leave it zipped. In WordPress: **Plugins → Add New Plugin → Upload Plugin**, choose the zip, **Install Now**, then **Activate**. It isn't in the WordPress plugin search, so upload it.
2. **Paste your snippet.** On brizz.me open **My Events → Tickets on your site**, list your site, copy the snippet. In WordPress: **Settings → Brizz Tickets**, paste it into "Paste your snippet from Brizz", **Save Changes**. It now says "All your upcoming events".
3. **Add it to a page.** Open the page where the tickets should appear, or create one under **Pages → Add New Page**. Add the **Brizz Tickets** block, then **Publish** or **Update**. In Elementor, Divi, WPBakery or the classic editor, type `[brizz_tickets]` instead.
4. **Open that page.** Click **View Page**. Your events show only on the pages where you added the block, not across the whole site, and not in the editor.

== Frequently Asked Questions ==

= I installed it but see nothing =

The tickets show only on the page where you added the Brizz Tickets block or the `[brizz_tickets]` shortcode. Open that page, not your home page. Signed in as an editor, a block with nothing to show says why.

= The page says "Tickets are currently unavailable". =

The widget only loads on sites listed on Brizz, and the list matches the exact host — `www.example.com` and `example.com` are two different entries. Settings → Brizz Tickets shows the host(s) your site answers on; add them under Tickets on your site at brizz.me. That page also lists the sites the widget was tried from, with an Allow button.

= Nothing appears in the editor. =

That is expected. The cards are drawn by the Brizz widget script, which runs on the published page, not inside the editor. The block shows a placeholder saying what it will show.

= Can I show just one event? =

Yes: set the block's source to "One event", or use `[brizz_tickets event="…"]` with the event's id from its Tickets on your site page on brizz.me. Add `mode="button"` for a "Get tickets" button instead of a card, or `mode="details"` to show the event's full details on your page straight away, with a Get tickets button.

= Does this work with Elementor, Divi or WPBakery? =

Yes — use the shortcode in their Shortcode / Code module. The block works in the WordPress block editor.

= Where do payments go? =

To Brizz, through Stripe, exactly as for tickets sold on brizz.me. Your payout and fees are shown in your Brizz dashboard. The plugin itself handles no money and stores no buyer data.

== External services ==

This plugin loads the Brizz checkout widget script from `https://brizz.me/widget/v1/checkout.js` on pages where a Brizz Tickets block or shortcode is used. The script runs in the visitor's browser, connects to `https://api.brizz.me` to load your event cards and start a checkout, and opens the checkout from `https://brizz.me` in an overlay. The visitor's browser therefore sends requests to brizz.me and api.brizz.me, as it would on any site embedding Brizz; the page's address is sent so Brizz can confirm the site is on your allowed list. Brizz's terms and privacy policy apply: https://brizz.me/terms and https://brizz.me/privacy

== Changelog ==

= 1.0.3 =
* Tickets on your site: the name brizz.me now uses.
* New "Event details" layout: shows the event's full details on your page straight away, with a Get tickets button; one event only. In the block it is under Layout; in the shortcode, `mode="details"`.
* Clearer install steps, and the settings say the tickets appear only on the pages where you add the block.
* Tested up to WordPress 7.1.

= 1.0.2 =
* The first time you save your snippet on a new site it is now kept (it was lost until you saved a second time).
* The block loads reliably in the editor on every supported WordPress version.
* A long button text with accents or non-Latin letters is shortened cleanly instead of disappearing.
* A block or shortcode with a mistyped event id shows nothing (and a note to editors) instead of a different event.

= 1.0.1 =
* The settings page's "Open Embed on your site" button goes to the page's new address on Brizz, brizz.me/settings/events/embed.

= 1.0.0 =
* First release: block, shortcode, settings page with snippet paste and the exact host to list on Brizz.

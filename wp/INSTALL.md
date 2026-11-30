# Installing Brizz Tickets on WordPress

For an organiser, or the person who looks after their website. It takes about
ten minutes. You need to be able to install plugins on the WordPress site
(an administrator account) and to sign in to brizz.me as the organiser.

**What you get:** your Brizz event cards on your own page. A visitor taps a
card and buys the ticket in the Brizz checkout, which opens on top of your
page. Payments and tickets are handled by Brizz; every sale shows in your
Brizz dashboard.

**Requirements:** WordPress 6.0 or newer, PHP 7.4 or newer, and a site served
over `https://`.

## 1. Get the plugin

Download `brizz-tickets-1.0.2.zip` from the release named **wp-v1.0.2** on

https://github.com/brizzme/brizz-integrations/releases

Leave the file zipped.

## 2. Install and activate

1. In WordPress admin, open **Plugins → Add New Plugin → Upload Plugin**.
2. Choose the zip, press **Install Now**, then **Activate Plugin**.
3. A new entry appears under **Settings → Brizz Tickets**.

## 3. Tell Brizz which site may show your tickets

The checkout only loads on sites you have listed on Brizz, and the list is
exact: `www.example.com` and `example.com` are two different entries.

1. In WordPress, open **Settings → Brizz Tickets**. Section 1 shows the exact
   address, or addresses, of your site.
2. On brizz.me, signed in as the organiser, open **Embed on your site**
   (https://brizz.me/settings/events/embed, or the button on the plugin's
   settings page).
3. Under "Tell us where it will appear", add each address from step 1.
4. Copy the code Brizz shows you.

## 4. Paste the code into the plugin

1. Back in **Settings → Brizz Tickets**, paste the code into
   "Paste your snippet from Brizz".
2. Choose the default layout (cards, or a "Get tickets" button).
3. Press **Save Changes**. Section 2 now says "All your upcoming events" or
   "One event".

The plugin keeps only the id inside the code, nothing else.

## 5. Put the tickets on a page

Edit the page where the tickets should appear.

- **Block editor:** add the block **Brizz Tickets**.
- **Elementor, Divi, WPBakery, the classic editor:** add the shortcode
  `[brizz_tickets]` (in Elementor, use the Shortcode widget).

Save the page and open it as a visitor would. The cards appear on the
published page. Inside the editor you only see a placeholder; that is
expected.

### Showing something other than the default

| You want | Shortcode |
|---|---|
| What you set in the settings | `[brizz_tickets]` |
| One event as a card | `[brizz_tickets event="EVENT-ID"]` |
| One event as a button | `[brizz_tickets event="EVENT-ID" mode="button" label="Get tickets"]` |
| A hand-picked set, up to ten | `[brizz_tickets events="ID-1,ID-2,ID-3"]` |
| All upcoming events of an organiser | `[brizz_tickets organiser="ORGANISER-ID"]` |

The ids are in the code Brizz gives you: the value of `data-event-uuid` or
`data-organiser`. The block has the same choices in its sidebar.

## If something does not show

| What you see | What to do |
|---|---|
| "Tickets are currently unavailable" | The site's address is not on your list on Brizz. Open **Embed on your site** on brizz.me: "Seen on your sites" names the address that was tried. Press **Allow**, then reload your page. |
| Nothing at all on the page | Sign in to WordPress and open the page again. If the plugin has nothing to show, it tells editors why in one line. Usually the code was not pasted yet (step 4), or an event id in a shortcode is mistyped. |
| The placeholder in the editor, but no cards | That is the editor. Open the published page. |
| The cards show for you but not for visitors | A caching plugin is still serving the old page. Clear its cache. |
| A cookie or consent plugin blocks it | Allow the script `https://brizz.me/widget/v1/checkout.js` in that plugin. |

## Updating

Download the newer zip from the releases page and upload it the same way
(**Plugins → Add New Plugin → Upload Plugin**). WordPress asks whether to
replace the installed version: confirm. Your settings and your pages stay as
they are.

## Removing

**Plugins → Deactivate**, then **Delete**. Deleting removes the plugin's one
setting. Blocks and shortcodes left on pages show nothing once the plugin is
gone; remove them from the pages.

## What the plugin does on your site

It adds one script to the pages that show tickets,
`https://brizz.me/widget/v1/checkout.js`, and nowhere else. That script runs
in the visitor's browser, loads your event cards from `api.brizz.me` and
opens the checkout from brizz.me. The plugin itself stores no visitor data
and handles no money. Brizz's terms and privacy policy apply:
https://brizz.me/terms and https://brizz.me/privacy

The public guide, including the two-line code for sites that are not
WordPress: https://brizz.me/host-an-event/your-website

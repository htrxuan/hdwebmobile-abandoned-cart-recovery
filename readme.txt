=== Abandoned Cart Recovery Emails for WooCommerce – HDWebmobile ===
Contributors: htrxuan
Donate link: https://paypal.me/htrxuan/20
Tags: abandoned cart, cart recovery, checkout recovery, recovery email, lost sales
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.11
Requires Plugins: woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Capture the email as shoppers type it at checkout, then send an automatic recovery email with an optional one-time coupon.

== Description ==

HDWebmobile Abandoned Cart Recovery watches your checkout and captures a visitor's email address the moment they type it in — before they ever place an order. If they leave without completing checkout, a recovery email goes out automatically after a delay you choose, optionally including a one-time discount code.

Email capture is built and tested directly against the WooCommerce Checkout Block's own API as well as the classic checkout, so carts are tracked correctly on modern block-based stores and on classic ones alike.

= Key Features =
* Captures the customer's email from the WooCommerce **Checkout Block** the moment it's typed — not just the classic checkout
* Signed-in customers are saved with their account's billing email (or account email) as soon as they open checkout with items in the cart
* Classic checkout is also covered independently, so it works regardless of which checkout your theme uses
* One scheduled recovery email per abandoned cart, sent reliably through Action Scheduler (the same background-job system WooCommerce itself uses)
* The link in the email restores the saved cart, also on another device, for 30 days
* Optional one-time discount code (percentage or fixed amount) included automatically in the recovery email
* Automatically detects when a cart is recovered — if the customer completes their order, no recovery email is sent (or a not-yet-sent one is cancelled)
* Admin dashboard of every captured cart: email, contents, total, and status (Pending / Recovered / Emptied)
* Recovery email is a real WooCommerce transactional email (WooCommerce > Settings > Emails), so it inherits your store's email styling and is fully editable
* HPOS (custom order tables) compatible

= Scope & Limitations =
* One scheduled recovery email per abandoned cart — not a multi-step drip sequence
* A cart only starts being tracked once a valid email has been entered — fully anonymous browsing is never recorded
* Recovery is detected by matching the completed order's email against a pending cart captured earlier; it doesn't re-verify the order contains the exact same items
* Email only — no SMS or push notifications in this version
* No email marketing platform integration (Mailchimp, Klaviyo, etc.) in this version
* If a visitor's browser blocks the session cookie WooCommerce itself needs for cart/checkout to function, no plugin — including this one — can track that visitor; this is a platform limitation, not something this plugin claims to work around

= Enjoying this plugin? =
If it helps your site, please consider [leaving an honest review on WordPress.org](https://wordpress.org/support/plugin/hdwebmobile-abandoned-cart-recovery/reviews/#new-post) -- it helps other WordPress users find it. Found a problem or have an idea? Please [open a support topic](https://wordpress.org/support/plugin/hdwebmobile-abandoned-cart-recovery/) first so it can be fixed.

= Need help with your store? =
This plugin is made by [HD Web Mobile](https://hdwebmobile.com/), a small WordPress and WooCommerce studio. If you'd like it set up or customised for your site, or your site has a speed, checkout or PHP update problem, there are [fixed-price fixes and custom work](https://hdwebmobile.com/pricing/). Questions about the plugin itself are always answered for free here in the support forum.

== External services ==

This plugin can connect to the WordPress.org Plugin Directory API (api.wordpress.org), but only after an administrator clicks "Look up on WordPress.org" on the WooCommerce > HDWebmobile page. The lookup asks which plugins by the author "htrxuan" are listed on WordPress.org, so newly released HDWebmobile plugins can be installed from that page. It runs at most twice a day, only while an administrator who can install plugins views that page, and it can be turned off again with "Stop looking up". The request contains only the author name, plus the information WordPress sends with every request (your site's address and WordPress version in the user agent). No store, order or customer data is sent. WordPress.org privacy policy: https://wordpress.org/about/privacy/

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/hdwebmobile-abandoned-cart-recovery` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress. WooCommerce must already be installed and active.
3. Configure the recovery delay and optional discount under WooCommerce > HDWebmobile > Abandoned Carts.

== Frequently Asked Questions ==

= Does it work with High-Performance Order Storage (HPOS)? =
Yes. The plugin declares HPOS compatibility and uses the WooCommerce order API, so it works with both HPOS and the older posts-based order storage.

= Does it work with the block-based Cart and Checkout? =
Yes. It captures the shopper's email on the block-based Checkout as soon as it is typed, and on the classic checkout too. A signed-in customer does not need to type anything: the cart is saved when they open checkout. If your privacy policy describes when you collect email addresses, mention this.

= Will it work with my theme? =
It extends WooCommerce's own cart and checkout, so it follows your theme's styling on both classic and block themes.

= Does it send data to external services? =
No store, order or customer data is sent anywhere, and there is no tracking. The only remote request is an optional WordPress.org plugin lookup that an administrator can turn on; see the External services section.

== How to Use ==

= 1. Turn it on and set your timing =
Go to **WooCommerce > HDWebmobile > Abandoned Carts** and tick **Enable Cart Recovery**. Set **Send recovery email after (hours)** — this is how long to wait after a visitor enters their email before sending the reminder, giving them a chance to complete checkout normally first.

= 2. Optionally add a discount incentive =
Tick **Include a discount code** to have every recovery email carry a one-time coupon. Choose **Percent off** or **Fixed amount off**, set the amount, and set how many days the code stays valid after being generated.

= 3. Nothing else to configure =
As soon as it's enabled, the plugin silently watches your existing checkout — both the Checkout Block and the classic checkout — for an email address. There's no shortcode, widget, or frontend setting to add anywhere.

= 4. What happens when someone abandons their cart =
The moment a visitor types a valid email at checkout, their cart contents and total are recorded. If they don't complete an order within your configured delay, a recovery email is sent automatically with their cart contents, total, a link back to checkout, and their discount code if you enabled one.

= 5. What happens when someone completes their order =
If the same email places a real order — before or after the recovery email goes out — that cart is automatically marked **Recovered** and linked to the resulting order. If the recovery email hadn't been sent yet, it's cancelled and never goes out.

= 6. Reviewing captured carts =
Go to **WooCommerce > Abandoned Carts** to see every captured cart: email, item count and total, status, and timestamps. Filter by status or search by email.

= 7. Customizing the email =
The recovery email is a normal WooCommerce email under **WooCommerce > Settings > Emails > "Abandoned Cart Recovery"** — its subject, heading, and enabled/disabled state are all editable there like any other WooCommerce email.

== Screenshots ==

1. Cart Recovery settings — enable the plugin, set the delay, and configure an optional discount incentive.
2. The Abandoned Carts admin screen, showing captured carts and their recovery status.
3. The recovery email as received by a customer, including their cart contents and discount code.

== Changelog ==

= 1.0.11 =
* Fixed: carts of signed-in customers whose email was already filled in at checkout were not saved. They are now saved when the customer opens checkout, using the billing email or the account email.

= 1.0.10 =
* Fixed: one order placed by a shopper who had carts on two devices no longer counts as two recovered carts.

= 1.0.9 =
* Fixed: the link in the reminder email now restores the saved cart, also on another device. It works for 30 days.
* Fixed: carts abandoned after an earlier order in the same session are tracked again.
* Fixed: at most one reminder per email address every 7 days until an order is placed.
* Fixed: no reminder is sent for a cart the shopper emptied.

= 1.0.8 =
* The plugin's settings screen now links to a paid setup service, and can ask once for a WordPress.org review after the plugin has been used successfully. The request can be dismissed for good.

= 1.0.7 =
* Clearer plugin name and short description. No functional changes.

= 1.0.6 =
* New: an optional "Look up on WordPress.org" button on the WooCommerce > HDWebmobile page. When an administrator turns it on, newly released HDWebmobile plugins can be installed from that page. It is off by default; see External services in this readme.

= 1.0.5 =
* Improved: on the WooCommerce > HDWebmobile page, other HDWebmobile plugins that are on WordPress.org open WordPress's own plugin details window, where they can be installed. Plugins that are installed but inactive can be activated from their card.

= 1.0.4 =
* Fix: a cart is now marked as recovered when its order is placed through the block-based Checkout.
* Declares compatibility with the WooCommerce Cart and Checkout blocks.
* The WooCommerce > HDWebmobile page is now a card grid with one card per plugin; each card opens its own view, and the page's styles and scripts load only on that page.

= 1.0.3 =
* The WooCommerce > HDWebmobile Overview page now has a short introduction to Store Guardian, a separate paid plugin that test-buys from your checkout every hour. It is hidden once Store Guardian is active. No changes to this plugin's own features.

= 1.0.2 =
* Confirmed compatibility with WordPress 7.1.
* Renamed the internal hub-coordination class to a plugin-specific name for WordPress.org naming-convention compliance. No functional changes.

= 1.0.1 =
* The Abandoned Carts and Cart Recovery admin screens now live under WooCommerce > HDWebmobile as tabs, alongside every other HDWebmobile plugin you have active, instead of their own separate WooCommerce submenu items. No functional changes to cart-recovery behavior.

= 1.0.0 =
* Initial release: dual Blocks/classic checkout email capture, Action Scheduler-driven recovery email, optional discount coupon, automatic recovery detection, admin cart dashboard, HPOS compatibility declared.

== Upgrade Notice ==

= 1.0.11 =
Signed-in customers who do not edit the checkout form are now saved and reminded. Check your privacy policy wording.

= 1.0.10 =
Fixed: one order placed by a shopper who had carts on two devices no longer counts as two recovered carts.

= 1.0.9 =
Important fixes for the reminder email link and repeated reminders. Please update.

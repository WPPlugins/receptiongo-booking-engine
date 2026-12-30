=== ReceptionGO Booking Engine ===
Contributors: receptiongo
Tags: hotel booking, booking engine, direct bookings, vacation rental, reservations
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Take direct bookings on your hotel's website: search bar, booking page and book buttons connected to your ReceptionGO account.

== Description ==

Put your ReceptionGO booking engine on your WordPress website. Guests search, choose a room and pay on your pages, on your domain.

The plugin is free. It connects your site to [ReceptionGO](https://receptiongo.com/), a property management system for hotels, apartments and hostels, so **you need a ReceptionGO account**. The booking engine is part of the ReceptionGO Premium plan.

= What you can add =

* **Search bar**: dates, guests and a Search button, on any page.
* **Booking page**: rooms, rates, extras, promo codes, guest details, payment and confirmation inside your own page.
* **Book button**: opens the booking in a pop-up over the page.

Each one is a block and a shortcode, so it works in the block editor and in page builders.

= Good to know =

* Rooms, prices and availability come from your ReceptionGO account. There is nothing to keep up to date in WordPress.
* 14 languages, picked from the language of your page.
* Your brand colour, set once.
* Card details are entered inside the ReceptionGO booking frame. Your website never sees or stores them.
* The widget's script loads only on pages that show a ReceptionGO block or shortcode.

== Installation ==

1. Install and activate the plugin.
2. In ReceptionGO, turn on your booking page in **Settings → Page → Book**, and add your website's address in **Settings → Account → Advanced → SDK**.
3. In WordPress, open **Settings → ReceptionGO Booking** and enter your hotel ID: the first part of your ReceptionGO guest address (`villa-soleia` for `villa-soleia.receptiongo.com`).
4. Create a page, for example "Booking", and add the **ReceptionGO booking page** block. Choose this page as the booking page in the settings.
5. Add the **ReceptionGO search bar** block to your home page.

= Shortcodes =

* `[receptiongo_search]`
* `[receptiongo_booking]`
* `[receptiongo_button text="Book now"]`

`booking_url="/booking/"` on the search bar or the button leads to another page than the one in the settings. `property="1542068881"` books one property of a hotel that has several.

== Frequently Asked Questions ==

= Do I need a ReceptionGO account? =

Yes. The plugin shows the booking engine of your ReceptionGO account and does nothing without one.

= The search bar or the booking does not show =

Open **Settings → ReceptionGO Booking** and press **Check connection**. Most often the website's address is not added in ReceptionGO yet, or the booking page is turned off there.

= Does my website need HTTPS? =

Yes. The booking takes card payments, so it is shown only on `https://` websites.

= Where are the bookings stored? =

In your ReceptionGO account. The plugin stores only its three settings in WordPress.

== External services ==

This plugin connects to ReceptionGO, the service that provides the booking engine. It cannot work without it.

**On your website.** Pages with a ReceptionGO block or shortcode load the widget's script from `https://receptiongo.com/sdk/v1.js`. It asks `https://api.receptiongo.com` for your hotel's public booking settings, sending your hotel ID and the address of your website. The booking opens in a frame from your ReceptionGO guest address (`https://your-hotel.receptiongo.com`, or your own domain connected in ReceptionGO). As with any web request, these servers receive the visitor's IP address and browser details. The dates and guests of a search, and the guest details entered to make a booking, are sent to ReceptionGO. Card payments are handled in that frame by the hotel's payment provider.

**In your dashboard.** When you press **Check connection**, your browser sends your hotel ID and the address of your website to `https://api.receptiongo.com`.

The service is provided by ReceptionGO: [Terms of service](https://receptiongo.com/terms/), [Privacy policy](https://receptiongo.com/privacy/).

== Changelog ==

= 1.0.0 =
* First release.

=== Abogo Booking for WooCommerce ===
Contributors: azouamauriac, freemius
Donate link: https://www.buymeacoffee.com/azouamauriac
Tags: booking, reservation, rental, calendar, availability
Requires at least: 5.9
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Rent out holiday homes, rooms, bikes or kayaks by the day or the night: any WooCommerce product becomes a bookable rental, with its own rules.

== Description ==

**Sell dates instead of stock.** A holiday home, a room, a bike or a kayak: the customer picks the dates on the product page and pays for the days or the nights. One checkbox makes any WooCommerce product bookable. The cart, checkout, payments, coupons, taxes and e-mails stay the same.

= 🎯 Made for =

* 🏡 **Holiday homes**, sold by the night, with an arrival and a departure
* 🚲 **Bikes and kayaks**, sold by the day, each size at its own price
* 🛏️ **Rooms and cabins**, one product with a variation per size

= ✅ Free =

* Simple, variable and grouped products, with rules for the shop and for any product or variation
* By the day or by the night, on one date or two
* Shortest and longest stay, stays sold by the week, opening and closing of the bookings
* Only the departures giving an allowed stay can be picked, and every rule is checked again at checkout
* The dates in the cart, the checkout, the order and its e-mails
* A list and a month calendar of the bookings, with five booking steps
* Dates corrected from an unpaid order, a repair tool, and an option to delete everything with the plugin
* Cart and checkout blocks, high-performance order storage
* Ten languages

= ⭐ Pro =

* The same dates never sold twice
* Closed dates
* A date filter on the shop, also as a shortcode and a block
* Prices by day of the week, date and season
* Discounts and surcharges by length of stay
* Bookings without an order, entered by hand or imported from a CSV file
* Booking export to a CSV file

👉 **[Get Pro](https://checkout.freemius.com/plugin/39866/)** or **[try it free for 14 days](https://checkout.freemius.com/plugin/39866/?trial=free)**, no free install needed.

Hours and time slots are in neither version.

== Installation ==

1. Install the plugin from the **Plugins** screen of WordPress, or upload it to the `/wp-content/plugins/` folder.
2. Activate it. WooCommerce must be installed and active.
3. Open the **Settings** page of the **Bookings** menu and set the rules of the shop.
4. Open a product, click the **Booking** tab of the Product data box, tick **Bookable**, and update the product.

That's it: the product page now asks for dates instead of going straight to the cart.

== Frequently Asked Questions ==

= Does it require WooCommerce? =

Yes. WooCommerce must be installed and active.

= Can customers book hours or time slots? =

No. The plugin sells whole days or nights, for rentals and stays. There is no time of day in it.

= How is the price calculated? =

The price of the product is multiplied by the number of days or nights booked, then by the quantity. Coupons and taxes apply as usual.

= Does it stop two customers from booking the same dates? =

Not the free version: every booking is recorded and shown on the list and on the calendar, but it does not compare the dates of one booking with the others. The Pro version does: the shop sets how many customers can book the same date, and the dates that are full can no longer be picked.

= Can customers search the shop by date? =

With the Pro version, yes. A date filter sits above the products of the shop and of its categories, or anywhere else with the `[abogo_date_filter]` shortcode or the Date filter block. Only the products free on the dates chosen are listed, and the dates are filled in on the product page.

= Which products can be booked? =

Simple, variable and grouped products. Each variation of a variable product can hold rules of its own.

= Does it change my checkout? =

No. The customer goes through the usual WooCommerce cart and checkout, with every payment method the shop already offers.

== Screenshots ==

1. The booking rules of the whole shop, which every product follows unless it sets its own.
2. The list of the bookings, with their order, product, dates, length and status.
3. The month calendar, where each booking runs across the days it takes up.
4. The repair tool, which rebuilds the bookings from the orders.
5. The Booking tab of a product: one checkbox sells it by date, and each rule can differ from the shop.
6. On the shop page, a bookable product asks for dates instead of going straight to the cart.
7. Arrival and departure picked on the product page, with the number of nights and the total.
8. The dates follow the booking into the cart.
9. A holiday home sold by the night, with the number of nights and the total.
10. A kayak rented by the day, each size with its own price. The date already rented out is greyed out (Pro).
11. A cabin in several sizes, each at its own price per night. The weekend costs more (Pro).
12. The date filter on the shop, listing only what is free on the dates chosen (Pro).

== Changelog ==

= 1.0.2 =
**Added**

* A Clear filter button on the bookings list empties the dates and the product in one click, and keeps the status being shown.
* The free version shows what Pro adds where it would be used, greyed out with a Pro badge and one line on what it does: the Availability, Prices and Shop filter tabs of the settings, the Add booking, Import and Export buttons of the bookings list, and the Pro rules of a product. One button starts the 14-day free trial.
* A notice on the admin pages offers the 14-day free trial to administrators of a free install. "Not now" hides it for two weeks, "Don't show again" for good, and it goes away once a trial or a licence is active. It never shows at the same time as the review request, waits a few days after the review request is answered, and replaces the licensing service's own trial offer, so the shop owner is never asked twice. Shop managers, and shops that have not answered the data-sharing question yet, are sent to the online checkout instead of a page they are refused.
* Once the shop has been paid for a booking, a notice on the admin pages asks everyone logged in for a review on WordPress.org. "Later" asks again after 14 days, and "Leave a review", "Already done" or "No" never ask again.
* The plugin speaks five more languages: Brazilian Portuguese, Italian, Dutch, Polish and Arabic, on top of English, French, German, Spanish and Japanese.

**Changed**

* A stay can last two years at most, even on a product with no longest booking, so a mistyped departure can no longer ask for a stay of centuries.

= 1.0.1 =
**Added**

* A setting to delete every booking, setting and product rule when the plugin is deleted. It is off by default, so nothing is lost unless the shop asks for it.
* Once an arrival is picked, only the departures giving an allowed length can be chosen, and a departure that no longer fits a new arrival is cleared.
* The dates of a booking can be corrected from its order while the order is unpaid or on hold. The price of the line stays as it was, and dates no stay could have are refused with a message.
* The list of bookings can be narrowed to an arrival date and a departure date.

**Changed**

* The booking length, shortest and longest booking, and first and last dates carry plainer names and shorter help texts.

**Fixed**

* A variation with its own choice of one date or two now shows the right fields on the product page, and can be booked.
* The total shown under the dates on a variable product follows the variation picked, instead of the cheapest one.
* The length and the total now show on grouped products too.
* A booking moved to a step by hand stays there when its order changes status.
* The month calendar shows the bookings of the 1st, and its title always names the month on screen.
* The Every product box on the settings screen lines up with its title.

= 1.0.0 =
**Added**

* First release: any WooCommerce product can be sold by date, with an arrival and a departure or a single day, charged per day or per night, under rules set for the whole shop and changed for any product or variation.

== Upgrade Notice ==

= 1.0.2 =
A clear-filter button on the bookings list, a 14-day free trial of Pro, and five more languages.

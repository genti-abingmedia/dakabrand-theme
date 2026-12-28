# DakaBrand

Minimal classic WooCommerce theme prepared for static HTML generation.

## Rendering contract

Normal WordPress templates and the generator plugin use the same public function:

```php
staticbridge_render_document('product');
```

The generator must prepare the appropriate global WordPress query and queried
object before calling the function. The current contract version is available as
`STATICBRIDGE_RENDER_API_VERSION` and through `staticbridge_render_contract()`.

Supported views:

- `front-page`
- `man`
- `woman`
- `cart`
- `checkout`
- `contact`
- `policy`
- `index`
- `page`
- `product`
- `product-archive`
- `404`

## Frontend development

Page markup belongs in `template-parts/views/`. Reusable markup belongs in
`template-parts/components/`. CSS and JavaScript belong in `assets/`.

Frontend developers may change markup and design freely, but should preserve:

- The `staticbridge_render_document()` function signature.
- Supported view names.
- Product and variation IDs in generated product data.
- `data-product-id`, `data-product-type`, and `data-add-to-cart` attributes.
- The `<script type="application/json" data-staticbridge-product>` payload.
- Calls to `wp_head()`, `wp_body_open()`, and `wp_footer()`.

## Black Friday campaign and visibility

The storefront uses the monochrome `assets/css/black-friday.css` campaign layer.
The homepage links to both Christmas collections (`christmas-women` and
`christmas-man`), `/woman/`, and `/man/`. Desktop and department links open the
matching collection. The URLs are the `DAKABRAND_CHRISTMAS_*` constants in
`theme/config.php`.
Halloween assets remain archived in the theme but are not loaded or rendered.

Products in `christmas-women`, `christmas-man`, or the former `black-friday`
slug (and their children) are visible by
default. The existing launch switch in `theme/config.php` is enabled:

```php
define('DAKABRAND_SHOW_BLACK_FRIDAY_PRODUCTS', true);
```

Set it to `false` to stage products again. A `wp-config.php` definition of the
same boolean constant takes precedence. When disabled, listings and dynamic
shop/search/category/Man/Woman/related grids exclude those products, their theme
product pages return a 404, and WooCommerce rejects purchasing them, including
variations and previously saved cart lines. Campaign links remain in place;
remove them before using staging mode for a future campaign.

After changing the setting or publishing this campaign, deploy the theme,
regenerate **all** static HTML (including product pages and shared config), and
purge storefront/CDN and external filter caches. Regenerate after creating child
categories too, so their slugs reach generated documents.

The external filter service is outside this repository. Filtering its responses
in the theme hides cards and the category facet, but its totals and other facet
counts can still include staged products, and grids can have fewer cards.
For accurate public counts and full pages, its backend must apply the same
category exclusion before pagination. This setting controls theme visibility;
it does not make published WooCommerce data private from external APIs or feeds.

## Browser cart

The cart drawer is shared by every view, and `/cart/` is a theme-native
localStorage-rendered page. `assets/js/cart.js` stores an array of
cart lines under `staticbridge_cart_v1` in localStorage; each line has a product
ID, optional variation ID and selected attributes, display data, unit price,
currency, stock snapshot, and quantity. The header, mobile tab, and cart links
open the drawer. `/checkout/` syncs the browser cart to a fresh WooCommerce
Cart-Token, shows server shipping rates and totals, and places a guest Western
Union / MoneyGram / Ria remittance order. The local cart is cleared only after
a confirmed order.
Checkout supports a separate shipping address, seller note, and shipping
estimate through the same cart token. Coupons are disabled site-wide.

`validateStock(item, requestedQuantity)` fetches the live Store API product or
variation before adding or increasing a local line. The local price remains
provisional; WooCommerce validates the complete cart at checkout. All shop,
category, Man, Woman, and related-product grids load through the filter API;
landing-page simple products retain quick add. Recently viewed is removed.

The same-origin proxy must expose `GET /api/wc/store/v1/products/{id}`,
`GET /api/wc/store/v1/cart`, and `POST` for `cart/add-item`,
`cart/update-customer`, `cart/select-shipping-rate`, and `checkout`. Preserve
`Cart-Token` request and response headers. Never cache cart or checkout
responses. Keep the theme's `staticbridge_remittance` gateway available in
WooCommerce. The theme defaults to `/api/`
in production and `/wp-json/` in the local Docker environment. Override the
base with `staticbridge_api_base` if needed. The filter source is always the
URL currently open in the visitor's browser, so each deployment loads its own
catalogue.

## Static language selection

Generated documents embed the English and Albanian catalogue during rendering.
The language buttons persist `en_US` or `sq_AL` in browser storage and do not
make a network request. Do not proxy a language route, submit to
`admin-post.php`, or vary static HTML by a WordPress cookie.

The generator must omit `/my-account/`, delete any previously generated static
file for it, and purge its CDN key. Account links are suppressed in theme menus.

Run `node --test tests/test_cart.js tests/test_checkout.js tests/test_product.js tests/test_contact.js`
from the repository root. Browser storage must be available for cart changes.

## Shared shell extensions

OneSignal web push is initialized in the shared document head using Web SDK v16.
The app and legacy Safari IDs, prompt copy, and one-page/one-second delay live in
`inc/onesignal.php`. Use the **Custom Code** web integration in OneSignal with
the exact public storefront origin as its Site URL.

Deploy `assets/onesignal/OneSignalSDKWorker.js` with the theme and keep its URL
stable. It must be publicly served as JavaScript over HTTPS on the storefront
origin at `/wp-content/themes/dakabrand/assets/onesignal/OneSignalSDKWorker.js`
(adjust for a different theme installation path). Static storefront hosting must
also serve this path, even if other theme assets are hosted on a separate CDN.
Regenerate published HTML after deploying this integration. Verify a subscription
and test notification on the configured production origin; localhost needs a
separate OneSignal test app.

Bootstrap 5.3.8 is bundled locally and loaded before the theme stylesheet and
script. Configure the `primary`, `footer_information`, and `footer_services`
menu locations in WordPress; the legacy `footer` location remains a fallback.

The public newsletter and contact forms use WPForms Lite when it is active. By
default they use the imported `Newsletter Form NEW` (ID `472025`) and `Contact
Form` (ID `351`) respectively. Change IDs without editing the theme:

```php
add_filter('staticbridge_wpforms_newsletter_form_id', static fn (): int => 472025);
add_filter('staticbridge_wpforms_contact_form_id', static fn (): int => 351);
```

If WPForms is unavailable, the legacy newsletter endpoint filter remains a
fallback. It accepts a JSON object with an `email` property and may return a
user-facing `message` in a successful JSON response.

The `front-page` view is a single full-width photographic Black Friday hero
with generated desktop and mobile backgrounds selected through a responsive
`picture`, a title, subtitle, and direct category and department buttons. It intentionally omits the header and footer and retains a
five-item mobile toolbar for Home, Women, Shop, Man, and Cart on every page. The rendering contract is unchanged.

The `/man/` route uses `page-man.php` and the `man` render view. A guarded
theme-level route also serves it on static/proxy installs that do not have a
matching WordPress page row. Its campaign imagery is owned by the theme, while
New In, Top Deals, and Limited Stock load from the filter API in `catalog.js`.

The `/woman/` route follows the same theme-native campaign contract with
Women-specific imagery, category links, and filter API grids. The two
homepage campaign images lead to `/woman/` and `/man/` respectively.

## Contact and policy pages

The `/contact-us/` page uses the theme's contact form and public store details.
The `/privacy-policy/`, `/terms-conditions/`, and `/refund_returns/` pages share
the policy view and display their WordPress page title and content. Keep the
policy wording in the page editor rather than in the theme.

If WPForms is not active, the contact form is shown only when a delivery
endpoint is configured. A future integration can provide an absolute or
same-origin URL with:

```php
add_filter('staticbridge_contact_endpoint', static fn (): string => home_url('/api/contact/'));
```

The browser sends a JSON `POST` with `name`, `email`, and `message`. A 2xx response
means success and may contain a JSON `message`; errors appear beside the form.
When the filter is empty, the page shows the contact details and an online
messages unavailable notice.

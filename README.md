# Too Graphic 4U

A buildless, custom-coded static storefront for Too Graphic 4U.

## Preview

Open `index.html` in a browser. The mobile navigation, category filters, and shopping bag are interactive. Product checkout is not connected until real product listings and checkout URLs are added.

## Add products

Edit `products.js` and add real listings to `window.TOO_GRAPHIC_PRODUCTS`. Use accurate Tapstitch product information, images, category, and price. The site supports an external `checkoutUrl` for each product.

The storefront is static. It does not send orders to Tapstitch or process payments. Tapstitch's automatic order sync requires a connected ecommerce platform; the site needs a checkout and fulfillment decision before it can take live orders.

## Hosting

The project is connected to Cloudflare Pages and the GitHub repository `taylordrew4u2/toographic4u`. The Pages project uses the `main` branch, repository root, and no build command. Pushes to `main` trigger production deployments.

The default public URL is https://toographic4u.pages.dev. A custom domain is optional and would need to be purchased separately.

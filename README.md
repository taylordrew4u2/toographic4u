# Too Graphic 4U

A buildless static storefront for Too Graphic 4U. It is made to deploy from this repository on Netlify without a paid framework or build step.

## Local preview

Open `index.html` in a browser. The first product drop is not in the catalog yet, so the shop shows a launch-in-progress message.

## Add products

Edit `products.js` and add real products to `window.TOO_GRAPHIC_PRODUCTS`. Use product details that match the Tapstitch listing. The site supports product names, category, price, image URL, alt text, product description, and an optional external checkout URL.

The catalog and bag are a front-end foundation. They do not transmit orders to Tapstitch or process payments yet. Tapstitch order automation requires a supported ecommerce integration. Until one is configured, checkout and fulfillment will need a separate setup.

## Netlify

In Netlify, import the GitHub repository `taylordrew4u2/toographic4u`. Use the default branch `main`, publish directory `.`, and leave the build command blank. Each push to `main` will publish the latest version.

Netlify's `.netlify` working state should stay out of Git if Netlify CLI is used locally.

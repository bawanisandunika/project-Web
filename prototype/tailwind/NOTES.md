# Tailwind Prototype — Notes

## What this folder is

`prototype/tailwind/` reimplements two pages from the custom-CSS prototype
(`prototype/custom/`) with the **Tailwind CSS CDN build, for the prototype
only**:

- `register.html` — registration form with the same fields, labels and
  validation rules as the custom prototype and the live site.
- `catalogue.html` — product catalogue with the same demo products,
  search, category filter, stock labels and "No products found" state.

## CDN note (prototype only)

Both pages load Tailwind from the CDN:

```html
<script src="https://cdn.tailwindcss.com"></script>
```

This CDN build is used **only for these prototype pages**, so the prototype
can be opened directly in a browser with no build step. The live PHP
application does **not** use Tailwind — it uses the hand-written stylesheet
`assets/css/style.css`. The Tailwind CDN must not be treated as the
production styling approach: for a real deployment the styles should be
built and self-hosted, and the CDN script (which needs an internet
connection and evaluates styles in the browser) should be removed.

## Behaviour is identical to the custom prototype

- Same design tokens (primary green `#2E7D32`, light green `#E8F5E9`,
  accent `#81C784`, cream `#FAF7F0`, dark text `#1B3A1F`).
- Same registration validation rules and the same 5 error cases in the
  same order: empty fields, bad email, weak password, mismatched
  confirmation, short phone/address.
- Same demo product data (in the page script for the catalogue; in
  `prototype/custom/js/validation.js` for the custom prototype).
- Client-only: no database, no server, and no storage of any kind
  (no localStorage, sessionStorage or cookies). Successful submits show
  the demonstration message only: "This is a demonstration only. No
  account was created and no data was saved."
- Every login / order / admin button is labelled "Prototype".

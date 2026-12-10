# Campus bulletin-board flyers

Print-ready, US Letter (8.5 x 11 in, portrait), 0.25 in safe margins, fonts embedded.

- `UT-Student-Rentals-Flyer-Light.pdf` - off-white version (default)
- `UT-Student-Rentals-Flyer-Navy.pdf` - high-contrast navy version for crowded boards

Print at 100% / "Actual size" (not "Fit to page"). The three photo slots read from `photos/` (see the README there).

`source/` holds the HTML the PDFs were rendered from (Fraunces + DM Sans in `fonts/`, QR generated with `segno`, PDF rendered with Playwright/Chromium). Regenerate: `python3 source/make_html.py photos && node source/render.js`.

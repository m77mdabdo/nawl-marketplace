# Photo credits

All photos are from [Unsplash](https://unsplash.com) under the free [Unsplash License](https://unsplash.com/license) (commercial use allowed, no permission needed). Unsplash+ photos were excluded. Credit is given here as a courtesy.

They are sample photos for the design only. At launch, product and store photos come from the families themselves.

Treatment: every photo was colour-graded the same way (soft contrast curve, warm shift toward the brand's wool and fuwwa tones, 12% less saturation) so the set reads as one shoot. `design/photos/` holds the graded 2400 px JPEGs; the canvas uses 1600 px WebP copies (most under 200 KB).

| File | Photographer | Original | Used for |
|---|---|---|---|
| `hero-kneading.jpg` | [Merrilee Schultz](https://unsplash.com/@schultzmerr) | [unsplash.com/photos/zZq_Iopl5_Q](https://unsplash.com/photos/zZq_Iopl5_Q) | Home hero (mobile and desktop), install sheet |
| `baker-hands.jpg` | [DDP](https://unsplash.com/@moino007) | [unsplash.com/photos/5CRzqqWzEKQ](https://unsplash.com/photos/5CRzqqWzEKQ) | Family avatar, dispute evidence, desktop product |
| `kneading-light.jpg` | [Duncan Kidd](https://unsplash.com/@we_the_royal) | [unsplash.com/photos/2HMPWWifKrs](https://unsplash.com/photos/2HMPWWifKrs) | Family store cover, desktop product gallery |
| `cookies-bowl.jpg` | [Mae Mu](https://unsplash.com/@picoftasty) | [unsplash.com/photos/kID9sxbJ3BQ](https://unsplash.com/photos/kID9sxbJ3BQ) | Chocolate cookies product, dispute photo |
| `dates-dallah.jpg` | [L Photography](https://unsplash.com/@lphotohraphy) | [unsplash.com/photos/URncnSvN6Kw](https://unsplash.com/photos/URncnSvN6Kw) | Gift box product |
| `baklava-tray.jpg` | [Shoeib Abolhassani](https://unsplash.com/@shoeibabhn) | [unsplash.com/photos/PVL6nXxver0](https://unsplash.com/photos/PVL6nXxver0) | Baklava product, food category |
| `pistachio-pastry.jpg` | [Shoeib Abolhassani](https://unsplash.com/@shoeibabhn) | [unsplash.com/photos/NzNFM69MMnI](https://unsplash.com/photos/NzNFM69MMnI) | Kunafa product |
| `incense-smoke.jpg` | [Ray Albrow](https://unsplash.com/@rayalbrow) | [unsplash.com/photos/vCc-F97wkHk](https://unsplash.com/photos/vCc-F97wkHk) | Incense burner product, incense category |
| `attar-bottle.jpg` | [Sandip Kalal](https://unsplash.com/@atomsmasher) | [unsplash.com/photos/twRdPibWIlQ](https://unsplash.com/photos/twRdPibWIlQ) | Oud oil product, product review |
| `embroidery-hands.jpg` | [Elio Santos](https://unsplash.com/@eliomendes) | [unsplash.com/photos/5ZQn_gWKvLE](https://unsplash.com/photos/5ZQn_gWKvLE) | Embroidered shawl product |
| `sewing-hands.jpg` | [Amari Shutters](https://unsplash.com/@asnanya) | [unsplash.com/photos/_8u5_5zKRrM](https://unsplash.com/photos/_8u5_5zKRrM) | Join Nawl hero, abayas category |
| `pottery-wheel.jpg` | [Yasin Onus](https://unsplash.com/@yasinonus) | [unsplash.com/photos/T96PY8m2ilk](https://unsplash.com/photos/T96PY8m2ilk) | Pottery family avatar |
| `needle-cloth.jpg` | [Kateryna Shevchenko](https://unsplash.com/@kateryna_shevchenko) | [unsplash.com/photos/5u73FX2nYgk](https://unsplash.com/photos/5u73FX2nYgk) | Embroidery category, family avatar in messages |
| `eid-cookie-boxes.jpg` | [Bayu Syaits](https://unsplash.com/@bayusyaits) | [unsplash.com/photos/GqQnkjpIt4I](https://unsplash.com/photos/GqQnkjpIt4I) | Maamoul product (cropped to the boxes) |
| `woven-textile.jpg` | [Joash Castro](https://unsplash.com/@joashcastro) | [unsplash.com/photos/-23UsWq1BNQ](https://unsplash.com/photos/-23UsWq1BNQ) | Spare texture for future banners (uploaded, not used yet) |

## Where the theme uses them

The live theme (`themes/nawl-theme/assets/`) uses resized copies of the photos above:

| Theme file | Made from |
|---|---|
| `video/hero-crafts.mp4` (1280×720, 18 s loop, no sound) and `images/hero-crafts-poster.webp` | `hero-kneading`, `embroidery-hands`, `pottery-wheel`, `dates-dallah`, `baklava-tray` (slow zoom and crossfades) |
| `images/category-food.webp`, `images/tile-food.webp` | `baklava-tray` |
| `images/category-embroidery.webp`, `images/tile-embroidery.webp` | `needle-cloth` |
| `images/category-perfume-incense.webp`, `images/tile-perfume-incense.webp` | `incense-smoke` |
| `images/category-abayas.webp`, `images/tile-abayas.webp` | `sewing-hands` |
| `images/join-band.webp` | `baker-hands` |
| `images/banner-shop.webp` | `kneading-light` |

The hero video is a placeholder made from stills. Real footage of the families will replace them at launch: the story takes any picture per chapter, so new photos or frames drop in without code changes.

## AI-generated film (home scroll story)

Two films, each 181 WebP frames at 12 a second in `assets/film/<story>/wide/` (1280×720) and `assets/film/<story>/tall/` (540×960 centre crop for phones), plus five chapter stills `images/story-<story>-1…5*.webp`, each cut from one 15-second clip made on Higgsfield (31 December 2026) with the prompts in [story-video-prompts.md](story-video-prompts.md): keyframes on Nano Banana Pro, then one Seedance 2.6 clip using them as references. `food`: dates to the ma'amoul box at the door (home page and the food category). `sewing`: a bright, sunlit film from cutting the fabric and the sewing machine to an embroidered dress in a turquoise box with a saffron ribbon (embroidery and abayas categories). No real people; hands only. The original MP4 stays outside the repo. Check Higgsfield's terms for commercial use on the plan in use before launch.

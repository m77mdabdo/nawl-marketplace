# Home scroll story: AI video prompts

One continuous shot for the home page "How Nawl works" story, made as 6 keyframe images and 5 short clips that join end to start, then played by scroll. Same idea as a one-take product film: the camera never cuts, the scene changes in front of it.

Output wanted: 5 clips, 16:9, 1080p, 5 seconds each, no sound, no text, no logos. Plus the 6 keyframe stills.

## Style (paste at the start of every prompt)

> Cinematic photorealistic one-take film, warm soft window light from the right, shallow depth of field, slow steady camera, warm palette of wheat, cream, wool white and terracotta (#9E4F36) with deep brown shadows (#2B2622), a Saudi home kitchen, women's hands only, no faces, no text, no logos, 35mm, film grain, calm and handmade feeling.

Leave the right third of every frame calm and darker: the Arabic captions sit there.

## Keyframes (images)

1. **Ingredients.** Top-down on a wooden kitchen table: a woven palm-leaf basket of soft Medjool dates, a small brass bowl of golden ghee, a mound of semolina, a brass Arabic coffee pot (dallah) at the edge. Morning light.
2. **Kneading.** Same table, closer: a woman's hands kneading golden semolina dough, a little flour in the air, a thin gold ring on one finger, sleeves of a terracotta house dress.
3. **Shaping.** Her hands pressing a ball of dough with date filling into a carved wooden ma'amoul mould, a row of finished shaped ma'amoul on a tray beside it.
4. **Baking.** The tray of ma'amoul coming out of a home oven, golden tops, gentle steam, oven glow on the hands holding the tray with a folded cloth.
5. **Packing.** Hands placing the cooled ma'amoul into a simple cream gift box with paper liners, tying it with a terracotta ribbon.
6. **At your door.** The tied cream gift box held out at an open wooden front door of a Saudi home, warm evening light, a second pair of hands reaching to receive it.

## Clips (image to video, start frame → end frame)

Use keyframe N as the first frame and keyframe N+1 as the last frame, so the clips join without a cut.

1. **1 → 2:** The camera slowly lowers and pushes in from the dates to the middle of the table, where hands start kneading the dough; a little flour drifts up.
2. **2 → 3:** The camera follows the dough as the hands roll a small ball, press a date filling inside and push it into the carved wooden mould.
3. **3 → 4:** The camera glides along the tray of shaped ma'amoul into the warm glow of the oven, and the same tray comes back out baked and golden.
4. **4 → 5:** Steam settles, the camera tilts down to the hands lifting the ma'amoul into the cream gift box and tying the terracotta ribbon.
5. **5 → 6:** The camera rises with the box as it is carried through the house to the open front door and handed over.

Negative prompt (where the tool has one): faces, text, letters, watermark, logo, extra fingers, deformed hands, plastic look, harsh flash, cuts, jump cuts.

## Optional: turntable

A 6-second 360° turntable of the tied gift box on a cream surface, same light, for an "every angle" moment after the story.

## After generating

Send the 5 clips (and the 6 stills). They get joined into one 25-second take, exported as a frame sequence (WebP, about 24 frames a second of story) and played on a canvas as the reader scrolls; the stills stay as the plain-list fallback and the phone crops.

## What was made (31 December 2026)

Done on the free plan to fit its allowance: three keyframes instead of six (ingredients on the table; hands pressing ma'amoul into the mould; the tied gift box handed over at the door), each made with the earlier ones as references, then a single 15-second Seedance 2.6 clip, 1080p, no sound, with all three as references and this prompt:

> One continuous cinematic shot with no cuts, slow steady camera, warm soft window light, photorealistic, 35mm film grain. It starts exactly on the first reference image: a wooden kitchen table with a basket of dates, a brass bowl of ghee, semolina and a brass dallah. The camera slowly glides down and pushes in across the same table as a woman's hands in terracotta sleeves begin kneading the semolina dough, then press a date-filled ball into a carved wooden ma'amoul mould next to a tray of shaped ma'amoul, matching the second reference image. The camera keeps moving and follows the finished ma'amoul into a cream gift box tied with a terracotta ribbon, then rises with the box as it is carried to an open carved wooden front door in warm evening light, where a second pair of hands receives it, ending exactly on the third reference image. Faces never visible. No text, no logos, no cuts.

The result has one visible jump at about 2.5 s (table to mould); the rest is one take. Chapters sit at 0, 3, 6, 9 and 12 s: ingredients, shaping, packing, on the way, at the door.

## Sewing film (31 December 2026)

A first, dark version matched to the food film (same table, door and hands) was replaced by a brighter one on request: cutting, sewing, colour and new packaging. Seedance 2.6, text only (no references), 15 s, 1080p, no sound:

> Bright, joyful, colourful cinematic film in a sunlit sewing room of a Saudi home: white walls, big window, soft morning sunshine, airy and cheerful, high-key light. Vivid but tasteful colours everywhere: saffron yellow, turquoise, rose pink, emerald green and coral. Smooth flowing camera that moves from moment to moment. 1) Top view of a large light wooden cutting table with rolls of bright fabric, rainbow spools of thread, a pin cushion, a tape measure and big tailor's shears. 2) A woman's hands with a gold ring unroll a saffron and turquoise patterned fabric and cut it along a chalk line with the big shears, the blades gliding cleanly through the cloth. 3) The camera follows the cut pieces to a sewing machine: her hands guide the fabric under the needle, coloured thread running, quick precise stitches, sunlight on the fabric. 4) Close-up of hand embroidery adding small coral and emerald flowers with gold thread around the neckline. 5) She shakes out the finished bright embroidered kaftan-style dress and holds it up against the sunny window, the colours glowing, then folds it neatly. 6) New packaging: she lays it in a turquoise box lined with pink tissue paper, adds a small blank card and a sprig of dried flowers, closes the lid and ties it with a saffron yellow satin ribbon, and the box is handed into a second pair of happy hands in the sunlight. Faces never visible. Photorealistic, crisp, 35mm, no text, no logos, no watermark.

Several shots joined by cuts. Chapters at 0, 3, 6, 9 and 12 s: cutting, the sewing machine, embroidery, wrapping, into the buyer's hands. The story uses the `bright` tone: a lighter shade only behind the captions, so the colours stay.

To add a film for another craft: make it the same way, cut it with the ffmpeg commands below, add its captions to `nawl_theme_stories()` in `inc/story.php` and its categories to `NAWL_THEME_STORY_FOR_CATEGORY`.

```
ffmpeg -i film.mp4 -vf "fps=12,scale=1280:720:flags=lanczos" -c:v libwebp -quality 58 -compression_level 6 assets/film/<story>/wide/%03d.webp
ffmpeg -i film.mp4 -vf "fps=12,crop=608:1080:(iw-608)/2:0,scale=540:960:flags=lanczos" -c:v libwebp -quality 55 -compression_level 6 assets/film/<story>/tall/%03d.webp
```

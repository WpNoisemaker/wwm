# Brand identity brief: Top Weddings Africa

Give this file to Claude together with the screenshots in the `brand-refs` folder, and ask: **"Create the full brand identity described in this brief, based on the design of the site in these screenshots."**
Everything below is fact about the business as it runs today.

---

## 1. Your task

Create a complete, ready-to-use brand identity for **Top Weddings Africa** (topweddings.africa), **derived from the design of the website as it is today** (section 7 and the screenshots). The site's design is the source of truth: the brand should look like it was always the brand of this site. Codify, name and extend what is there; do not replace the palette, typeface, logo or shapes with new ones. Anything new you add (sub-brand treatments, print rules, social templates) must use only the site's existing colours, type, radii and motifs. Deliver every item in section 9. Where this brief leaves something open, choose, then say what you chose and why in one line. Do not invent facts about the company (awards, numbers, founders, testimonials, partners) beyond what is written here.

## 2. The company

- **Name:** Top Weddings Africa. Always written in full, in title case. Never "TWA" in public copy.
- **Web address:** the platform currently runs at weddingwebsites.io; topweddings.africa is the brand domain.
- **Based in:** Abuja, Nigeria. Serves African couples at home and in the diaspora (Lagos, Abuja, Accra, Nairobi, Kigali, London, Houston, Toronto, Dubai and more).
- **What it is:** a wedding platform with a full company behind it. It is presented as one company with in-house departments, not a marketplace.

### What it offers
1. **Wedding pages:** one link holding the invitation, love story, schedule, venue, RSVP, wall of love (wishes and voice notes), guest photos, gifts, spraying (cash gifts sent online) and livestream.
2. **The Buzz Chart:** wedding pages ranked by real guest activity (visits, RSVPs, wishes, gifts, sprays, shares). The top five trend on the homepage, billboard-style.
3. **Vendors:** photographers, planners, caterers, gele artists and others, added by couples to their pages and reviewed by couples and guests.
4. **Wedding services**, run by the company: car hire, honeymoons and travel, shortlets and vacation homes, professional home organisation. Partners are shown only as a moving logo strip, mentioned casually.
5. **Marriage counselling and therapy:** certified human counsellors and therapists, booked by the hour, with anonymous options.
6. **Love Shop:** wedding keepsakes such as a digital video frame, a vow book, a couple portrait and a memory box.
7. **Anonymous Community:** text-only posts under pen names about relationships, weddings, marriage and family. Always called "Anonymous Community".

### Plans (paid once per wedding, never monthly)
- **Free:** black and white only. Free pages can buy single add-ons, which turn them into **Basic** pages.
- **Pro:** the couple's own colours, squad, guest photos, entry passes, no ads.
- **Premium:** every feature plus ten Premium designs; the team can run the page.
- **High Society:** custom quote only, never a price. Full event branding: monogram, invitations, signage, livestream crew, an event manager.

## 3. Audience

- **Primary:** engaged African couples aged 24–40, mostly organised, phone-first, culturally proud, aspirational. The bride often leads the planning.
- **Secondary:** their guests, many of whom see the brand first through a shared wedding link on WhatsApp, often on a mid-range Android phone with a slow connection.
- **Also:** parents and aunties (respect, clarity, nothing flippant); vendors; people seeking counselling (privacy, calm, trust).

## 4. Positioning

- **Category:** the home of African weddings online, a place for the page, the people and the conversation.
- **Promise:** your wedding, seen and celebrated, by everyone who loves you, wherever they are.
- **Hero line in use:** "African Weddings Everyone Is Talking About". Keep it, or propose stronger options alongside it.
- **Difference:** made for African wedding culture (owambe, aso-ebi, spraying, the squad, many ceremonies, family abroad) rather than adapted from a Western template.

## 5. Personality

Joyful, proud, polished, warm. Celebratory, but never loud or cheap. Premium, but never cold. Pan-African, not tied to one country or ethnic group.

**It is not:** kitsch, clip-art "tribal" pattern, stock-photo generic, or a fintech or dating app.

## 6. Voice and copy rules (non-negotiable)

- Plain, direct and warm. Write like a competent human copywriter.
- Strict grammar: never drop prepositions or articles; keep agreement and tense correct.
- No hype words ("revolutionary", "seamless", "bespoke"). Premium is "customisable", not "bespoke".
- Never put the word "free" next to "Create your page".
- Reviews "come from couples and their guests".
- Say "we" for the company. Partners are mentioned lightly, if at all.
- Greetings in many languages are part of the brand: Barka da aure!, Ẹ kú ayẹyẹ!, Hongera kwa harusi!, Ayekoo!, Una go last o!, Halala!, Félicitations!, Nnọọ!

## 7. The design of the site (the source of truth)

The site has one stylesheet with three moods. Build the identity from these exact values.

### The idea behind it
Calm, frosted, premium device UI, like a high-end control panel or smart-home app, carrying very human, joyful content. Two reference moods:
- **Night (the default):** charcoal into royal navy, a mosaic of small rounded tiles, lighter "on" tiles, slider pills with a `||` grip, grey labels over white values, small solid white glyphs, a tick scale with one blue tick.
- **Day:** a steel-slate sky, squircle photo tiles, one large frosted glass card glowing blue-to-cream at its foot, round translucent buttons, a solid white pill, Urbanist Light type, dot-matrix numerals.
- **Mono:** the black-and-white version of both, used for Free wedding pages (photos are greyscaled too).

### Dark mode and light mode
The site has both, and the brand must be designed for both with equal care.
- **Dark mode ("night")** is the default for every visitor. Its colours are charcoal into royal navy.
- **Light mode ("day")** is one tap away (the moon/sun button in the header) and is remembered per visitor. It is a misty steel-blue sky with white type, white glass and a solid white pill. It is not a white page.
- Both modes share the same layout, type, shapes, logo and accent. Only the colour tokens change.
- Every deliverable must be shown in **both** modes side by side: logo lockups, colour system, type specimens, the Buzz Chart billboard, wedding page header, social templates and email. Give each mode its own complete token set.
- Where a mode-independent version is needed (print, invoices, email bodies on white, app icon), define it explicitly, and say which mode it derives from.
- The `theme-color` browser bar colour changes with the mode; give a value for each.

**Contrast, measured on the current tokens (WCAG):**
| Pair | Ratio | Status |
|---|---|---|
| Night ink `#EEF1F6` on darkest/lightest bg | 14.9 / 8.4 | Pass |
| Night ink 2 `#C3CAD6` | 10.3 / 5.8 | Pass |
| Night ink 3 `#8B94A6` (labels) | 5.6 / 3.1 | Fails at the navy end for small text |
| Pill text on pill (both modes) | 10.3 / 14.3 | Pass |
| Accent `#3D7BFF` on night bg | 4.0 | Large text and icons only |
| Day white text on day bg, top to bottom | 4.3 → 2.5 | **Fails for body text on the lower, paler part** |
| Accent `#3D7BFF` on day bg | 1.1 | **Fails; invisible as text** |

Light mode needs work. Fix these within the existing palette: deepen the day sky's lower stops a little (keep the same steel-blue hue and the white type), put body text on a glass panel where needed, or define a day-mode accent that keeps the same blue family. Keep the look in the screenshots. Report the new ratios.

### Logo as used
An ampersand "&", drawn in a thin line, inside a round translucent button (the same button style as the account and menu buttons), with the wordmark "Top Weddings Africa" in Urbanist Light beside it. The "&" stands for the couple, joined. **Keep this mark.** Refine it (stroke weight, optical sizing, a solid version for small sizes and print), but it must remain recognisably the same "&" in the same round button.

### Colour (exact tokens)
| Token | Night (default) | Day | Mono night |
|---|---|---|---|
| Background | `linear-gradient(135deg, #181D25 0%, #1E242E 30%, #232D40 58%, #2A3A5E 82%, #304476 100%)` | `linear-gradient(180deg, #677E88, #7F93A0 42%, #8A9CAD 72%, #93A5B6)` | `#111111 → #2B2B2B` |
| Solid background | `#1F2531` | `#7B8F9B` | `#191919` |
| Ink (primary text) | `#EEF1F6` | `#FFFFFF` | `#EEF1F6` |
| Ink 2 (secondary) | `#C3CAD6` | white 90% | — |
| Ink 3 (labels) | `#8B94A6` | white 74% | `#8E8E8E` |
| Glass panel | white 4.5% | white 13% | — |
| Glass border | white 10% | white 30% | — |
| Tile / tile "on" | white 3.5% / 14% | white 10% / 27% | — |
| Pill (main button) | `#EEF1F6` with ink `#1A2030` | `#FFFFFF` with ink `#34424E` | `#F2F2F2` / `#111111` |
| Accent (one blue tick, never large areas) | `#3D7BFF` | `#3D7BFF` | white |
| Glow under the big card | blue `rgba(61,123,255,.34)` + lavender `rgba(140,160,220,.16)` | blue `rgba(98,166,240,.95)` + cream `rgba(244,228,186,.9)` | white |
| "Sky" gradient (photo and hero fills) | `#2C4170 → #5B5C6C` | `#6EAAE6 → #9DC0DD → #C6D2CC → #E3DABF` | greys |

Couple colour swatches on Pro pages: `#6EAAE6`, `#E3DABF`, `#7B2D43`, `#C9A24B` (gold, also used for High Society).

### Type
- **Urbanist** only (variable, 100–900), self-hosted. The naira sign ₦ and the Yoruba letters Ẹ and Ọ have been drawn from Urbanist's own letters to match.
- Headings: **weight 300 (Light)**, very large on hero (about 64px on phone), letter-spacing −0.012em, line-height 1.12. Display moments use weight 200.
- Body: 400, 15px, line-height 1.45. Eyebrows and labels: 12px in Ink 3, slightly tracked.
- Weight 500–700 only for small numbers and ranks.
- **Dot-matrix numerals** (custom SVG digits made of dots) for counts, prices and Buzz Chart ranks.

### Shape
- Round icon buttons (50%). Pill buttons and fields (999px).
- The big glass card has a 44px radius; photo cards 36px; small mosaic tiles 13px with a 5px gap. Other panels 16–26px.
- Photo tiles use a **squircle** (superellipse) mask.
- Glass: translucent white fill, thin light border, `backdrop-filter: blur(10px)`, soft, long, low shadow (`0 30px 60px -30px rgba(0,0,0,.6)` at night).
- Icons: thin outline, 1.4px stroke, round caps and joins, 18px; small solid white glyphs where something is "on".
- Motion: gentle ease `cubic-bezier(.2,.8,.2,1)`; numbers pop in softly.

### Motifs
- Bunting of African flags (plus UK, US, Canada, Australia, Switzerland) scrolling right to left under the header.
- Greetings that change in the hero ("Barka da aure!", "Ẹ kú ayẹyẹ!" and more).
- Buzz Chart: big bold rank numbers, #1 largest, shown like billboards.
- A floating glass bottom bar on phones with a solid white round "+" in the middle.
- One solid white pill for the main action and translucent pills for everything else.

### Screenshots
The `brand-refs` folder has phone and desktop shots in **dark mode (`dark-…`) and light mode (`light-…`)** of the homepage, pricing, the Buzz Chart, a Premium wedding page and a Free (black-and-white) wedding page. Match them.

## 8. Constraints

- It must work at 16px (favicon) and as a phone home-screen icon (maskable PNG, safe zone).
- It must read well in dark mode, in light mode, and on plain white (emails, invoices, print).
- Colours must pass WCAG AA for text on their intended backgrounds. State the contrast ratios.
- It must carry the naira sign (₦) correctly in the chosen typeface.
- No new brand colours. The core palette is the night gradient, the inks, white glass and the single blue accent. Gold `#C9A24B` is reserved for High Society.
- No new typeface. Urbanist only.
- It sits beside couples' own wedding colours without clashing. The brand frames a couple's page; it never dominates it.
- Fonts must be free for web use (Google Fonts or open licence).

## 9. Deliverables

1. **Strategy page:** positioning, promise, personality, three to five brand values.
2. **Logo system** (a refinement of the existing "&" in the round button, not a new mark): primary lockup, mark alone, wordmark alone, horizontal and stacked; light and dark versions; clear space and minimum sizes; misuse examples. Supply SVG code.
3. **Colour system:** core palette with HEX, RGB and contrast ratios; night, day and mono themes exactly as tokenised above (you may add tints, but never replace them); the one blue accent; semantic colours (success, warning, error); a rule for the Free tier's black and white.
4. **Type system:** display, heading and body styles with sizes, weights and line heights for phone and desktop; numeral style for ranks and prices.
5. **Graphic language:** glass surfaces, corner radii, the billboard rank style, bunting, photography direction (real African couples, natural light, joy, no stock clichés), iconography style.
6. **Voice guide:** do and don't pairs, with ten sample lines (hero, button, empty state, error, email subject, WhatsApp share text).
7. **Applications** (mocked up): homepage hero, a wedding page header, the Buzz Chart billboard, a WhatsApp link preview (1200×630), an Instagram post and story, a branded email header, an invoice header, a High Society monogram example, and a sub-brand treatment for Counselling, Love Shop and Services.
8. **Design tokens:** one block of CSS custom properties (`--bg`, `--ink`, `--ink-2`, `--ink-3`, `--accent`, `--glass`, `--glass-line`, radii, type scale) matching the site's existing token names, so the site can adopt it with no visual break.
9. **One-page summary** a printer or freelancer could work from.

Present it as a single, well-structured document, with the SVGs and the token block in code blocks so they can be copied straight into the site.

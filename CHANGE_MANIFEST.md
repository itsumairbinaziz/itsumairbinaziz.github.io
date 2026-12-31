# Portfolio hero preview — Stage 2 (hero only)

Date: 2026-12-31
Status: Implemented, awaiting user approval. Remaining sections NOT built.

## Files
- `index.html` — complete hero preview (single file, logo embedded; Three.js/GSAP/fonts via CDN for preview only, self-hosted in final cPanel build)
- `assets/logo-white.png` — user's white-MU logo, transparent padding trimmed only, artwork untouched
- `assets/logo-dark.png` — user's dark-MU logo, transparent padding trimmed only, artwork untouched
- `CHANGE_MANIFEST.md` — this file

## What to test
- Build / Design / Grow buttons (or keys 1/2/3): same MU-mark particles morph between forms
- Drag to rotate; in Design mode drag across the mark to paint, drag outside to rotate
- Scroll: camera moves; rendering stops when hero is off-screen or tab hidden
- Mobile: fewer particles, copy panel over canvas for readability
- Reduced motion and WebGL-unavailable fallback (logo image)

## Theme (sampled from user's screenshots/logo)
Navy #10182A, cyan #00B6D3, white #FFFFFF, grey #707070, charcoal #222222.
Fonts: Space Grotesk headings, Inter body. Dark-only.

## Open items (not in this stage)
- Designs original files requested from user (all live-carousel pieces + SK Patel Chemical + profile picture with name, no repeats)
- Journey "Projects Completed" correct number still to confirm (earlier supplied 2+)
- Verification: JS syntax checked with node --check; browser/device run is user's preview test (not claimed here)

## Fix round 1 (2026-12-31, user screenshot: flat logo only, hero not approved)
- Cause: preview environment did not load external CDN scripts/fonts (Three.js, GSAP, Google Fonts), so the WebGL fallback logo showed and fonts fell back.
- Fix: preview is now fully self-contained — Three.js, GSAP, ScrollTrigger, Space Grotesk and Inter are embedded in index.html; zero external loads. Fallback now states the exact failure reason and asks to open index.html in a browser.
- Desktop: strict left/right halves, 3D object centred in right half with aspect-fit scaling, no overlap. Headline max 47px; hero fits 1366x768 including mode bar.
- Header: 8 social icons added (desktop). "Stage 2 preview" note removed.

## Fix round 2 (2026-12-31, user: faint dots, MU mark not recognisable)
- Points replaced with solid lit voxel cubes (InstancedMesh, MeshStandardMaterial + hemisphere/directional/point lights): one cube per filled logo cell (~1,500 desktop), white + cyan, two cyan squares included, cubes overlap cells so no gaps.
- Load assembly: cubes fly in from scattered positions (kept inside right half) and build the mark over ~2.3s, staggered left-to-right.
- Browser frame: glass panel + top bar with three dots + address pill, subtle, behind mark; fades down in Design/Grow.
- Right-half guarantee: camera lookAt fixed to centre (review found lookAt panning object behind headline — fixed), aspect-fit scale, glow/grid shrunk inside right half.
- Design: domed solid sculpt, larger overlapping cubes, paint retained. Grow: solid voxel bars filling column spacing, rising skyline + arrow tip.

## Fix round 3 (2026-12-31, user: hero must feature me, not only logo)
- Note: attached photo file did not arrive; used his live-site portrait (About photo), background removed with rembg/isnet alpha matting — original pixels only, face/body unchanged. Replaceable when he uploads the intended photo.
- Cut-out photo is main subject front layer (right half), cyan rim silhouette + soft shadow, layered parallax with mouse and phone tilt (deviceorientation, iOS permission on first tap).
- MU voxel mark + browser window moved to backdrop behind him (scaled .8): Build assembles behind, Design floating rings/squares + drag paints backdrop canvas only (photo occludes face), Grow rising columns/arrow + rising particles behind.
- Mobile: scene below headline (group y -1.25), text uncovered.

## Fix round 4 (2026-12-31, user: logo hidden, pasted-on, weak depth)
- Browser window larger around him; voxel MU mark offset up-left of his head, photo shifted right — whole mark visible.
- Lower body alpha-faded into background (smoothstep bottom 26%), photo raised above mode bar, cyan rim doubled/stronger, dark shadow softened (.42->.2).
- Stronger parallax (photo .3/.34, backdrop opposite .17, particles/elements .42-.5) + idle floating.
- Load sequence: voxels assemble window first (~1.55s), then he fades/rises in front.
- Dramatic mode staging: Build window+logo centre-left, Design logo sculpt shrinks upper-left + paint/elements, Grow columns full-width behind + particles; photo position shifts per mode.

## Fix round 5 (2026-12-31, professional black-suit photo supplied)
- Cut out only Umair from professional_img.jpg (1080x1080 -> 749x866 crop, original pixels/resolution, rembg isnet alpha matting, clean hair edges); blue smoke + top-left logo/name removed. Face/hair/suit unchanged.
- Cyan rim strengthened (opacity 1 + .55, larger offsets) so dark suit outline reads on navy; bottom alpha fade; above mode bar; MU logo behind fully visible (round 4 staging kept).
- Scroll bug fixed: header gets solid navy background + blur + cyan hairline after 24px scroll; hero text no longer overlaps menu.

## Fix round 6 (2026-12-31, umair-hero.png supplied, use exactly as-is)
- Attached transparent-edge photo used exactly as supplied (1080x1080 PNG embedded as-is, no re-cut, no filter/tint/halo/shadow/rim/fade, full brightness; shade gradient no longer darkens right half).
- Large and centred in right half, fit-scaled so right edge is not cropped.
- Browser window + large MU voxel logo removed from hero (backdrop hidden all modes).
- 4 floating 3D glass cards (Web/Design/Meta Ads content per mode, flip on switch) at different depths + 90 small voxel blocks + particles; nothing over face/suit.
- Cards/photo parallax with mouse/phone tilt + idle float; Design/Grow change only cards/effects.

## Fix round 7 (2026-12-31, umair-cutout.png supplied)
- Photo moved to plain HTML img layer: original pixels/colours, opacity 100%, no filter/blend/overlay/vignette/tint/fog/smoke; WebGL photo + old smoke photo deleted from scene.
- Soft bright cyan glow behind him only (CSS radial, z below photo); bottom 10% fade via mask only.
- Cards: SEO removed; only Web Design, Graphic Design, Meta Ads (3 cards), repositioned fully visible/readable, clear of face/body/headline; mini voxels pushed to edges.

## Fix round 8 (2026-12-31, cards/cubes/hint only; photo+glow untouched)
- All 3 service cards repositioned fully inside right half (fit-checked 1366x768), none behind him or cut at edge.
- Mini cubes 90 -> 30, edge strips at varied depths, clear of card text and body.
- Hint text corrected: mouse moves photo/cards in layers (Design: drag paints backdrop; Grow: particles rise).

## Fix round 9 (2026-12-31; photo/brightness/glow untouched)
- Meta Ads card raised fully onto first screen at 1366x768 without scrolling.
- Canvas + shade translate with scroll: cards/cubes/particles leave together with hero, never over next section.
- Grow rising bars + upward arrow restored behind him (canvas below HTML photo, behind cards); active card highlighted per mode (Web=Build, Design=Design, Meta=Grow; scale 1.14 + full white, others dimmed).
- Cubes moved behind card plane (z -1.5..-1.05): never over card text.

## Stage 3 (2026-12-31, hero APPROVED and locked — do not change)
- Our Process section built below hero: 5 numbered glass steps (Web Designing, Graphic Designing, Digital Marketing, Meta Ads, Web Hosting) with icons, connecting line, scroll-reveal stagger, hover lift; navy/cyan theme, Space Grotesk/Inter; responsive 5/2/1 columns; reduced-motion respected.
- Hero unchanged. Stop: awaiting approval before next section.

## Fix round 10 (2026-12-31; hero photo/glow unchanged, Process content unchanged)
- Hero cards moved from WebGL to viewport-relative HTML glass cards (clamp width, % positions, Meta bottom:16% right:2.6%): cannot clip at any screen size incl. 1318x934; parallax/float/highlight preserved.
- Our Process: glowing SVG path draws itself on scroll through the five steps, alternating step offset, 3D icon hover (translateZ/rotate), card text 16px / headings 21px; path hidden + lightweight on mobile.

## Stage 4 (2026-12-31, Hero + Our Process APPROVED/locked)
- Creative Expert section: 3 tilt cards (Web Designer & Developer / Graphic Designer & Branding Expert / Digital Marketing & Meta Ads Specialist), each with own 3D visual (browser window, design pen+swatches, growth chart+arrow), no repeated photo.
- Each card: Facebook, Instagram, GitHub, Behance, LinkedIn, WhatsApp links; click/Enter expands role skills (listed services only).
- Distinct layout from Our Process; responsive 3/1 columns, tilt hover-only, reduced-motion respected. Nav Creative Expert links to section.
- Stop: awaiting approval before next section.

## Stage 5 (2026-12-31, Hero/Process/Creative Expert APPROVED/locked)
- Designs section on grey #707070 band with exact supplied files (web copies only resized/CMYK->RGB for browser display, artwork unchanged, object-fit contain, no crop/recolour/redraw):
  SKP-Patel-Chemical-logo.jpg, logo.jpg (Timension), final-01.jpg (Muhammad Umair), Adtaxify_logo_varient_expand-05.jpg, Profile_Picture_with_name.png (file content is Market Nest logo).
- 3D tilt pieces (mouse + touch drag), tap/Enter opens large detail lightbox with close button, backdrop click and Esc; body scroll locked while open.
- Note: no profile-picture or MU-crown file among attachments; nothing placeholdered.
- Stop: awaiting approval before next section.

## Stage 5 redesign (2026-12-31, user rejected grey flat boxes)
- Designs only redesigned: navy theme background, soft cyan spotlight, reflective floor; grey band removed.
- 3D rotating coverflow showcase: centre piece large, others curve away; drag/swipe, arrows, dots, keyboard arrows/Enter.
- Brand mockups with exact supplied logos (contain, no redraw/recolour/distortion): SK Patel chemical drum label, Timension business card, Muhammad Umair shop sign, AdTaxify website screen, Market Nest shopping bag.
- Centre tap opens detail: mockup labelled "mockup, not a real client product" + plain original logo; close button/backdrop/Esc.
- Stop: awaiting approval.

## Stage 5 fix round (2026-12-31)
- Selected piece exactly centred (translateX calc -50%) and ~60% larger (640px stage piece, 440px scene).
- Logos centred on mockups with margins; SK Patel drum label enlarged (225px logo), AdTaxify centred on laptop screen.
- Realistic mockups: drum with lid/curved label/ribs/reflection streak; paper bag with handles/folds; AdTaxify laptop with lid/camera/base; thick stacked business cards with soft shadows. Logos exact.
- Showcase rectangle outline removed; cyan focus outline only for keyboard (:focus-visible).
- Detail close is a clear "× Close" pill below the header (top 96px); Escape/outside tap close kept.
- Stop: awaiting approval; next section not started.

## Stage 5 fix round 2 (2026-12-31)
- AdTaxify laptop rebuilt: lid with camera, logo centred inside screen only (absolute inset, contain, padded — no white rectangle below), hinge, keyboard base in perspective with key grid + trackpad notch.
- Drum ribs/highlight no longer cross SK Patel label (ribs removed, label above highlight).
- Scene/stage taller, caption clear below every mockup (no overlap).
- Stop: awaiting approval.

## Stage 5 fix round 3 (2026-12-31, from user screenshot)
- Laptop lid given explicit width/height (was collapsing to a line in centre); hinge/base explicit widths; logo inside screen only.
- Side pieces scaled down (0.86/0.72) and offset reduced so nothing clips at edges; centre stays largest.
- Showcase outline now only when navigating by keyboard (Tab adds kb class); mouse/touch never shows it.
- Stop: awaiting approval.

## Stage 6 (2026-12-31, Designs APPROVED/locked)
- Journey section: cyan #00B6D3 band like current site, exact supplied text, animated counters Satisfied Clients 4+, Projects Completed 2+ (confirmed), Websites Designed 5+, Ad Campaigns Managed 7+.
- 3D glass tilt cards on cyan, numbers float at depth; counters ease up on scroll, reduced-motion instant; responsive 4/2 columns, lightweight.
- Drum label lines already removed (verified in code); caption clearance kept.
- Stop: awaiting approval before About.

## Stage 6 redesign (2026-12-31, flat boxes rejected)
- Journey: glowing 3D road into distance (perspective plane, glowing centre dashes + edge lines, horizon glow); sticky stage, scroll travels through 4 stops — normal scrolling, never trapped/hijacked.
- Each stop: giant 3D-extruded number assembling with voxel blocks + count-up, own object (handshake / stacked blocks / browser window / rising chart); counters 4+/2+/5+/7+, same heading + sentence.
- Background travels deep navy #10182A -> cyan #00B6D3 across the section.
- Mobile: narrower road, smaller objects, lighter; reduced-motion: static stacked stops on navy->cyan gradient, final numbers shown.
- Horizontal scrollbar fixed: html/body overflow-x clip.
- Stop: awaiting approval.

## Stage 6 fix (2026-12-31, sticky scene broken in user recording)
- Cause: pinned/sticky scene failed (ancestor overflow-x:clip from scrollbar fix can break position:sticky), leaving blank scroll area after first stop.
- Pinning dropped entirely: four stops along a vertical glowing 3D road in normal page flow, alternating sides on desktop, road on left on mobile; each stop animates in (voxel blocks assemble, number counts up, object) as it enters view via IntersectionObserver.
- Background gradient deep navy -> cyan down the section; same heading/sentence/counters/objects; reduced-motion static visible.
- No blank space, no trapped scrolling, total height is content height only.
- Browser scroll test NOT RUN in workspace (no headless browser); structure verified in code. Awaiting user recording.

## Stage 7 (2026-12-31, Journey APPROVED/locked)
- About: exact supplied text; photo in tilting 3D layered frame (inner/outer depth rings, photo at translateZ), three skill chips orbiting the frame (Web Designing / Graphic Designing / Digital Marketing), orbit radius outside frame so face is never covered; different layout from hero.
- Client Feedback: one large 3D glass quote card, exact quote, Muhammad Anus, Professional Tax Expert; no invented reviews, no star ratings, no client photo.
- Readable, mobile stacked, no sideways scroll, no blank gaps; reduced-motion stops orbit.
- Stop: awaiting approval before Contact/Footer.

## Stage 8 (2026-12-31, Feedback APPROVED/locked, untouched)
- About fixes: orbit contained inside photo column (inset 0, radius 215px max — never crosses into text at any size); photo much larger (~85%+ frame height, 132% width, bottom-anchored, face clear of labels).
- Contact Us: heading "Take Your Brand Beyond the Ordinary", exact text, address, phone, both emails (each opens shown address), WhatsApp button (wa.me/923392048817), form name/email/message posting to contact.php (PHP handler in final cPanel stage).
- Footer: charcoal #222222, logo + name, quick links, contact details, all 8 social links, © Muhammad Umair.
- Stop: awaiting approval; final stage = cPanel package + PHP + upload steps.

## FINAL PASS (2026-12-31, all sections APPROVED, design unchanged)
- Link audit (code): all menu anchors resolve (#home/#creative-expert/#designs/#journey/#about/#contact), View My Work -> #designs, all 8 socials + WhatsApp + tel + both mailto present and correct.
- Preview notes/placeholder text removed (grep clean); fallback message neutral.
- Speed: photo compressed PNG 731KB -> WebP 54KB embedded (hero+about), page 2.77MB -> 1.38MB; design images already WebP; About image lazy; hero 3D pauses off-screen/hidden tab (existing); orbit animation pauses off-screen.
- SEO: title, meta description, canonical, Open Graph + Twitter card, og:image assets/share.jpg (1200x630), favicon.
- contact.php: sends to itsumairbinaziz@adtaxify.com, validation (name/email/message, length, header-injection guard), honeypot + link-count spam protection, redirects with clear success/error message shown in form. php -l syntax OK.
- Final ZIP: index.html + contact.php + assets/ + README-CPANEL-STEPS.md (subdomain test first, full backup, then replace WordPress keeping old files as undo).
- NOT TESTED in workspace (no browser): visual check at 360/390/768/1366/1920, real mail delivery, cPanel upload. User subdomain test is the verdict.

## Intro loader (2026-12-31, approved design unchanged, awaiting approval)
- Deep navy overlay created by JS only (no JS = site fully visible). Voxel blocks sampled from actual logo file fly in and build MU mark (44-grid desktop, 30 mobile).
- Percentage follows real tasks: fonts 30, hero photo decode 30, window load 20, remaining images 20. Hard cap 4s: opens anyway, rest loads in background.
- At 100%: two cyan squares top-right glow and scale x26 into portal, overlay zooms/fades ~1.5s (camera fly-through).
- Hero reveal order: header, headline, sub, buttons, photo+glow rising, three cards stagger in. Photo colour/brightness untouched (opacity/translate only).
- Once per browser session (sessionStorage), Skip button. Reduced motion: simple fade.
- NOT browser-tested in workspace; user preview verdict pending. Final ZIP to be rebuilt after approval.

## About redesign + loader solid fix (2026-12-31, awaiting approval)
- About: orbiting/rotated labels and boxed frame removed completely. Large free-standing cut-out photo left, soft cyan glow behind, bottom 10% fade only, colour/brightness unchanged. Large thin MU mark behind at low opacity, turns in 3D with mouse, behind photo (never over face). Right: heading + same paragraph, three level horizontal skill rows (Graphic Designing, Website Development, Digital Marketing) with 3D icons lifting on hover, Get a Free Consultation button. Mobile: photo first, then text.
- Loader fix: solid navy overlay created by an early script immediately after <body> (z-index 999, opaque #10182A) before page paint, reused by loader script — headline can no longer show through during loading.

## About restored + loader v2 logo-trace (2026-12-31, awaiting approval)
- About restored to recording version: boxed 3D layered frame, orbiting skill labels inside photo column, photo ~85% frame height bottom-anchored. Do not change further.
- Loader v2 (voxel removed): solid navy; cyan light traces rounded-square frame as progress ring following real loading; M draws stroke by stroke, then U, both fill solid white; two cyan squares drop in one at a time with bounce; shine sweeps finished logo (exact logo file fades in as final state); name + % fade in below. At 100%: logo pulses once, squares fly to centre and expand into two diagonal cyan panels sliding apart revealing site; hero animates as before. Site hidden behind solid navy until panels open. Skip, 4s cap, once/session, reduced-motion fade kept.

## Two fixes (2026-12-31, awaiting approval)
- About labels: all rotation removed (orbit spin + chip counter-rotation gone). Labels fixed at frame edges inside photo column, text always horizontal/upright, gentle 8px up-down float only (staggered), fully visible, clear of face. Verified in CSS over full cycle: no rotate in label animation.
- Loader: only one logo at a time — drawn SVG strokes fade out as exact original logo file fades in; stage aspect matched to logo file (720x666) and SVG viewBox aligned to same box, so no offset double logo.

## Four fixes (2026-12-31, awaiting approval)
- Loader: drawn + image logo in one fixed-size centred container, both absolute inset 0; drawn layer fades out and is removed from DOM before image appears — never two logos, even while fading.
- Loader shine + diagonal panels: position fixed, 100vw x 100dvh, above everything incl header.
- About: frame+labels subtle 3D tilt following mouse, max 8deg, gentle idle sway (~3deg), text never upside down/sideways.
- Nav scrollspy: active item + cyan underline follow section on screen (Home/Creative Expert/Designs/Journey/About/Contact) on click and scroll; Contact activates at page bottom.

## Loader final simplification (2026-12-31)
- Drawn outline animation and its code deleted completely. Loader starts directly with real logo file fading/scaling in, full-screen shine sweep, name + real percentage, pulse, full-screen diagonal panels opening, hero reveal as before. No blank frame. Navy background inline in HTML head (first paint, no gray screen).
- Final ZIP rebuilt with cPanel steps.

## Mobile/tablet responsive + lag pass (2026-12-31, from user phone recording)
- Recording analysis: hero photo/cards overlapped headline/buttons on mobile (absolute layout in fixed 100svh), loader name/% low + Skip overlap, Designs captions collided, expert expand clipped, ghost/duplicate text during fast scroll = frame drops from backdrop-blur + heavy animations.
- Fixes: mobile/tablet hero is flow layout (copy -> photo -> three cards in a row -> mode bar), headline scaled, photo 48svh; backdrop-filter disabled <=1020px; WebGL pixel ratio cap 1.15 mobile; About tilt runs only when visible; scrollspy rAF-throttled; reveal distance/duration reduced; Designs stage shorter on mobile; expert skills max-height raised; contact list spacing; loader name smaller/raised.
- Desktop design unchanged. NOT browser-tested in workspace; user phone retest is verdict.

## Responsive correction (2026-12-31, user tablet recording)
- Own mistake: previous responsive CSS was inserted in the small head style block and overridden by main stylesheet; hero still absolute on tablet. Moved final overrides to end of main stylesheet.
- Social icons now visible on mobile/tablet: header wraps to a centred icon row (all 8), menu below it.
- Reveal transforms off <=1020 (ghost/overlap), About/Contact single column, Journey road left with full-width stops, Designs side captions hidden, Expert single column, Process 2-col tablet / 1-col mobile, footer 2/1.

## Hero mobile/tablet redesign + icons in menu (2026-12-31)
- Social icons moved from header row into Menu dropdown (4x2 grid, all 8) on mobile/tablet; header back to one slim row.
- Hero: no copy card box, tighter spacing, glow behind photo, photo larger/closer, compact cards, mode bar in flow (never cut). Tablet: two columns copy|photo, cards+modes full width below.

## Journey mobile/tablet redesign (2026-12-31, user recording)
- Road/dashes/pins/voxels removed <=1020 (they were misaligned: numbers left, icons centre, empty right, bright cyan bottom unreadable).
- Four glass stat cards 2x2 (tablet+phone): icon, counting number (4+/2+/5+/7+ unchanged), label; deep navy-teal background.
- Desktop Journey unchanged.

## Designs lag + Journey mobile desktop-design (2026-12-31)
- Designs mobile lag: -webkit-box-reflect removed <=1020 (main culprit), filter transitions off, shorter transform transition, floor blur off, shadows halved, stage/scene shorter.
- Journey phone (<=640): desktop road design restored at smaller scale (centre road+dashes, alternating stops, pins, navy->cyan), numbers 46px, icons 46px. Tablet keeps 2x2 cards.

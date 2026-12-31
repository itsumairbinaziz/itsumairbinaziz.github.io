# Muhammad Umair Portfolio — cPanel Steps

## Files in this ZIP
- index.html (complete website, self-contained)
- contact.php (contact form handler, sends to itsumairbinaziz@adtaxify.com)
- assets/ (logo, photo, favicon, share image, design originals)

## STEP 1 — Test on a NEW subdomain first (do not touch WordPress yet)
1. cPanel > Domains > Create A New Domain: e.g. new.itsumairbinaziz.adtaxify.com
   (document root e.g. public_html/new)
2. cPanel > File Manager > open that new folder.
3. Upload this ZIP, select it, Extract. Make sure index.html and contact.php
   are directly inside the folder (not inside another folder).
4. Visit https://new.itsumairbinaziz.adtaxify.com and test:
   - every section on mobile and desktop
   - every menu/social/email/WhatsApp link
   - send yourself a test message from the contact form and confirm it
     arrives at itsumairbinaziz@adtaxify.com (check spam folder too)

## STEP 2 — Full backup of the current WordPress site
1. cPanel > Backup Wizard (or Backup) > Download a Full Account Backup.
   Wait for it to finish and download the file to your computer.
2. Also in File Manager, compress the current site folder
   (public_html or the itsumairbinaziz folder) into a ZIP and download it.
3. cPanel > phpMyAdmin > select the WordPress database > Export > Go.
   Save the .sql file with the backups.
Do not continue until all three backups are safely on your computer.

## STEP 3 — Replace WordPress with the new site (only after Step 1 passes)
1. File Manager > open the current site folder for
   itsumairbinaziz.adtaxify.com.
2. Move the old WordPress files into a new folder named old-wordpress-backup
   (do not delete them yet — this is your instant undo).
3. Upload this ZIP into the site folder and Extract, so index.html and
   contact.php sit directly in the folder root.
4. Visit https://itsumairbinaziz.adtaxify.com, hard-refresh (Ctrl+F5),
   and test everything again, including the contact form.
5. Keep old-wordpress-backup and your downloaded backups for at least
   2-4 weeks. Delete only when you are fully sure.
   To undo: delete index.html/contact.php/assets and move the old
   WordPress files back to the root.

## Notes
- The contact form needs PHP mail on the hosting (standard on cPanel).
  If test mail does not arrive, check spam, then ask hosting support to
  confirm PHP mail() is enabled for the domain.
- Social share image: assets/share.jpg (already linked in the page head).

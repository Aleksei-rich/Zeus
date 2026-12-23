# Holiday 2027 launch checklist — rebuild/v2

Owner approved the review direction on Dec 23, 2026. This commit prepares the theme implementation, not a production deployment. The existing homepage, forms and tracking are unchanged until deployment. No merge to main.

## Safe activation

1. Verify the branch diff; back up the actual production theme/database. Validate PHP with 8.1+ (production HTTP reported 8.1.34) and stage the changed theme files as one release. The WP editor connector does not have theme-file deployment privileges. Do not write live PHP through an editor or bypass the owner's approved deployment workflow.
2. Ensure the existing ZEUS Core 0.1.4 reliable consultation function exists. No modifications are required to the core plugin: the theme adds campaign metadata on the standard public endpoint before the normal handler runs.
3. Create a top-level WordPress page titled **Current Offers**, slug **current-offers**, default template. Use evergreen fallback content: "Explore current kitchen cabinet and installation offers from ZEUS Cabinets & Countertops in Orlando and Central Florida. Contact ZEUS to discuss your project." This page must be a draft while testing theme delivery. Verify slug has not been taken.
4. Stage a dated campaign within the test window; test the desktop and mobile breakpoint layouts (including 320, 390, 768, 1280, 1440, 1920), native POST, server error recovery, valid synthetic lead and email delivery, and privacy controls. The draft template deliberately disables the form; perform end-to-end submission on a private staging instance with non-production mail destination. Never send real personal information to analytics. Check existing homepage consultation independently.
5. After theme is installed and verified, publish Current Offers. Its published state enables the home hero and floating gift button, no additional configuration required. The hero reverts automatically at 12:00 AM Eastern Jan 8, 2027 (holiday design-end proposed); the promo remains available through 11:59:59 PM Eastern Feb 28. Early inquiries are accepted; orders qualify exclusively Jan 1–Feb 28. After expiration the evergreen page links to normal consultation and the FAB disappears. The thank-you page does not show the promotional FAB.
6. Exclude /current-offers/ and form error URLs from full-page caching; verify cache bypass on POST. Purge full-page caches at activation, Jan 8 and Mar 1. Check status codes and date boundaries in Eastern time, including stale pages. 
7. Check offer page 200, canonical, robots indexing permissions, title and description, OG preview and sitemap. Submit the canonical URL for indexing via Google Search Console URL Inspection, then monitor. Google decides whether/when to index.
8. Rollback: revert Current Offers to draft (stops campaign links, FAB, and hero), purge caches. Preserve private lead and mail records. If necessary restore only changed theme files from approved backup.

## Pending privacy work

See HOLIDAY-2027-REVIEW.md for the preliminary audit and source links. The promo does not install a cosmetic cookie banner or make changes to trackers. Before enabling optional tracking, install/configure a genuine CMP, gate Meta Pixel AND server response cookie/CAPI, gate GA4, honor refusal and withdrawal, and update policies based on a tested cookie inventory. Existing site tracking remains unchanged; do not treat this campaign as a privacy compliance fix. Legal review is recommended.

## Tests required before production

- Four required fields, ZIP format, email/phone validation, expired/invalid nonce, duplicate submit, spam gate, existing normal consultation, thank-you redirect, private Consultation Requests entry and notification at zeus.cabinets@gmail.com with [ZEUS HOLIDAY GIFT 2027] in the body.
- Two distinct successfully received orders are not assumed merely from form submit; the sales team confirms the order date and eligibility. No PII passed to analytics or placed in page URLs.
- Test legal copy, cookie rejection, consent withdrawal, browser response headers/network and CAPI separately. No privacy changes shipped in this campaign.
- Current draft was inspected statically; PHP runtime and browser binaries unavailable in this workspace, so live/staging validation is a launch requirement.

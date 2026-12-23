# ZEUS holiday campaign — draft for owner approval (2026-12-23)

Status: review only. No production changes, no deployment, no indexing request. Owner requires approval before publication. All repository work remains on rebuild/v2; never merge main without explicit approval.

## Owner-confirmed promotion

* January 1 through February 28, 2027, inclusive (America/New_York).
* 30% discount exclusively on the cost of installing new kitchen cabinets ordered from ZEUS during the campaign. Not a discount on the cabinets themselves, countertops, or the whole kitchen.
* English-facing page: Current Offers, proposed evergreen slug /current-offers/. Campaign: Your Holiday Gift from ZEUS.
* Home hero: keep existing SEO H1 and overall ZEUS style; use festive styling of the actual Brooklyn Pearl & Fawn project photo (original WP media ID 487). Seasonal styling is digitally added, not an unedited project record.
* Preview: ChatGPT Library file ZEUS_Holiday_2027_Preview.html (libfile_554929de7dfc81918523a678838aa4fa). Embedded photo, logo, responsive draft, simulated form and cookie preferences; no live tracking or lead submission. Actual browser rendering remains to be validated.
* Floating gift CTA: link to offer; on offer page link to form. Avoid collisions with existing mobile bar, consent banner and existing desktop consultation CTA. Respect reduced-motion preference.
* Form: required ZIP, phone, name, email; explicit contact purpose, link to privacy policy; no newsletter subscription. Planned routing through existing consultation endpoint to private WordPress Consultation Requests and email to zeus.cabinets@gmail.com. Test delivery before launch; never transmit contact details to analytics.
* Suggested operational details for approval: accept inquiries before Jan 1 for prospective qualifying orders; automatically discontinue promotion after Feb 28 Eastern, retain evergreen Current Offers page; preserve original nonseasonal hero for restoration after holidays. Confirm cache behavior and expiry.
* Technical implementation pending approval and verification: reuse existing consultation handler with nonce, validation, honeypot, timestamp, private lead storage, same-origin redirects and campaign marker in description; preserve existing forms. No PHP or production validation performed yet. Review code on rebuild/v2, preview in isolated staging, validate successful and failed submissions, avoid real lead creation without permission.
* After approval and authorized deployment: verify production page returns 200, canonical URL, public visibility, title/meta description, sitemap inclusion and internal links. Request indexing in Search Console URL Inspection; check later, indexing is not guaranteed.

## Cookie audit — preliminary findings

Fresh HTTP requests on /, /cabinets/, /portfolio/ and /privacy-policy/ returned Set-Cookie _fbp with Max-Age=7776000 (90 days), Secure, SameSite=Lax, domain zeuscabinetsflorida.com, path /. No consent history supplied. Live HTML includes Meta Pixel 5.2.2 initialization/ PageView, CAPI integration marker and Google Site Kit gtag configuration G-YJB8Z3NCWS. No consent mechanism or consent-mode command identified in inspected source. This was an HTTP/source audit, not a full interactive network audit; exact browser-side cookie inventory and CAPI payloads remain unverified. GA cookies _ga and _ga_* and Meta _fbc are expected possibilities, not observed results. hc_js_gate is used by existing site anti-bot gate; verify purpose and duration and classify only necessary functionality as essential.

Published policy effective September 1, 2026 describes Meta Pixel/CAPI and consultation information, but not newly active GA4; revisit categories, recipients, purposes, retention and choices. Verify actual processing and business jurisdiction before legal conclusions. No assertion of legal compliance.

Recommended conservative implementation: genuine opt-in for optional analytic/advertising technologies, equal accept/reject choices and granular preferences, persistent Cookie Settings link, record and respect consent withdrawal, test under reject/accept/customize/GPC. Use supported CMP plus WP Consent API and Site Kit consent integration; prefer basic Google consent mode for no Analytics calls without assent. Blocking client scripts alone cannot control server-issued _fbp or CAPI; verify application/server gating for both, seek authorization to disable tracking if it cannot be safely gated. Maintain essential site/form functionality. Revise policy before deployment; specify accurate data retention, contact and rights. Consult qualified Florida privacy counsel for applicability; do not imply that all US businesses must use a banner. Confirm any other jurisdictions targeted, data sharing/sale, use of ad technologies, and privacy thresholds.

Official resources for legal/technical review:
- Florida Digital Bill of Rights, Fla. Stat. §§ 501.701–501.722; scope § 501.703 and definitions § 501.702: https://www.leg.state.fl.us/statutes/
- Florida Information Protection Act § 501.171: https://www.leg.state.fl.us/statutes/
- FTC Protecting Personal Information: A Guide for Business: https://www.ftc.gov/business-guidance/resources/protecting-personal-information-guide-business
- GDPR Article 3: https://eur-lex.europa.eu/eli/reg/2016/679/oj
- Google consent mode: https://developers.google.com/tag-platform/security/concepts/consent-mode
- Site Kit consent mode: https://sitekit.withgoogle.com/documentation/using-site-kit/consent-mode/
- Meta Business Tools Terms: https://www.facebook.com/legal/technology_terms
- GA policies on personally identifiable information: https://support.google.com/analytics/answer/6366371

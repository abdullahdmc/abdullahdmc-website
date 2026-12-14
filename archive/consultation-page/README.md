# Saved: paid consultation page

Since theme 2.0.12 (14 December 2026) the live page is a short **Enquiry** page (`/enquiry/`; `/consultation/` redirects there). It has no services list and no mention of fees. This folder keeps the full consultation page so it can go back up later.

| File | What it is |
|---|---|
| `template-consultation.revised.php` | **Use this one.** The full page, revised after an ethics review (see below) |
| `template-consultation.original.php` | The page exactly as it was live up to theme 2.0.11, for reference |

## Before putting it back: permissions

Paid consultancy may need permission. Check each of these and keep the replies in writing:

1. **UK visa:** if you're on a Student visa for the Oxford DPhil, Student visa holders generally can't be self-employed or do freelance work, including remote work for clients abroad. Ask Oxford's Student Immigration team.
2. **Government service:** as a government officer on deputation (MoHFW/DGHS), private paid work generally needs permission under the Government Servants (Conduct) Rules 1979.
3. **Funders:** check the UGC scholarship and Tropical Network Fund terms on outside earnings.

## What the revised version changes

- **Manuscript writing → "Manuscript writing support":** your contribution is acknowledged in the paper, or you're an author when it meets ICMJE criteria. The named authors stay responsible, so there's no ghostwriting.
- **No thesis consultancy:** "theses" is removed from the proposal description, and the page offers no thesis or student-assessment services.
- **New "Research integrity" section:** honest analysis, de-identified data under the client's ethics approval, confidentiality and deletion after delivery, disclosed writing support, and never reviewing a manuscript you consulted on.
- **"Agree and share":** asks for de-identified data.

## How to put it back (Claude can do all of this)

1. Copy `template-consultation.revised.php` over `wp-theme/abdullahdmc/templates/template-consultation.php`.
2. Choose the address and menu label:
   - **Keep `/enquiry/` and the "Enquiry" label.** The revised file is set up for this, so nothing else changes.
   - **Or go back to `/consultation/`, labelled "Consultation":**
     - In `inc/helpers.php`, change the header and footer links.
     - In `functions.php`, remove the redirect.
     - In `tools/setup_wp.py`, change the page key.
     - In `front-page.php`, change the home-page link text.
     - Rename the WordPress page's slug and title back.
3. **SEO text:** in `inc/seo.php`, under `templates/template-consultation.php`, the 2.0.11 title and description were:
   - `Health Research Consultation: Proposals, Data Analysis & Manuscripts · Dr. <name>`
   - `Independent consultation on health research proposal development, statistical data analysis (R, Stata, SPSS, Python), manuscript writing and review. Email for fee details.`
4. Bump the theme version, build `dist/abdullahdmc-theme.zip`, upload it, then check the page live.

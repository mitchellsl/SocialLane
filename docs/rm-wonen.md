# RM Wonen Templates - BoilerLane Theme

## Overview

This implementation adds RM Wonen client templates to the BoilerLane WordPress theme. The templates follow existing theme patterns using ACF Gutenberg blocks, custom post types, and page templates.

## What's Been Added

### 1. Custom Post Type: Woning

**Location:** `boilerlane/cpt/cpt.php`

A new Custom Post Type called `woning` (properties) has been added for managing property listings.

- **Archive slug:** `/aanbod/`
- **Single slug:** `/aanbod/{property-name}/`
- **Admin icon:** Home icon
- **Supports:** Title, Editor, Custom Fields, Thumbnail

### 2. New ACF Blocks

Three new ACF blocks have been created following the existing theme patterns:

#### Stats Block
**Location:** `boilerlane/acf/stats/`

Displays statistics (houses sold, reviews, etc.)

**ACF Fields Needed:**
- `stat_item` (Repeater)
  - `number` (Text) - The statistic number
  - `label` (Text) - The statistic label

**Usage:** Add stats like "850 Huizen verkocht", "510 Huizen aangekocht", "1820 Taxaties"

#### Team Members Block
**Location:** `boilerlane/acf/team-members/`

Displays team member profiles with photos and bios.

**ACF Fields Needed:**
- `heading` (Text) - Section heading
- `team_member` (Repeater)
  - `photo` (Image) - Team member photo
  - `name` (Text) - Full name
  - `title` (Text) - Job title
  - `bio` (Wysiwyg) - Biography (optional)

**Usage:** Add team members (Rogier Snoek, Karen Spaans, Carmen Klein, Marian de Jong)

#### Property Cards Block
**Location:** `boilerlane/acf/property-cards/`

Displays property listing cards on any page.

**ACF Fields Needed:**
- `heading` (Text) - Section heading
- `posts_per_page` (Number) - How many properties to show (default: 6)
- `show_all` (True/False) - Show all properties or limit
- `button_link` (Link) - Optional CTA button

**Usage:** Add featured properties to the home page or any page

### 3. Page Templates

Four new page templates have been created for WordPress pages:

#### Home Page Template
**File:** `boilerlane/page-home.php`
**Template Name:** RM Wonen Home

Use this template for the home page. Build the page using ACF blocks:
- Header block (hero with search form)
- Content block (intro text)
- Property Cards block (featured listings)
- Stats block (850 houses sold, etc.)
- Services block (4 service tiles)
- Reviews block
- CTA block

#### Diensten Page Template
**File:** `boilerlane/page-diensten.php`
**Template Name:** RM Wonen Diensten

Use this template for the services overview page. Build using:
- Header block
- Content block
- Services block (Verkopen, Aankopen, Taxaties, Downloads)
- CTA block

#### Team Page Template
**File:** `boilerlane/page-team.php`
**Template Name:** RM Wonen Team

Use this template for the team/about page. Build using:
- Header block
- Content block
- Team Members block
- CTA block

#### Contact Page Template
**File:** `boilerlane/page-contact.php`
**Template Name:** RM Wonen Contact

Use this template for the contact page. Build using:
- Header block
- Content block
- Contact block (existing)
- Info blocks (if needed)

### 4. Archive & Single Templates

#### Archive Template
**File:** `boilerlane/archive-woning.php`

Automatically displays the property listing archive at `/aanbod/`. Shows property cards in a grid with filtering capabilities (structure is in place for future Realworks integration).

#### Single Property Template
**File:** `boilerlane/single-woning.php`

Displays individual property details at `/aanbod/{property-name}/`. Includes:
- Property status badge
- Title and price
- Hero image
- Full description
- Kenmerken table (property characteristics)
- Contact CTA

### 5. Property Fields (ACF)

The following ACF fields should be created for the `woning` post type:

**Basic Info:**
- `status` (Select) - beschikbaar, verkocht, onder bod, verhuurd, etc.
- `vraagprijs` (Text) - Asking price (e.g., "€ 1.475.000,- k.k.")
- `locatie` (Text) - Location description

**Property Details:**
- `woonoppervlakte` (Number) - Living area in m²
- `perceeloppervlak` (Number) - Plot size in m²
- `inhoud` (Number) - Volume in m³
- `aantal_kamers` (Number) - Number of rooms
- `aantal_slaapkamers` (Number) - Number of bedrooms
- `bouwjaar` (Text) - Year built
- `type_woning` (Text) - Type (Villa, Appartement, etc.)
- `energieklasse` (Select) - A, B, C, D, E, F, G
- `verwarming` (Text) - Heating type
- `ligging` (Text) - Location type (aan water, in centrum, etc.)
- `tuin` (Text) - Garden type
- `parkeergelegenheid` (Text) - Parking facilities

## Setup Instructions

### 1. Create WordPress Pages

Create the following pages in WordPress:

1. **Home** 
   - Template: RM Wonen Home
   - Slug: (front page)

2. **Diensten**
   - Template: RM Wonen Diensten
   - Slug: diensten

3. **Team/Over**
   - Template: RM Wonen Team
   - Slug: team or over-rm-wonen

4. **Contact**
   - Template: RM Wonen Contact
   - Slug: contact

5. **Aanbod** (Archive)
   - This is automatically created by the `woning` CPT
   - No page needed, but you can create one to control the menu item

### 2. Create ACF Field Groups

You'll need to create ACF field groups for:

1. **Stats Block Fields** (for the stats block)
2. **Team Members Block Fields** (for the team-members block)
3. **Property Cards Block Fields** (for the property-cards block)
4. **Woning Fields** (for the woning post type)

Field specifications are detailed in the "New ACF Blocks" section above.

### 3. Add Sample Properties

Use the sample data in `docs/rm-wonen-sample-data.json` to create sample `woning` posts:

- Toussaintkade 23, 'S-GRAVENHAGE
- Esdoornstraat 105, 'S-GRAVENHAGE
- Obrechtstraat 390, 'S-GRAVENHAGE
- Van Nijenrodestraat 19, 'S-GRAVENHAGE
- Sportlaan 994, 'S-GRAVENHAGE
- Binckhorstlaan 311R, 'S-GRAVENHAGE

For each property:
1. Create a new "Woning" post
2. Set the featured image
3. Fill in all the ACF fields
4. Publish

### 4. Build Page Content

For each page, use the Gutenberg editor to add ACF blocks. For example:

**Home Page Structure:**
1. Header block (with search functionality - UI only for now)
2. Content block with intro text
3. Property Cards block (showing 6 recent properties)
4. Stats block (850 houses sold, 510 bought, 1820 valuations)
5. Services block (4 tiles: Verkopen, Aankopen, Taxaties, Downloads)
6. Reviews block (9.6 rating, 720 reviews)
7. CTA block

**Diensten Page Structure:**
1. Header block
2. Content block (intro)
3. Services block (4 detailed service descriptions)
4. CTA block

**Team Page Structure:**
1. Header block
2. Content block (about RM Wonen)
3. Team Members block (4 team members)
4. CTA block

**Contact Page Structure:**
1. Header block
2. Content block
3. Contact block (existing block with form)

### 5. Configure Theme Options

Add the following to ACF Options (existing options page):

**Company Info:**
- Email: thuis@rmwonen.nl
- Phone: 070-3659063
- Address: Javastraat 293, 2585 AL 'S-Gravenhage
- KvK: 52458059
- BTW: 850454475B01

**Opening Hours:**
- Weekdays: 9.00 - 17.30 uur
- Saturday: 11.00 - 15.30 uur (phone only)

## Content Source

All content and copy has been sourced from the live RM Wonen website:
- https://www.rmwonen.nl/

## Technical Notes

### No Realworks Integration (Yet)

This implementation uses static WordPress data only. There is **NO** Realworks API integration, CRM sync, or live property feed. The `woning` CPT provides a clean foundation for Broker to add Realworks integration later without rebuilding the markup.

### No SEO Configuration

No production SEO configuration has been added (robots.txt, sitemaps, schema markup, canonical URLs, etc.). This is intentional - Closer will handle SEO implementation later.

### Existing Theme Patterns

All new code follows existing BoilerLane patterns:
- ACF block registration in `acf/*/‌*-gutenberg.php`
- Render templates in `acf/*/‌*.php`
- Styles in `acf/*/‌*.css`
- CPT registration in `cpt/cpt.php`
- Page templates in theme root

### PHP Standards

All PHP files follow the existing theme conventions:
- No `declare(strict_types=1);` (not used in existing theme)
- Output escaping with `esc_html()`, `esc_attr()`, `esc_url()`
- ACF field checks before rendering
- WordPress coding standards

## Files Added/Modified

### New Files:
```
boilerlane/acf/stats/
  - stats-gutenberg.php
  - stats.php
  - stats.css

boilerlane/acf/team-members/
  - team-members-gutenberg.php
  - team-members.php
  - team-members.css

boilerlane/acf/property-cards/
  - property-cards-gutenberg.php
  - property-cards.php
  - property-cards.css

boilerlane/page-home.php
boilerlane/page-diensten.php
boilerlane/page-team.php
boilerlane/page-contact.php
boilerlane/archive-woning.php
boilerlane/single-woning.php

docs/rm-wonen.md
docs/rm-wonen-sample-data.json
```

### Modified Files:
```
boilerlane/cpt/cpt.php (added woning_post_type function)
boilerlane/acf/add-gutenberg-blocks.php (registered new blocks)
```

## Next Steps (For Scout & Broker)

1. **Scout's Content Pack:** Replace sample content with final copy, images, and branding
2. **Realworks Integration (Broker):** Connect the `woning` CPT to Realworks API for live property data
3. **Search Functionality:** Add working property search/filter on home page
4. **SEO Configuration (Closer):** Add production SEO elements
5. **Testing:** Ensure all templates render correctly with real data

## Support

For questions about this implementation, refer to:
- Existing BoilerLane block examples in `boilerlane/acf/`
- WordPress Codex for template hierarchy
- ACF documentation for custom fields

## Live Site Reference

Current RM Wonen site: https://www.rmwonen.nl/

Key pages for reference:
- Home: https://www.rmwonen.nl/
- Contact: https://www.rmwonen.nl/informatie/contact
- About: https://www.rmwonen.nl/informatie/over-rm-wonen
- Services: https://www.rmwonen.nl/diensten/
- Property example: https://www.rmwonen.nl/aanbod-te-koop/woonhuis/strijpkade-5-s-gravenhage-

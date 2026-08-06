# Arise Sports — WordPress Hosting Guide

## Overview
This guide explains how to deploy the Arise Sports website on a WordPress host.

## Files

### Theme: `arise-sports-theme/` (ZIP: `arise-sports-theme.zip`)
Full WordPress theme with modern design, hero slider, registration form, gallery, all page templates.

### Plugin: `arise-registration-plugin.php`
Adds shortcode `[arise_registration_form]` that posts registrations to Google Sheets.

### Google Apps Script
Use `google-apps-script.js` — deploy it as a Web App to receive form submissions.

## Registration Data — Google Sheets
All registration form submissions are sent to the Apps Script endpoint:
```
https://script.google.com/macros/s/AKfycbwXCQ6tnx2VNOA9os08bP_JOVLVIqru7mGoZlobyVdoOKuQtdgxhZr8dxGQtF8Xr_Yn/exec
```

The Google Sheet ID used: `1sf_l8tJWJCl4VtV_Dbs-_RQO0PeAz2eaIjea-GM85Hw`

## Step-by-Step WordPress Setup

1. **Get WordPress hosting** (SiteGround, Hostinger, Bluehost, or LocalWP)
2. **Upload the theme ZIP** → Go to **Appearance → Themes → Add New → Upload Theme**
3. **Activate** "Arise Sports" theme
4. **Upload the plugin** → Go to **Plugins → Add New → Upload Plugin**
5. **Create required pages** with these slugs:
   - Home (slug: `home`)
   - Register (slug: `register`)
   - Gallery (slug: `gallery`)
   - Tournaments (slug: `tournaments`)
   - Corporate Events (slug: `corporate-events`)
   - Community Events (slug: `community-events`)
   - Football (slug: `football`)
   - Cricket (slug: `cricket`)
   - IAPL (slug: `iapl`)
   - Authors (slug: `authors`)
   - Media (slug: `media`)
6. Go to **Settings → Permalinks** → Select **Post name** → **Save**
7. Go to **Settings → Reading** → Set **A static page** → Home
8. **Create a menu** in **Appearance → Menus** with links to all pages

## Troubleshooting Form Redirecting to Gmail
If the form opens Gmail/email instead of saving to the sheet, it means:
1. The Apps Script URL in the code is incorrect or
2. The Apps Script Web App is not deployed properly

All URLs have been updated to:
```
https://script.google.com/macros/s/AKfycbwXCQ6tnx2VNOA9os08bP_JOVLVIqru7mGoZlobyVdoOKuQtdgxhZr8dxGQtF8Xr_Yn/exec
```

Make sure the Google Apps Script (from `google-apps-script.js`) is deployed as a **Web App** with access set to **Anyone**.


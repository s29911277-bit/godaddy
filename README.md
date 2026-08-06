# Arise Sports Website

This repository contains the static website files for Arise Sports Management. The site is built with HTML, CSS, and vanilla JavaScript.

## Structure
- HTML pages for the main site
- CSS and JS for styling and interactions
- Images folder for visual assets

## Form Handling
The registration form (`register.html`) submits data directly to a Google Apps Script endpoint, which then populates a Google Sheet. No backend server or database is required.

## Running Locally
Since this is a static website without a backend, you **do not need to run a Node.js server** and `http://localhost:3000` will no longer work. You can view the site in one of two ways:
1.  **Directly in the browser**: Open the `index.html` file directly in your web browser.
2.  **Using a local server**: For a better development experience that avoids potential browser restrictions, use a simple HTTP server. If you use VS Code, the "Live Server" extension is a great option.

## Publish to GitHub Pages
You can publish this site by enabling GitHub Pages for the repository and pointing it to the root folder.

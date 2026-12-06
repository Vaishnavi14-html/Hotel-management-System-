# Hotel Landmark Website

A multi-page hotel website project with pages for hotel information, rooms, facilities, local attractions, gallery, blog content, and booking.

## Project structure

The website files are located in:

`hotel management project/hotel management project/`

Main pages:
- `index.html` — home page
- `aboutus.html` — hotel information
- `rooms.html` — room and tariff presentation
- `booking.html` — booking page
- `gallery.html` — image gallery
- `blog.html` — blog content
- `local.html` — local attractions
- `home.css` — shared stylesheet
- `assets/` — images and logos

The repository also contains a PDF reference document named `Hotel informations.pdf`.

## Technology

- HTML5
- CSS3
- Bootstrap 5.3 via CDN
- jQuery via CDN
- Slick Carousel via CDN
- Font Awesome via CDN
- Inline JavaScript

## Run locally

1. Clone the repository:
   ```bash
   git clone https://github.com/Vaishnavi14-html/Hotel-management-System-.git
   ```
2. Open the nested project folder shown above.
3. Open `index.html` in a browser.

The current repository does not define a package-based build process.

## Known navigation issues

A local-link review found references to pages that are not present in the tracked project folder:

- `homepage.html` is linked from `aboutus.html`, `gallery.html`, and `local.html`.
- `booke.html` is linked from `rooms.html`. The repository contains `booking.html`, so the link may be a filename typo.

These links should be corrected and tested.

## Current scope

The repository contains a static hotel website. A server-side booking service, database, room availability engine, customer account system, and payment integration have not been verified in the tracked files. The booking page should therefore not be described as a live reservation system.

## Planned improvements

- Correct and test local navigation links.
- Move inline scripts into dedicated JavaScript files.
- Add accessible labels and responsive navigation checks.
- Add a backend and database only if real booking management is intended.
- Add server-side validation and secure payment integration before accepting real reservations.

## Project status

**Status:** Static multi-page hotel website prototype.

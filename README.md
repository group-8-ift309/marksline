# Marksline: Real Estate Website (Group 8)

A responsive property website for a fictional agency in Abeokuta. Visitors browse listings, filter them, and send a viewing request.

## Pages
| File | Purpose |
|---|---|
| `index.php` | Home: search box, featured properties, how it works |
| `about.php` | About the agency, story and team |
| `listings.php` | All properties with filters (area, buy/rent, type, price) |
| `enquiry.php` | Property enquiry / viewing request form (processed by PHP) |
| `contact.php` | Contact details, opening hours, buying and renting process |

## How to run
1. Install XAMPP, WAMP or Laragon and copy this folder into `htdocs` (or `www`).
2. Start Apache and MySQL.
3. Import `sql/database.sql` in phpMyAdmin (creates `marksline`, `properties` and `enquiries`).
4. If your MySQL user or password is not `root` with no password, edit `includes/config.php`.
5. Open `http://localhost/marksline/`.

No database? The site still runs. Listings load from `includes/data.php` and enquiries are saved to `storage/enquiries.log`. Make sure `storage/` is writable.

## Forms processed by PHP
`enquiry.php` handles the one form, sent with the POST method. The server checks:
- name (letters only, 2 to 80), email format, phone format
- the chosen property exists in the list
- request type is `viewing` or `info`
- for viewings: a real date, today or later, within 60 days, not a Sunday
- optional note is 500 characters or fewer
- a CSRF token and a hidden honeypot field to block simple bots

Errors show beside each field and the entered values are kept. A valid request is saved with a prepared statement and the visitor sees a confirmation with a reference number (Post/Redirect/Get, so refreshing does not resend it). JavaScript (`assets/js/main.js`) repeats the same checks in the browser for faster feedback.

## Prototype features
- Listings, prices, team and agency details are sample content. Images are drawn SVG illustrations.
- The form requests a viewing only. It does not reserve, sell or take payment.
- No admin login. View saved enquiries in the `enquiries` table (or `storage/enquiries.log`).

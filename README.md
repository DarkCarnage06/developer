# PackPro Movers WordPress Landing Page

This workspace includes a WordPress install and a custom theme for the Packers & Movers landing page.

## Project structure

- `wordpress/` — WordPress core files
- `wordpress/wp-content/themes/packpro/` — custom theme files

## Theme contents

- `front-page.php` — landing page template
- `header.php`, `footer.php` — theme layout
- `functions.php` — asset loading and theme support
- `style.css` — theme stylesheet and design
- `script.js` — navigation and contact form behavior

## How to run

1. Install PHP and MySQL locally. On Windows, a package like XAMPP, WampServer, or LocalWP works well.
2. Create a database for WordPress, for example `packpro_db`.
3. Copy `wordpress/wp-config-sample.php` to `wordpress/wp-config.php`.
4. Update the database credentials in `wordpress/wp-config.php`.
5. Point your web server to the `wordpress/` folder.
6. Open the site in the browser and run the WordPress installation.
7. Activate the `PackPro Movers` theme in the WordPress admin.

## Notes

- PHP is required to run WordPress locally.
- The current workspace does not have PHP configured in PATH, so the site cannot be run from this terminal directly until PHP is installed.

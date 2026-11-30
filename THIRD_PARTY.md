Third-party libraries used in this project

This project uses a set of third-party, open-source libraries. All libraries listed below are permissively licensed (MIT or similar) and may be kept in source form. The Isotope library (GPL/commercial) has been removed from active use to avoid non-free licensing.

Included libraries and their licenses/links:

- Bootstrap (CSS/JS) — MIT
  https://github.com/twbs/bootstrap/blob/main/LICENSE

- Bootstrap Icons — MIT
  https://github.com/twbs/icons/blob/main/LICENSE.md

- AOS (Animate On Scroll) — MIT
  https://github.com/michalsnik/aos/blob/master/LICENSE

- GLightbox — MIT
  https://github.com/biati-digital/glightbox/blob/master/LICENSE

- Swiper — MIT
  https://github.com/nolimits4web/swiper/blob/master/LICENSE

- imagesLoaded — MIT
  https://github.com/desandro/imagesloaded/blob/master/LICENSE.md

- Waypoints — MIT
  https://github.com/imakewebthings/waypoints/blob/master/licenses/mit.txt

Notes:
- Isotope (isotope.pkgd.js) is licensed GPLv3 for open-source use or requires a commercial license for commercial use. To avoid paid licensing, this project no longer depends on Isotope; a small custom filter implementation replaces it.

- The original EasyFolio template by BootstrapMade was used as a starting point. Because the template requires attribution unless you purchase a pro license, the site keeps the required "Designed by BootstrapMade" footer link while also indicating customizations by Shikhar Joshi.

License files added:

- `assets/vendor/licenses/bootstrap_LICENSE.txt`
- `assets/vendor/licenses/bootstrap-icons_LICENSE.txt`
- `assets/vendor/licenses/aos_LICENSE.txt`
- `assets/vendor/licenses/glightbox_LICENSE.txt`
- `assets/vendor/licenses/imagesloaded_LICENSE.txt`
- `assets/vendor/licenses/swiper_LICENSE.txt`
- `assets/vendor/licenses/waypoints_LICENSE.txt`

If you want, I can also add additional license files or include exact copyright years and holders for each vendor package based on the specific vendor versions in this repo.

Optional dependencies

- PHPMailer is supported for SMTP delivery but is not bundled. To enable it, run `composer install` from the project root (a `composer.json` has been added). PHPMailer is MIT-licensed.

If you want, I can also collect and add the full text of each MIT license into `assets/vendor/licenses/` for easier compliance documentation.

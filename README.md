# Registration Form

A small registration-form demo with name, email, phone and college fields. The static version is `index.html`, styled by `style.css` and checked by `app.js`.

## Demo behaviour

The form validates the four fields in your browser. A valid submit shows a success preview with the entered details. It does not send or save anything. Do not enter real personal details.

## GitHub Pages

GitHub Pages serves `index.html` from the root of the `main` branch. To turn it on, open **Settings → Pages**, choose **Deploy from a branch**, select **main** and **/(root)**, then save. GitHub shows the live URL on that settings page after publishing.

## Files

| File | What it does |
| --- | --- |
| `index.html` | Static form and success card |
| `style.css` | Mobile-first styling |
| `app.js` | Client-side validation and the demo success state |
| `index.php` | Original PHP version for a PHP host |
| `Dockerfile`, `render.yaml` | Run the PHP version on a container host |

## Run the PHP version locally

The PHP version is separate from the Pages demo. Run `php -S localhost:8000` and open <http://localhost:8000>. It needs PHP 8.0 or newer.

The PHP version's `deliver_registration()` is a placeholder that writes submitted values to the server log. Do not use that placeholder for real personal data. The static Pages version never sends or stores the values.

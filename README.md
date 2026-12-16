# Registration Form (PHP)

A single-page registration form in plain PHP. Name, email, phone and college, validated in the browser and again on the server, with a success state. No frameworks, no Composer, no database. Drop it on any PHP host.

![The form](preview-mobile.png)

## What is in here

| File | What it does |
| --- | --- |
| `index.php` | The whole app: form, validation, success state |
| `style.css` | Styling, mobile-first |
| `app.js` | Optional live field checks. The form works without it |
| `Dockerfile` | Runs it on hosts that deploy containers |
| `render.yaml` | Render blueprint for the Dockerfile |
| `.htaccess` | Apache basics: no directory listing, security headers |

## Run it locally

```bash
php -S localhost:8000
```

Then open <http://localhost:8000>. Any PHP 8.0 or newer works.

## Where the submission goes

Nothing is stored yet. On a valid submit the page calls `deliver_registration()` in `index.php`, which currently only writes to the server log so you can see the flow working. That function is the one place to change when you have somewhere real to send the entry:

```php
function deliver_registration(array $data): bool
{
    // $data is ['name' => ..., 'email' => ..., 'phone' => ..., 'college' => ...]
    // Insert into a database, send an email, or POST to an API or a Google Sheet.
    return true; // false shows a "something went wrong" message instead of the success state
}
```

Return `false` if the delivery fails and the person sees an error instead of a false success.

## Deploy

### Option A: Render (free, deploys from this repo)

Render runs the `Dockerfile` and gives you an HTTPS URL on `*.onrender.com`.

1. Sign in at <https://render.com> with GitHub.
2. **New → Blueprint**, pick this repo. Render reads `render.yaml` and shows the service.
3. Click **Apply**. The first build takes a couple of minutes.

Free instances sleep after 15 minutes without traffic and take about a minute to wake on the next visit. They also get 750 instance hours a month, which is plenty for one small form. The filesystem is wiped on every deploy and restart, so anything you write to disk will not survive. Keep state in a database, not in files.

If Render does not offer you a free instance, use Option B.

### Option B: InfinityFree (free shared PHP hosting, no card)

<https://www.infinityfree.com> gives you PHP 8.4, a free subdomain, free SSL and full `.htaccess` support, with no credit card.

1. Sign up, then create a hosting account and pick a free subdomain.
2. Open the control panel, go to **File Manager** (or connect over FTP with the details in the panel).
3. Upload every file in this repo into the `htdocs` folder, keeping the folder structure flat.
4. Open your subdomain. The form should load straight away.

Free shared hosting enforces a daily hit limit and sometimes shows a browser check before your page loads. Fine for a form like this, not for anything busy.

### Any other host

Upload the files to the web root. Requirements: PHP 8.0+, the `session` extension (on by default everywhere), and that is it.

## Before this holds real personal data

This is a demo-grade form. Before it collects real people's details at any scale:

- **Serve it over HTTPS only.** Redirect HTTP to HTTPS at the host or in `.htaccess`.
- **Store the entries somewhere durable** and encrypt backups. Right now the only trace is the server log, which you should not rely on and should not keep full personal data in.
- **Add real rate limiting** at the edge or in the app. The current guard is a per-session 5-second throttle plus a honeypot field, which stops lazy bots and nothing more.
- **Add a privacy notice and consent** that says what you collect, why, how long you keep it, and how someone asks you to delete it. In India, that means the DPDP Act 2023.
- **Do not log personal data.** The placeholder `error_log` line is for local testing; remove it before going live.
- **Add CSRF protection to any other form you add.** This one already uses a per-session token.
- **Consider a captcha** (hCaptcha or Cloudflare Turnstile) once the form is public and getting hit.
- **Keep PHP patched.** Shared hosts lag; check the version from time to time.

## Notes

- Escaping: everything printed goes through `htmlspecialchars()` with `ENT_QUOTES`.
- Validation: name 2 to 80 letters, email via `FILTER_VALIDATE_EMAIL`, phone 10 to 15 digits after stripping punctuation, college 2 to 120 characters.
- The success state echoes the submitted name back, which is escaped, so it is safe.

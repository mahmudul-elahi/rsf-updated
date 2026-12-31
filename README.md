# RSF Israel AV website

The Hebrew (right-to-left) website for RSF Israel AV, with an admin area for editing every page, product, project, article and setting.

Built with Laravel 13 and Livewire 4. The public pages use Bootstrap, and the admin uses the Volt Bootstrap theme. Vite builds the styles and scripts of the public pages into `public/build`. The admin uses the plain files in `public/backend`, which need no build.

## Run it locally

The project runs in Docker through Laravel Sail (PHP 8.3, MySQL 8.4, Mailpit and phpMyAdmin).

```bash
cp .env.example .env
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/app" -w /app composer:2 composer install --ignore-platform-reqs --no-scripts
vendor/bin/sail up -d
vendor/bin/sail artisan key:generate
vendor/bin/sail artisan migrate --seed
```

The seeder creates the admin account `admin@gmail.com`. On a local copy its password is `12345678`. Anywhere else the seeder generates a random password and prints it once. The admin area is at `/admin/dashboard`, and the admin can also sign in with a passkey added under Profile.

Run the tests with:

```bash
vendor/bin/sail artisan test --compact
```

## Change styles and scripts

The styles of the public pages are in `resources/css` and the scripts in `resources/js`. `app.css` and `app.js` bring everything together: Bootstrap, the icons, the slider, Livewire and our own files. The `/translate` page has its own design, so it loads `landing.css` instead of `app.css`.

```bash
vendor/bin/sail npm install      # once, and after package.json changes
vendor/bin/sail npm run dev      # while you work: every change shows in the browser at once
vendor/bin/sail npm run build    # when you are done: writes public/build
```

Commit `public/build` together with your changes. The server only needs the built files, so it does not need Node. Build again after `composer update` too, because Livewire's script is part of `app.js`. A test fails when a build was forgotten.

## Deploy to the shared hosting

The live site runs on shared hosting, with no background workers, Redis or queue daemon.

- **Folder layout.** The whole project sits in `public_html`. The root `.htaccess` sends every request to `public/` and blocks hidden files and package manifests.
- **Uploads.** Images uploaded in the admin are saved straight into `public/storage`, the folder the site serves them from, so no `storage:link` symlink is needed.
- **Email.** Contact and landing-page forms email the team during the request; nothing waits in a queue. Set the `MAIL_*` values in `.env`. The recipient is the contact email in Admin > Settings, or `MAIL_TO_ADDRESS` if that is empty. If sending fails, the message is still saved in Admin > Messages and the error is logged.
- **Cron.** Add one cron job in the hosting panel so the scheduled clean-up runs. It currently removes messages that have been in the trash for 30 days:

  ```
  * * * * * php /home/<account>/public_html/artisan schedule:run >> /dev/null 2>&1
  ```

- **After uploading new code**, run `php artisan migrate --force` and `php artisan optimize`.
- **Production `.env`**: set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://www.rsf-israel.com` (with `www`: the root `.htaccess` sends every other version of the address to it), `LOG_LEVEL=warning`, `QUEUE_CONNECTION=sync` (there is no queue worker), the `MAIL_*` values, `GOOGLE_ANALYTICS_ID`, and an `INDEXNOW_KEY` (any 8 to 128 letters, digits or dashes) so search engines hear about new and changed pages at once.
- **Requirements**: PHP 8.3 or newer with the `ctype`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer` and `gd` extensions. `storage/`, `bootstrap/cache/` and `public/storage/` must be writable by PHP.
- **First upload**: delete any old `public/robots.txt`, because the site now builds robots.txt itself. Then add the site to Google Search Console and Bing Webmaster Tools and submit `https://www.rsf-israel.com/sitemap.xml`.

## Where things are

- `routes/frontend.php`: the public pages. Each one is a Livewire page in `resources/views/pages`.
- `routes/backend.php`: the admin area under `/admin`, open only to users with the admin role.
- `app/Actions`: the work behind forms and uploads, such as storing a contact message, resizing an image or making a page's web address.
- `app/View`: helpers for the public pages: SEO structured data, excerpts, image sizes and site settings.
- `docs/RSF-Website-Fix-Steps.md` (not in git): the checklist of client requests and what RSF still has to send.

## Things to know when editing content

- **Web addresses stay fixed.** A page, product, project, article, accessibility item or author keeps its address after its title is edited, so links and search rankings keep working. To move a page, use its *Redirect to* setting.
- **Articles can be drafts or scheduled.** Tick *Save as a draft* to hide an article, or choose a later *Publish date* to have it appear on that day. The admin can preview a hidden article from the article list.
- **The public forms are protected from spam.** Each visitor can send up to 5 messages an hour per form. A hidden field catches simple bots, which are shown a thank-you message while nothing is saved.

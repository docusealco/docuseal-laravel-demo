# DocuSeal E-signature Laravel Demo App

This is a small multi-tenant app that shows how to embed [DocuSeal](https://www.docuseal.com) document signing into your
own product. Organizers sign in to their account, create events and attach waivers and agreements. Attendees open
a shared link, register and sign the documents without leaving the app.

Event registration is just the example used here. If your product has customers with their own data and users
who need to sign documents, similar implementation details apply, whether it serves lending, insurance,
healthcare, real estate, HR, legal or any other industry.

This is a reference implementation, not a production service. Use it as a starting point for your own integration.

**[Live demo](https://embed.docuseal.tech/)**

| Form builder inside the app | Signing on the registration page |
|---|---|
| ![Embedded form builder](docs/screenshots/builder.png) | ![Embedded signing form](docs/screenshots/signing.png) |

## How it works

1. Create your own account on the sign-up page.
2. Create an event and upload one or more PDFs, or reuse a document the account already has.
3. Mark the fields in the form builder. Changes are saved automatically.
4. Share the registration link.
5. An attendee opens the link, enters a name and an email, signs the document and downloads a signed copy.
6. The event page lists the attendees with their status: awaiting signature, opened or signed. For signed
   attendees the organizer can view the document in the app or download the PDF.

This multi-tenant app uses a single DocuSeal API key and a single DocuSeal user account. Access control between
tenants is implemented on the application side, while all documents created through the API and the embedded
builder and signing form are managed by that one DocuSeal account.

## Getting started

Requires PHP 8.3+ with the `pdo_pgsql` extension, Composer, Node.js and PostgreSQL. The app is Laravel 13 with
Blade, Tailwind CSS v4 built by Vite and a few custom elements. DocuSeal is called through the official
[PHP SDK](https://github.com/docusealco/docuseal-php).

```sh
cp .env.example .env    # fill in the database URL and the DocuSeal settings
composer setup          # installs PHP and JS packages, generates APP_KEY, builds the assets
php artisan migrate     # creates the tables
php artisan db:seed     # optional: adds three demo accounts (password: `password`)
composer dev            # http://localhost:8000
```

`composer dev` runs `php artisan serve` together with the Vite dev server. Set `SERVER_PORT` in `.env` to use
another port.

The app needs the [webhook](#webhook) to work correctly: without it documents never change their status. On your machine that means running a tunnel.

Without the seed the database starts empty: the first visit opens the sign-up page. PHP limits uploads to 2 MB by default; raise
`upload_max_filesize` and `post_max_size` in `php.ini` to upload larger PDFs.

### Docker

```sh
docker build -t esignature-laravel-demo .
docker run --env-file .env -p 8000:8000 esignature-laravel-demo                     # applies the migrations, then starts
docker run --env-file .env esignature-laravel-demo php artisan db:seed --force      # creates the demo accounts
```

`DATABASE_URL` must be reachable from inside the container. The image serves the app with FrankenPHP, allows
uploads up to 50 MB and defaults to `APP_ENV=production` and `APP_DEBUG=false`; values in `.env` take precedence,
so remove those two lines from it or set them the same way.

## Configuration

| Variable | Description |
|---|---|
| `DOCUSEAL_API_KEY` | API key from the DocuSeal console. Used for API calls and to sign the embed tokens (JWT, HS256) on the server |
| `DOCUSEAL_USER_EMAIL` | Email of the DocuSeal user that owns the API key, sent as `user_email` in the builder token |
| `DOCUSEAL_HOST` | DocuSeal domain, see below. Default: `docuseal.com` |
| `DOCUSEAL_WEBHOOK_SECRET` | Optional. Value of the `X-Webhook-Secret` header sent with webhooks |
| `DOCUSEAL_WEBHOOK_HMAC_SECRET` | Optional. HMAC signing secret (`whsec_...`) used to verify the `X-Docuseal-Signature` header |
| `APP_KEY` | Secret that encrypts the session cookie. Generate one with `php artisan key:generate` |
| `DATABASE_URL` | PostgreSQL connection URL |

| Environment | `DOCUSEAL_HOST` | API key |
|---|---|---|
| Global | `docuseal.com` | https://console.docuseal.com/api |
| EU | `docuseal.eu` | https://console.docuseal.eu/api |
| On-Premises | `docuseal.yourdomain.com` | `https://docuseal.yourdomain.com/settings/api` |

The API URL and the embed script and form URLs are derived from `DOCUSEAL_HOST` (`app/Services/Docuseal.php`).

### Webhook

The webhook is required: it is the only way the app learns that a signer opened, started, signed or declined a
document, or that it expired.

In the DocuSeal console add a webhook for the `form.viewed`, `form.started`, `form.completed`, `form.declined` and
`submission.expired` events with the URL `https://your-app.example.com/docuseal-webhooks`, then secure it under
**Security** with one or both of:

- **Secret**: a header with the key `X-Webhook-Secret` and the value of `DOCUSEAL_WEBHOOK_SECRET`.
- **HMAC**: copy the signing secret (`whsec_...`) into `DOCUSEAL_WEBHOOK_HMAC_SECRET`. The app then checks the
  `X-Docuseal-Signature` header (`<timestamp>.<HMAC-SHA256 of "<timestamp>.<raw body>">`) and rejects requests
  signed more than 5 minutes ago. See [Use webhooks](https://www.docuseal.com/resources/use-webhooks).

Each secret that is set is verified. Both are optional: webhooks only change records matched by the random
`external_id` the app assigns to each submitter, which isn't guessable, but setting a secret is still recommended.

## Documentation

- [Embedded form builder](https://www.docuseal.com/docs/embedded/builder)
- [Embedded signing form](https://www.docuseal.com/docs/embedded/form)
- [API reference](https://www.docuseal.com/docs/api?lang=php)
- [All documentation](https://www.docuseal.com/docs)

## License

[MIT](LICENSE)

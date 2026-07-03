# Livrey — a grocery-delivery marketplace (2014–2015)

Livrey was an on-demand **grocery-delivery marketplace** I designed and built in 2014–2015 — essentially an Instacart-style service — for the Nashville area. Customers could shop from local stores (Kroger, Publix, Walmart), and a separate class of "shopper" users would pick up and deliver the orders and get paid out.

**This was the first real program I ever wrote.** It's what got me into software. I'm archiving it here, warts and all, as a snapshot of where I started.

> ⚠️ **Historical archive — read this first.** This is teenage, self-taught code from over a decade ago. It uses patterns that were common then but are insecure or deprecated today (see [What I'd do differently now](#what-id-do-differently-now)). It is published to document my starting point, not as an example of current practice. All real credentials, API keys, server logs, and customer data have been removed.

## What it did

- **Two-sided marketplace** with multiple user roles: customers, delivery **shoppers**, "super shoppers," and admins, each routed to their own flow after login.
- **Store selection by ZIP code** — pick a nearby store (Kroger / Publix / Walmart) and browse that store's catalog.
- **Product catalog** with categories, search, and a barcode/UPC lookup that pulled product data from the Outpan API.
- **Shopping cart, checkout, delivery scheduling, and tax calculation.**
- **PayPal payments** (via the PayPal REST PHP SDK) and **shopper payouts**.
- **Full account system**: registration, email activation, login/logout, password recovery, and profile management.
- An **admin area** to insert products and email the user base.

## Tech stack

- **Backend:** PHP (procedural), MySQL
- **Frontend:** HTML, Bootstrap 3, jQuery
- **Integrations:** PayPal REST API, Outpan product/barcode API
- **Hosting:** shared LAMP hosting

## Project structure

```
Livrey/
├── app/start.php          # Bootstraps the PayPal SDK
├── core/
│   ├── init.php           # Session + includes; loads all function modules
│   ├── database/          # DB connection
│   └── functions/         # Domain logic: users, cart, products, orders, tax, ...
├── includes/              # Shared header/footer/widget partials
├── webservice/            # Small API + photo-upload endpoints
├── index.php, store.php, results.php, add-to-cart.php,
│   checkout.php, delivery.php, payment.php, confirm.php,
│   orders.php, payout.php, profile.php, ...   # Page controllers
└── schema.sql             # Database structure (no data)
```

## Data model

The database (see [`schema.sql`](schema.sql)) centers on six tables: `users` (customers and shoppers share the table, distinguished by a `type`/`shopper` flag), `address`, `cart`, `categories`, `products`, and `stores`.

## Running it

This is an archived snapshot and is not runnable out of the box. To stand it up you would need to:

1. Create a MySQL database and import [`schema.sql`](schema.sql).
2. Fill in the placeholder credentials (`DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`) in `core/database/connect.php`, `core/con/con.php`, and `webservice/includes/config.php`.
3. Add your own PayPal credentials in `app/start.php` and an Outpan API key in `outpan.php`.
4. Install the PayPal PHP SDK into `vendor/` (it is not committed).
5. Serve on a PHP environment. Note: it targets the long-removed `mysql_*` extension (PHP < 7).

## What I'd do differently now

Keeping this honest — here's what I'd change with what I know today:

- **Passwords** were hashed with unsalted MD5. Today: `password_hash()` / bcrypt or Argon2.
- **Database access** used the deprecated `mysql_*` API with a lot of string-built SQL. Today: PDO with prepared statements everywhere.
- **Access control** was enforced by emitting `<script>location.href=...</script>` redirects, which don't stop the PHP page from rendering. Today: real server-side `header('Location: ...')` redirects with `exit`, and proper middleware/guards.
- **Password recovery** emailed a new plaintext password. Today: expiring, single-use reset tokens.
- **Secrets** were hardcoded in source. Today: environment variables / untracked config, never committed.
- **Structure** was procedural page scripts. Today: a framework (or at least MVC), templating, and automated tests.

That gap between then and now is exactly why I'm proud to keep this around.

## License

Released under the [MIT License](LICENSE).

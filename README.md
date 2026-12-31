# My ISP Billing

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3.x-F59E0B?style=for-the-badge&logo=laravel&logoColor=white)
![MikroTik API](https://img.shields.io/badge/MikroTik-RouterOS%20API-000000?style=for-the-badge)
![License](https://img.shields.io/badge/License-AGPL--3.0-green?style=for-the-badge)

**MikroTik ISP billing software — PPPoE, Hotspot, reseller, customer portal, payment & plugins in one place.**

**MikroTik ISP বিলিং সফটওয়্যার — PPPoE, Hotspot, reseller, customer portal, payment আর plugin সব এক জায়গায়।**

By **Kazi Shohan** · [GitHub](https://github.com/nrlsohan) · [Facebook](https://facebook.com/nrlsohan) · [WhatsApp: 01911615166](https://wa.me/8801911615166) · [nrlshohan@gmail.com](mailto:nrlshohan@gmail.com)

[Features](#features--ফিচার) • [Screenshots](#screenshots--ছবি) • [Requirements](#requirements--যা-লাগবে) • [Install](#install--ইনস্টল) • [Cron](#cron-job--ক্রোন-জব) • [Plugins](#plugins--marketplace--প্লাগইন-ও-মার্কেটপ্লেস) • [Update](#update--আপডেট) • [Troubleshooting](#troubleshooting--সমস্যা-হলে) • [Support](#support--সাপোর্ট) • [License](#license--লাইসেন্স)

</div>

---

## What is My ISP Billing? / My ISP Billing কী?

My ISP Billing is a complete billing and management system for ISPs running
MikroTik routers. One installation serves three addresses from the same code:

My ISP Billing হলো MikroTik router চালানো ISP-দের জন্য সম্পূর্ণ বিলিং ও
ম্যানেজমেন্ট সিস্টেম। একবার install করলেই একই কোড থেকে তিনটা ঠিকানা চলে:

| Address / ঠিকানা | What opens / কী খুলবে |
|---|---|
| `https://yourdomain.com` | Company main site (packages, gallery, contact) / কোম্পানির মূল পেজ (প্যাকেজ, গ্যালারি, যোগাযোগ) |
| `https://billing.yourdomain.com` | Admin / reseller billing panel / Admin ও reseller বিলিং প্যানেল |
| `https://portal.yourdomain.com` | Customer portal (bill, pay, live traffic) / Customer portal (বিল, পেমেন্ট, live traffic) |

The code decides what to show from the domain name, so there is only **one
project folder and one database** to maintain.

কোড ডোমেইনের নাম দেখেই বুঝে নেয় কোন পেজ দেখাবে, তাই সামলাতে হয় শুধু
**একটাই project folder আর একটাই database**।

## Features / ফিচার

### Customers & Billing / Customer ও বিলিং
- PPPoE customer management synced with MikroTik RouterOS API
  (MikroTik RouterOS API-র সাথে sync করা PPPoE customer management)
- Package setup with speed / rate-limit, synced from MikroTik
  (speed / rate-limit সহ package setup, MikroTik থেকে sync হয়)
- Monthly billing, due/paid tracking, auto-disable on expiry
  (মাসিক বিল, বাকি/পরিশোধের হিসাব, মেয়াদ শেষে auto-disable)
- Payment collection, collections report, expense management
  (টাকা আদায়, আদায়ের report, খরচের হিসাব)
- Profit & Loss summary with 12-month trend
  (১২ মাসের trend সহ লাভ-ক্ষতির সারাংশ)
- Support tickets and customer reviews (support ticket ও customer review)
- Address/area setup, IP & pool management (এলাকা setup, IP ও pool management)

### MikroTik Integration / MikroTik সংযোগ
- Multiple routers, PPPoE server, IP pools, queues, firewall, VLAN
  (একাধিক router, PPPoE server, IP pool, queue, firewall, VLAN)
- Live traffic monitor per router interface or per user
  (router interface বা user অনুযায়ী live traffic monitor)
- Router log polling and MikroTik sync (router log ও MikroTik sync)
- Hotspot users, profiles and voucher generation
  (Hotspot user, profile ও voucher তৈরি)
- Downloadable MikroTik Hotspot login page template
  (download করা যায় এমন MikroTik Hotspot login page template)

### Reseller System / Reseller সিস্টেম
- Reseller accounts with wallet balance and commissions
  (wallet balance ও commission সহ reseller account)
- Reseller packages, rates and voucher sales
  (reseller package, rate ও voucher বিক্রি)
- Roles: Super Admin, Admin, Manager, Reseller
  (ভূমিকা: Super Admin, Admin, Manager, Reseller)

### Customer Portal / Customer Portal
- Customers log in to see package, due bill and payment history
  (customer login করে package, বাকি বিল ও payment history দেখতে পারে)
- Online bill payment and voucher recharge (online বিল পরিশোধ ও voucher recharge)
- Live traffic view and support (live traffic ও support)

### Payments & SMS / Payment ও SMS
- bKash, Nagad and SSLCommerz payment gateways
  (bKash, Nagad ও SSLCommerz payment gateway)
- bKash Merchant IPN auto-activation (bKash Merchant IPN দিয়ে auto-activation)
- MFS SMS forwarder webhook (bKash / Nagad / Rocket) with secure token
  (secure token সহ MFS SMS forwarder webhook — bKash / Nagad / Rocket)
- SMS setup and templates for bill reminders
  (বিলের reminder-এর জন্য SMS setup ও template)

### Plugins / Plugin
- Built-in Plugin Manager with a Marketplace (store)
  (Marketplace/store সহ built-in Plugin Manager)
- Free plugins install in one click; paid plugins use a license/token
  (free plugin এক click-এ install; paid plugin-এ license/token লাগে)
- Plugins add their own menu, pages and dashboard cards
  (plugin নিজের menu, page ও dashboard card যোগ করে)
- Core updates never delete installed plugins
  (core update-এ install করা plugin কখনো মুছে যায় না)

### System / সিস্টেম
- Web installer at `/install` — no terminal needed on cPanel hosting
  (`/install`-এ web installer — cPanel hosting-এ terminal লাগে না)
- One single cron runs scheduler + queue (shown in Cron Setup)
  (একটাই cron scheduler + queue চালায়, Cron Setup-এ দেখা যায়)
- Built-in update system from GitHub (GitHub থেকে built-in update system)
- Activity logs / audit trail (activity log / audit trail)
- Bengali + English language files (বাংলা + English ভাষার ফাইল)

## Screenshots / ছবি

| Dashboard | Live Traffic Monitor |
|:---:|:---:|
| ![Dashboard](docs/screenshots/dashboard.png) | ![Live Traffic Monitor](docs/screenshots/live-traffic.png) |
| **Profit & Loss** | **Packages Setup** |
| ![Profit & Loss](docs/screenshots/profit-loss.png) | ![Packages Setup](docs/screenshots/packages.png) |
| **Main Site** | |
| ![Main Site](docs/screenshots/main-site.png) | |

## Requirements / যা লাগবে

- PHP **8.3** or higher (with `intl` and standard Laravel extensions)
  / PHP **8.3** বা তার বেশি (`intl` ও সাধারণ Laravel extension সহ)
- MySQL / MariaDB database / MySQL / MariaDB database
- A domain with two subdomains: `billing` and `portal`
  (all three point to the same `public/` folder)
  / একটা ডোমেইন, সাথে `billing` ও `portal` নামে দুইটা subdomain
  (তিনটাই একই `public/` folder-এ point করবে)
- MikroTik RouterOS with API service enabled (port `8728`, or `8729` SSL),
  reachable from the hosting server (public IP / port-forward / VPN)
  / API service চালু থাকা MikroTik RouterOS (port `8728`, বা SSL হলে `8729`),
  hosting server থেকে পৌঁছানো যেতে হবে (public IP / port-forward / VPN)
- For cPanel installs, the package must include the `vendor/` folder
  / cPanel-এ install করতে প্যাকেজের ভিতরে `vendor/` folder থাকতে হবে

## Install / ইনস্টল

Full step-by-step guide (English + simple Bengali): **[INSTALL.md](INSTALL.md)**
/ ধাপে ধাপে পুরো গাইড (English + সহজ বাংলা): **[INSTALL.md](INSTALL.md)**

Short version / সংক্ষেপে:

1. Upload all files to one folder on your hosting, e.g. `billing_app`
   (do not scatter them inside `public_html`).
   / সব ফাইল হোস্টিংয়ের একটা folder-এ তোলো, যেমন `billing_app`
   (`public_html`-এর ভিতরে ছড়িয়ে দিও না)।
2. In cPanel → Domains, create `billing` and `portal` subdomains.
   / cPanel → Domains থেকে `billing` আর `portal` নামে দুইটা subdomain বানাও।
3. Point the main domain, `billing` and `portal` document roots all to
   the same place: `billing_app/public`.
   / main domain, `billing` আর `portal` — তিনটারই Document Root দাও
   একই জায়গায়: `billing_app/public`।
4. In cPanel → MySQL Databases, create a new database and database user,
   and give the user all privileges on that database.
   / cPanel → MySQL Databases থেকে নতুন database আর database user বানিয়ে
   user-কে ওই database-এর সব permission দাও।
5. Open `https://yourdomain.com/install` and fill in: base domain,
   database name / username / password, and your admin name, email and
   password. The installer creates all tables, your Super Admin account,
   and a secret license key for that hosting. No separate SQL file needed —
   the table rules are inside the code.
   / ব্রাউজারে যাও `https://yourdomain.com/install`। ফর্মে দাও: মূল ডোমেইন,
   database name / username / password, আর তোমার admin নাম, email ও
   password। Installer নিজে সব table, তোমার Super Admin account আর ওই
   hosting-এর জন্য secret license key বানিয়ে দেবে। আলাদা SQL file লাগে না —
   table বানানোর নিয়ম কোডের ভিতরেই আছে।
6. Add the cron job (next section). / Cron job বসাও (পরের অংশ দেখো)।

### First login / প্রথম login

- Admin panel / Admin প্যানেল: `https://billing.yourdomain.com/login`
  — log in with the admin email and password you gave in `/install`.
  / `/install`-এ দেওয়া admin email ও password দিয়ে login করো।
- Customer portal: `https://portal.yourdomain.com/login`
  — customers log in with their PPPoE username and password.
  / customer-রা তাদের PPPoE username ও password দিয়ে login করে।
- After install, `/install` only shows "Already installed".
  / install হয়ে গেলে `/install` শুধু "Already installed" দেখাবে।

### Add your MikroTik router / MikroTik router যোগ করো

1. In the admin panel, open the MikroTik / router section and add a router:
   name, router IP/host, API port (`8728`, or `8729` for SSL),
   API username and password.
   / Admin প্যানেলে MikroTik / router অংশে গিয়ে router যোগ করো:
   নাম, router IP/host, API port (`8728`, SSL হলে `8729`),
   API username ও password।
2. On the MikroTik, enable the API service
   (IP → Services → api) and make sure the hosting server can reach the
   router (public IP / port-forward / VPN). A LAN-only IP will not connect
   from hosting.
   / MikroTik-এ API service চালু করো (IP → Services → api) আর নিশ্চিত হও
   hosting server router-এ পৌঁছাতে পারে (public IP / port-forward / VPN)।
   শুধু LAN-এর ভিতরের IP হলে hosting থেকে connect হবে না।
3. Test the connection, then sync packages/pools and add customers.
   / Connection test করো, তারপর package/pool sync করে customer যোগ করো।

### Hotspot / Hotspot

- Hotspot users, profiles and vouchers are managed in the panel after a
  router is added and selected (Dashboard, Users, Sessions, Vouchers,
  Profiles, Reports, Setup tabs).
  / Router যোগ করে select করার পর প্যানেল থেকে Hotspot user, profile ও
  voucher সামলানো যায় (Dashboard, Users, Sessions, Vouchers, Profiles,
  Reports, Setup tab)।
- First create a profile/package under **Profiles**, then generate vouchers
  under **Vouchers** (choose profile + quantity, generate/print).
  / আগে **Profiles**-এ profile/package বানাও, তারপর **Vouchers** থেকে
  voucher তৈরি করো (profile ও সংখ্যা বেছে generate/print)।
- The hotspot login page itself is the MikroTik's own captive portal.
  A ready Leon Telecom hotspot template ZIP can be downloaded from the
  panel's **Hotspot Login Page** menu; upload the whole `hotspot` folder
  to MikroTik Files and set Hotspot Server Profile HTML Directory to
  `hotspot`.
  / Hotspot login page-টা MikroTik-এর নিজের captive portal।
  তৈরি Leon Telecom hotspot template ZIP প্যানেলের **Hotspot Login Page**
  menu থেকে download করা যায়; পুরো `hotspot` folder MikroTik Files-এ তুলে
  Hotspot Server Profile-এর HTML Directory দাও `hotspot`।

### Payment gateways / Payment gateway

- Supported: **bKash**, **Nagad**, **SSLCommerz**. Customers pay from the
  portal and the payment posts automatically.
  / সমর্থিত: **bKash**, **Nagad**, **SSLCommerz**। Customer portal থেকে
  payment করে, টাকা নিজে নিজে হিসাবে বসে যায়।
- You must enter your own merchant credentials in the panel's payment
  settings first; without them the gateway will not work.
  / আগে প্যানেলের payment settings-এ নিজের merchant credentials বসাতে হবে;
  না বসালে gateway চলবে না।
- bKash Merchant IPN and the MFS SMS forwarder webhook (with its secure
  token) can auto-activate customers when payment arrives.
  / bKash Merchant IPN আর MFS SMS forwarder webhook (secure token সহ)
  payment এলেই customer auto-activate করতে পারে।

### SMS / SMS

- Configure your SMS gateway in **SMS Setup** (API URL/key from your SMS
  provider), then set the templates for bill reminders etc.
  / **SMS Setup**-এ নিজের SMS gateway বসাও (SMS provider-এর দেওয়া
  API URL/key), তারপর বিল reminder ইত্যাদির template ঠিক করো।
- Bulk SMS runs through the queue, which the single cron processes.
  / Bulk SMS queue দিয়ে যায়, একটাই cron সেটা চালায়।

### Multiple domains on one hosting / এক হোস্টিংয়ে একাধিক ডোমেইন

Install a separate copy per domain — separate folder, separate database,
its own `billing` + `portal` subdomains. Copies never mix with each other.
Each copy's `.env` uses its own base domain (`APP_URL=https://<base-domain>`).

প্রতিটা ডোমেইনের জন্য আলাদা copy install করো — আলাদা folder, আলাদা
database, নিজের `billing` + `portal` subdomain। একটার সাথে আরেকটা মিশবে না।
প্রতিটা copy-র `.env`-তে নিজের মূল ডোমেইন থাকবে
(`APP_URL=https://<base-domain>`)।

## Cron Job / ক্রোন জব

Only **one** cron job is needed. It runs the scheduler and the queue:
expiry/auto-disable, billing generation, SMS reminders, router log
polling, bulk SMS and daily sync.

মাত্র **একটাই** cron job লাগবে। এটা scheduler আর queue দুটোই চালায়:
মেয়াদ শেষে auto-disable, বিল তৈরি, SMS reminder, router log, bulk SMS
আর daily sync।

**Where to get the exact command:** log in to the admin panel →
**Main Site Setup → Cron Setup**. The modal shows the ready-to-copy
command for your hosting (built from your real folder path) and the
last scheduler run status ("Running" + time).

**Exact command কোথায় পাবে:** Admin প্যানেলে login করে
**Main Site Setup → Cron Setup** খোলো। ওখানে তোমার hosting-এর আসল
folder path দিয়ে তৈরি, copy করার মতো command আর শেষ scheduler run-এর
অবস্থা ("Running" + সময়) দেখাবে।

**Command pattern / Command-এর ধরন:**

```bash
* * * * * cd '/path/to/billing_app' && php artisan schedule:run >> /dev/null 2>&1
```

On some hosts PHP must be called by its full path, e.g.
`/opt/alt/php83/usr/bin/php artisan schedule:run` — always copy the exact
command shown in Cron Setup instead of typing it yourself.

কিছু hosting-এ PHP-কে পুরো path দিয়ে ডাকতে হয়, যেমন
`/opt/alt/php83/usr/bin/php artisan schedule:run` — নিজে type না করে
Cron Setup-এ দেখানো exact command-টাই copy করো।

**How to add it / কিভাবে বসাবে:**

1. Copy the command from **Main Site Setup → Cron Setup**.
   / **Main Site Setup → Cron Setup** থেকে command-টা copy করো।
2. cPanel → **Cron Jobs** → add a new cron with timing **every minute**
   (`* * * * *` — Minute `*`, Hour `*`, Day `*`, Month `*`, Weekday `*`).
   / cPanel → **Cron Jobs** → প্রতি মিনিটে (`* * * * *` — Minute `*`,
   Hour `*`, Day `*`, Month `*`, Weekday `*`) চলার timing দিয়ে নতুন
   cron যোগ করো।
3. Paste the command and save. / Command-টা paste করে save করো।
4. Wait 1–2 minutes, reopen Cron Setup — it should show
   "Last scheduler run: Running" with a fresh time.
   / ১–২ মিনিট অপেক্ষা করে আবার Cron Setup খোলো — "Last scheduler run:
   Running" আর নতুন সময় দেখানোর কথা।

Do not add a second queue cron — the one cron already processes the queue.
দ্বিতীয় queue cron বসিও না — একটা cron-ই queue চালায়।

## Plugins & Marketplace / প্লাগইন ও মার্কেটপ্লেস

Plugins live in the `plugins/` folder, one folder per plugin, each with a
`plugin.json` identity file. Installing a plugin automatically adds its
menu to the left sidebar and can add cards to the dashboard.

Plugin থাকে `plugins/` folder-এ, প্রতিটার আলাদা folder, ভিতরে
`plugin.json` পরিচয় ফাইল। Plugin install করলেই বাম sidebar-এ ওর menu
নিজে নিজে যোগ হয়, dashboard-এ card-ও আসতে পারে।

- **Marketplace (store):** the plugin list is `marketplace.json` in this
  repository. Free plugins install in one click from
  **Plugin Manager → Marketplace**.
  / **Marketplace (store):** plugin-এর তালিকা এই repository-র
  `marketplace.json` ফাইলে থাকে। Free plugin **Plugin Manager →
  Marketplace** থেকে এক click-এ install হয়।
- **Paid plugins / Paid plugin:** kept in a **private** repository (so the
  ZIP cannot be downloaded freely) and shown in the marketplace with a
  price and **Buy Now**. They download/auto-install only with a valid
  license/token, checked by the license server; without a token the
  download does not happen.
  / Paid plugin **private** repository-তে থাকে (যাতে ZIP সবাই free
  নামাতে না পারে), marketplace-এ দাম আর **Buy Now** দেখায়। বৈধ
  license/token থাকলেই download/auto-install হয়, token যাচাই করে
  license server; token ছাড়া download হবে না।
- **Manual install:** upload a plugin ZIP in Plugin Manager, install from
  a GitHub link or Composer package, or place the plugin folder in
  `plugins/` via cPanel and press Install once (for its database tables).
  / **হাতে install:** Plugin Manager-এ plugin ZIP upload করো, GitHub link
  বা Composer package থেকে install করো, অথবা cPanel দিয়ে plugin folder
  `plugins/`-এ রেখে একবার Install চাপো (ওর database table-এর জন্য)।
- **Make your own plugin:** simple Bengali A–Z guide —
  **[PLUGIN-GUIDE-BN.md](PLUGIN-GUIDE-BN.md)**
  (technical reference: [PLUGIN_DEVELOPMENT.md](PLUGIN_DEVELOPMENT.md))
  / **নিজে plugin বানাতে:** সহজ বাংলায় A–Z গাইড —
  **[PLUGIN-GUIDE-BN.md](PLUGIN-GUIDE-BN.md)**
  (technical reference: [PLUGIN_DEVELOPMENT.md](PLUGIN_DEVELOPMENT.md))

Example plugins: **OLT Manager** (EPON/GPON OLT Telnet connection —
Generic / Huawei / ZTE / FiberHome / BDCOM / VSOL, with online/offline
dashboard card) and **Inventory & Asset Manager**.

উদাহরণ plugin: **OLT Manager** (EPON/GPON OLT Telnet connection —
Generic / Huawei / ZTE / FiberHome / BDCOM / VSOL, online/offline
dashboard card সহ) আর **Inventory & Asset Manager**।

## Update / আপডেট

Updates come from this GitHub repository through the built-in update
system inside the admin panel. When a new version is released here, the
panel shows the update and one click downloads and applies it.
Installed plugins in `plugins/` are kept during core updates.
(The `/install` page is for first-time installation only, not updates.)

Update আসে এই GitHub repository থেকে, admin প্যানেলের ভিতরের built-in
update system দিয়ে। এখানে নতুন version release হলে প্যানেলে update
দেখাবে, এক click-এ download হয়ে বসে যাবে। Core update-এর সময়
`plugins/`-এর install করা plugin থেকে যায়।
(`/install` পেজ শুধু প্রথমবার install-এর জন্য, update-এর জন্য না।)

## Tech Stack / Tech Stack

- **Backend:** Laravel 12, Filament 3, Livewire
- **Router:** MikroTik RouterOS API
- **Roles & audit:** Spatie Laravel Permission + Activity Log
- **Frontend:** Tailwind CSS, Bootstrap, ApexCharts
- **Database:** MySQL / MariaDB

## Troubleshooting / সমস্যা হলে

- **`billing`/`portal` does not open** → check the document root is
  `billing_app/public` for main domain, `billing` and `portal`.
  / **`billing`/`portal` খুলছে না** → main domain, `billing`, `portal`
  তিনটার Document Root `billing_app/public` আছে কিনা দেখো।
- **Redirects go to `billing.billing.…`** → `.env` `APP_URL` must be the
  base domain only, e.g. `APP_URL=https://yourdomain.com`.
  / **Redirect `billing.billing.…`-তে যাচ্ছে** → `.env`-তে `APP_URL`
  শুধু মূল ডোমেইন হবে, যেমন `APP_URL=https://yourdomain.com`।
- **Database error** → check database name, username, password, and that
  the user has all privileges on that database.
  / **Database error** → database name, username, password ঠিক আছে কিনা
  আর user-কে ওই database-এর সব permission দেওয়া আছে কিনা দেখো।
- **PHP errors / blank page** → set PHP 8.3 (cPanel → MultiPHP Manager)
  with the `intl` extension; make sure the package includes `vendor/`.
  / **PHP error / সাদা পেজ** → PHP 8.3 করো (cPanel → MultiPHP Manager),
  `intl` extension সহ; প্যাকেজে `vendor/` আছে কিনা দেখো।
- **Cron not running** → the cron must run every minute (`* * * * *`)
  with the exact command copied from **Main Site Setup → Cron Setup**;
  check "Last scheduler run" there. On some hosts use the full PHP path.
  / **Cron চলছে না** → cron প্রতি মিনিটে (`* * * * *`) চলতে হবে,
  **Main Site Setup → Cron Setup** থেকে copy করা exact command দিয়ে;
  ওখানে "Last scheduler run" দেখো। কিছু hosting-এ PHP-র পুরো path লাগে।
- **Router will not connect** → enable MikroTik API service (port `8728`),
  check API username/password, and make sure hosting can reach the router
  (public IP / port-forward / VPN). LAN-only IPs do not work from hosting.
  / **Router connect হচ্ছে না** → MikroTik API service চালু করো (port
  `8728`), API username/password মেলাও, আর hosting থেকে router-এ
  পৌঁছানো যায় কিনা দেখো (public IP / port-forward / VPN)। শুধু LAN-এর
  IP hosting থেকে চলবে না।
- **Payment gateway not working** → enter your bKash/Nagad/SSLCommerz
  merchant credentials in payment settings; check callback/IPN URLs.
  / **Payment gateway চলছে না** → payment settings-এ নিজের
  bKash/Nagad/SSLCommerz merchant credentials বসাও; callback/IPN URL মেলাও।
- **SMS not sending** → configure the gateway in **SMS Setup** and confirm
  the cron is running (bulk SMS goes through the queue).
  / **SMS যাচ্ছে না** → **SMS Setup**-এ gateway বসাও আর cron চলছে কিনা
  নিশ্চিত হও (bulk SMS queue দিয়ে যায়)।
- **Plugin menu missing** → refresh the page; if the plugin has database
  tables, press Install once in Plugin Manager.
  / **Plugin-এর menu আসছে না** → পেজ refresh করো; plugin-এর database
  table থাকলে Plugin Manager থেকে একবার Install চাপো।
- **Paid plugin will not download** → a valid license/token is required;
  free plugins need no token.
  / **Paid plugin download হচ্ছে না** → বৈধ license/token লাগবে;
  free plugin-এ token লাগে না।

## Support / সাপোর্ট

**Kazi Shohan**

- GitHub: [github.com/nrlsohan](https://github.com/nrlsohan)
- Facebook: [facebook.com/nrlsohan](https://facebook.com/nrlsohan)
- WhatsApp: [01911615166](https://wa.me/8801911615166)
- Email: [nrlshohan@gmail.com](mailto:nrlshohan@gmail.com)

## License / লাইসেন্স

This project is open-source software licensed under the
[AGPL-3.0 license](LICENSE). The original copyright and attribution
terms in the LICENSE file remain in force, including the required
"Powered by Leon Telecom" credit linking to https://leontelecom.xyz.
My ISP Billing branding is added alongside that credit, not instead of it.

এই project open-source software, [AGPL-3.0 license](LICENSE)-এর অধীনে।
LICENSE ফাইলের মূল copyright ও attribution শর্ত বহাল আছে, যার মধ্যে
https://leontelecom.xyz-এ link করা বাধ্যতামূলক "Powered by Leon Telecom"
credit-ও আছে। My ISP Billing branding ওই credit-এর পাশে যোগ করা,
ওটার বদলে না।

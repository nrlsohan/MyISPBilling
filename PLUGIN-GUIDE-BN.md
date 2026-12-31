# Plugin বানানো ও Store-এ দেওয়ার গাইড

## Plugin কোথায় থাকে, কীভাবে কাজ করে

- প্রতিটা plugin থাকে প্রজেক্টের `plugins/` ফোল্ডারের ভিতরে,
  নিজের আলাদা ফোল্ডারে: `plugins/plugin-er-naam/`
- প্রতিটা plugin-এর ভিতরে `plugin.json` ফাইল থাকে — ওখানে plugin-এর
  নাম, version, author লেখা থাকে। এই ফাইল দেখেই সিস্টেম plugin চেনে।
- Plugin install হলে ওর পেজ/মেনু admin প্যানেলের বাম পাশের মেনুতে
  নিজে নিজে যোগ হয়ে যায়। মূল কোডে হাত দিতে হয় না।
- Core update হলে `plugins/` ফোল্ডার মুছে যায় না, plugin থেকে যায়।

## Plugin-এর ভিতরে কী কী ফাইল থাকে

```
plugins/my-plugin/
├── plugin.json            ← plugin-এর পরিচয়: নাম, version, author
├── Plugin.php             ← মূল ফাইল: মেনু আর পেজ যোগ করে
├── Filament/
│   ├── Pages/             ← admin প্যানেলের পেজ
│   ├── Resources/         ← table/form ধরনের পেজ
│   └── Widgets/           ← dashboard-এর ছোট কার্ড
├── database/migrations/   ← plugin-এর নিজের database table
├── routes/web.php         ← plugin-এর নিজের ঠিকানা/লিংক
├── config/my-plugin.php   ← plugin-এর setting
└── resources/views/       ← পেজের ডিজাইন
```

সব ফাইল নিজে বানাতে হয় না — নিচের command দিলেই পুরো কাঠামোটা
তৈরি হয়ে যায়, তারপর শুধু নিজের feature-এর কোড বসাতে হয়।

## নতুন plugin বানানো (ধাপে ধাপে)

1. কম্পিউটারে প্রজেক্টের ফোল্ডারে গিয়ে এই command দাও
   (নামটা ছোট হাতের, মাঝে `-` দিয়ে):

   ```
   php artisan plugin:make my-plugin --author="Kazi Shohan"
   ```

   টাকা দিয়ে বিক্রির plugin হলে শেষে `--premium` যোগ করো।
   এতে `plugins/my-plugin/` ফোল্ডারে সব দরকারি ফাইল তৈরি হয়ে যাবে।

2. ওই ফোল্ডারের ভিতরে নিজের feature-এর কোড বসাও:
   - `Plugin.php` — plugin-এর মূল ফাইল, মেনু আর পেজ এখান থেকে যোগ হয়
   - `Filament/Pages/` — admin প্যানেলের পেজ
   - `database/migrations/` — plugin-এর নিজের database table
   - `resources/views/` — পেজের ডিজাইন
   - বিস্তারিত নিয়ম: প্রজেক্টের `PLUGIN_DEVELOPMENT.md` ফাইলে আছে

3. নিজের সাইটে test করো:

   ```
   php artisan plugin:install my-plugin
   ```

   তারপর admin প্যানেলে ঢুকে দেখো মেনুতে plugin এসেছে কিনা,
   পেজ খুলছে কিনা, error আসছে কিনা।

## Store (Marketplace)-এ দেওয়া

1. Plugin-এর ফোল্ডারটা আলাদা একটা GitHub repo-তে তোলো,
   যেমন `github.com/nrlsohan/MyISPBilling-my-plugin`।
2. ওই repo-তে একটা version tag দাও, যেমন `v1.0.0`।
   ZIP download link হবে এমন:
   `https://github.com/nrlsohan/MyISPBilling-my-plugin/archive/refs/tags/v1.0.0.zip`
3. মূল প্রজেক্টের (`MyISPBilling`) `marketplace.json` ফাইলে
   নতুন একটা entry যোগ করো:

   ```json
   {
       "id": "my-plugin",
       "name": "My Plugin",
       "version": "1.0.0",
       "description": "Plugin-ta ki kore ek line e",
       "author": "Kazi Shohan",
       "author_url": "https://github.com/nrlsohan",
       "icon": "bi-puzzle",
       "category": "General",
       "repository": "https://github.com/nrlsohan/MyISPBilling-my-plugin",
       "download_url": "https://github.com/nrlsohan/MyISPBilling-my-plugin/archive/refs/tags/v1.0.0.zip",
       "is_free": true,
       "tags": ["my", "plugin"]
   }
   ```

   - Free plugin: `"is_free": true` — Marketplace-এ Install বাটন দেখাবে।
   - টাকার plugin: `"is_free": false` আর `"price"` ও `"purchase_url"`
     যোগ করো — তখন Buy Now দেখাবে।

4. `marketplace.json` GitHub-এ push করলেই সবার Plugin Manager-এর
   Marketplace tab-এ plugin-টা দেখাবে। Install চাপলে ZIP নেমে
   `plugins/` ফোল্ডারে বসে যাবে।

## সরাসরি cPanel-এ তুললে

Plugin-এর ফোল্ডারটা cPanel-এ `billing_app/plugins/`-এর ভিতরে তুলে দিলেই
হবে — পেজ refresh করলেই মেনুতে চলে আসবে, আলাদা করে চালু করতে হয় না।
শুধু plugin-এর নিজের database table থাকলে Plugin Manager থেকে একবার
Install চাপতে হবে, যাতে table-গুলো তৈরি হয়।

## নতুন version দেওয়া

1. Plugin repo-তে কোড বদলে নতুন tag দাও, যেমন `v1.0.1`।
2. `marketplace.json`-এ ওই plugin-এর `version` আর `download_url`
   নতুনটা করে push করো।
3. ব্যবহারকারীরা Plugin Manager থেকেই update পেয়ে যাবে।

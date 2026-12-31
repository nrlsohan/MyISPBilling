# My ISP Billing — Install Guideline (ইনস্টল গাইড)

একটাই প্রজেক্ট, একটাই ফোল্ডার। একই কোড থেকে তিনটা ঠিকানা চলে:

| ঠিকানা | কী খুলবে |
|---|---|
| `https://yourdomain.com` | কোম্পানির মূল পেজ |
| `https://billing.yourdomain.com` | Admin প্যানেল |
| `https://portal.yourdomain.com` | Customer portal |

## দরকার হবে

- cPanel হোস্টিং, PHP 8.3
- একটা ডোমেইন (যেমন `yourdomain.com`)
- প্যাকেজের ভিতরে `vendor/` ফোল্ডার থাকতে হবে

## ধাপে ধাপে ইনস্টল

1. **ফাইল তোলো:** সব ফাইল হোস্টিংয়ের একটা ফোল্ডারে তোলো, যেমন `billing_app`।
   ফাইল `public_html`-এর ভিতরে ছড়িয়ে দিও না।
2. **Subdomain বানাও:** cPanel → Domains থেকে `billing` আর `portal` নামে
   দুইটা subdomain বানাও।
3. **একই ফোল্ডারে জোড়ো:** main domain, `billing` আর `portal` — তিনটারই
   Document Root দাও একই জায়গায়: `billing_app/public`।
   (তিনটা ঠিকানা, কিন্তু ফাইল একটাই — কোড ডোমেইন দেখে বুঝে নেয় কোন পেজ দেখাবে।)
4. **Database বানাও:** cPanel → MySQL Databases থেকে নতুন database আর
   database user বানিয়ে user-কে ওই database-এর সব permission দাও।
5. **Install করো:** ব্রাউজারে যাও `https://yourdomain.com/install`।
   ফর্মে দাও: মূল ডোমেইন, database name, database username, database password,
   আর তোমার admin নাম, email ও password। Install বাটনে চাপ দাও।
   বাকিটা installer নিজে করবে।
6. **Cron বসাও:** Admin প্যানেলে login করে Main Site Setup → Cron Setup
   থেকে command-টা copy করে cPanel → Cron Jobs-এ প্রতি মিনিটে
   (`* * * * *`) বসাও। একটা cron-ই সব কাজ চালাবে।

## Install-এর পর

- Admin: `https://billing.yourdomain.com/login`
- Customer: `https://portal.yourdomain.com/login`
- একবার install হয়ে গেলে `/install` আর দ্বিতীয়বার install করবে না,
  "Already installed" দেখাবে।
- Update `/install` থেকে হয় না। Update হবে প্যানেলের ভিতরের
  আগের update সিস্টেম থেকে।

## আরেকটা ডোমেইনে আরেকটা copy

একই হোস্টিংয়ে একাধিক ডোমেইন থাকলে প্রতিটার জন্য আলাদা ফোল্ডার আর
আলাদা database নিয়ে উপরের ধাপগুলো আবার করো। একটার সাথে আরেকটা মিশবে না।

## সমস্যা হলে

- `billing`/`portal` খুলছে না → Document Root `billing_app/public` আছে কিনা দেখো।
- Database error → database name, username, password ঠিক দিয়েছো কিনা দেখো,
  আর user-কে database-এর permission দেওয়া আছে কিনা দেখো।
- PHP version 8.3 না হলে cPanel → MultiPHP Manager থেকে 8.3 করে দাও।

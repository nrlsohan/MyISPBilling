<?php
/**
 * My ISP Billing — web installer (install only).
 *
 * Fresh hosting: open https://<domain>/install, enter database + admin
 * details, submit. Updates are NOT handled here; they stay in the
 * built-in update system inside the admin panel.
 *
 * This file is intentionally standalone (no Laravel boot for the form)
 * so it works before .env / APP_KEY / database exist. Laravel is only
 * bootstrapped after .env is written, to run migrations and seeders.
 */

declare(strict_types=1);

$basePath = dirname(__DIR__);
$lockFile = $basePath.'/storage/app/installed.lock';
$licenseFile = $basePath.'/storage/app/license.key';
$envFile = $basePath.'/.env';

function e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function page(string $title, string $body): void
{
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">'
        .'<meta name="viewport" content="width=device-width, initial-scale=1">'
        .'<title>'.e($title).' — My ISP Billing</title>'
        .'<style>body{font-family:system-ui,sans-serif;background:#0f172a;color:#e2e8f0;'
        .'display:flex;justify-content:center;padding:2rem 1rem}main{background:#1e293b;'
        .'border-radius:12px;padding:2rem;max-width:520px;width:100%}h1{font-size:1.4rem;margin-top:0}'
        .'label{display:block;margin:.9rem 0 .3rem;font-size:.9rem}input{width:100%;padding:.6rem;'
        .'border-radius:8px;border:1px solid #475569;background:#0f172a;color:#e2e8f0;box-sizing:border-box}'
        .'button{margin-top:1.4rem;width:100%;padding:.8rem;border:0;border-radius:8px;'
        .'background:#16a34a;color:#fff;font-size:1rem;cursor:pointer}'
        .'.err{background:#7f1d1d;padding:.8rem;border-radius:8px}.ok{background:#14532d;padding:.8rem;border-radius:8px}'
        .'small{color:#94a3b8}</style></head><body><main>'.$body
        .'<p><small>Powered by <a style="color:#94a3b8" href="https://leontelecom.xyz" target="_blank" rel="noopener">Leon Telecom</a></small></p>'
        .'</main></body></html>';
}

if (is_file($lockFile)) {
    page('Already installed', '<h1>Already installed</h1>'
        .'<p class="ok">This site is already installed. '
        .'For updates, use the built-in update system inside the admin panel.</p>');
    exit;
}

$errors = [];
$old = ['db_name' => '', 'db_user' => '', 'admin_name' => '', 'admin_email' => '', 'domain' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($old) as $k) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    $dbPass = (string) ($_POST['db_password'] ?? '');
    $adminPass = (string) ($_POST['admin_password'] ?? '');
    $domain = strtolower(preg_replace('#^https?://#', '', $old['domain']));
    $domain = rtrim(explode('/', $domain)[0], '.');
    // Strip billing./portal. prefix if the user typed a subdomain.
    $domain = preg_replace('/^(billing|portal)\./', '', $domain);

    if ($old['db_name'] === '' || $old['db_user'] === '') {
        $errors[] = 'Database name and username are required.';
    }
    if ($old['admin_name'] === '' || ! filter_var($old['admin_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid admin name and email are required.';
    }
    if (strlen($adminPass) < 8) {
        $errors[] = 'Admin password must be at least 8 characters.';
    }
    if (! preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/', $domain)) {
        $errors[] = 'Enter a valid base domain, e.g. example.com';
    }

    if (! $errors) {
        try {
            $pdo = new PDO(
                'mysql:host=localhost;port=3306;dbname='.$old['db_name'].';charset=utf8mb4',
                $old['db_user'],
                $dbPass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
            );
            $pdo = null;
        } catch (Throwable $ex) {
            $errors[] = 'Database connection failed. Check database name, username and password.';
        }
    }

    if (! $errors && ! is_file($basePath.'/vendor/autoload.php')) {
        $errors[] = 'vendor/ folder is missing. Upload the full package (including vendor) first.';
    }

    if (! $errors) {
        try {
            $appKey = 'base64:'.base64_encode(random_bytes(32));
            $smsToken = bin2hex(random_bytes(32));
            $env = implode("\n", [
                'APP_NAME="Leon Telecom"',
                'APP_ENV=production',
                'APP_KEY='.$appKey,
                'APP_DEBUG=false',
                'APP_URL=https://'.$domain,
                'APP_TIMEZONE=Asia/Dhaka',
                'APP_LOCALE=en',
                'APP_FALLBACK_LOCALE=en',
                'LOG_CHANNEL=stack',
                'LOG_STACK=single',
                'LOG_LEVEL=error',
                'DB_CONNECTION=mysql',
                'DB_HOST=localhost',
                'DB_PORT=3306',
                'DB_DATABASE='.$old['db_name'],
                'DB_USERNAME='.$old['db_user'],
                'DB_PASSWORD="'.str_replace(['\\', '"'], ['\\\\', '\\"'], $dbPass).'"',
                'SESSION_DRIVER=database',
                'SESSION_LIFETIME=120',
                'SESSION_DOMAIN=',
                'QUEUE_CONNECTION=database',
                'CACHE_STORE=file',
                'MFS_SMS_TOKEN='.$smsToken,
                '',
            ]);
            if (file_put_contents($envFile, $env, LOCK_EX) === false) {
                throw new RuntimeException('Could not write .env (check folder permissions).');
            }

            // Bootstrap Laravel with the new .env and install.
            require $basePath.'/vendor/autoload.php';
            $app = require $basePath.'/bootstrap/app.php';
            $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
            $kernel->bootstrap();

            Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);

            // Create the Super Admin account entered in the installer.
            $user = App\Models\User::updateOrCreate(
                ['email' => $old['admin_email']],
                ['name' => $old['admin_name'],
                 'password' => Illuminate\Support\Facades\Hash::make($adminPass),
                 'email_verified_at' => now()]
            );
            if (! $user->hasRole('Super Admin')) {
                $user->assignRole('Super Admin');
            }
            if (! $user->ownedTeams()->exists()) {
                $user->ownedTeams()->save(App\Models\Team::forceCreate([
                    'user_id' => $user->id,
                    'name' => $old['admin_name']."'s Team",
                    'personal_team' => true,
                ]));
            }

            // Per-hosting secret license key (stored on this hosting only).
            if (! is_file($licenseFile)) {
                file_put_contents($licenseFile, bin2hex(random_bytes(32))."\n", LOCK_EX);
                @chmod($licenseFile, 0600);
            }
            file_put_contents($lockFile, json_encode([
                'installed_at' => date('c'),
                'domain' => $domain,
            ], JSON_PRETTY_PRINT)."\n", LOCK_EX);

            Illuminate\Support\Facades\Artisan::call('storage:link');
            Illuminate\Support\Facades\Artisan::call('config:clear');
            Illuminate\Support\Facades\Artisan::call('view:clear');

            page('Installed', '<h1>Installation complete</h1>'
                .'<p class="ok">My ISP Billing is installed for <b>'.e($domain).'</b>.</p>'
                .'<p>Admin panel: <a style="color:#4ade80" href="https://billing.'.e($domain).'/login">'
                .'https://billing.'.e($domain).'/login</a><br>'
                .'Customer portal: <a style="color:#4ade80" href="https://portal.'.e($domain).'/login">'
                .'https://portal.'.e($domain).'/login</a></p>'
                .'<p><small>Make sure the billing and portal subdomains point to this '
                .'app\'s public/ folder, and add the scheduler cron from '
                .'Main Site Setup → Cron Setup.</small></p>');
            exit;
        } catch (Throwable $ex) {
            $errors[] = 'Installation failed: '.$ex->getMessage();
        }
    }
}

$errHtml = $errors ? '<div class="err">'.implode('<br>', array_map('e', $errors)).'</div>' : '';
page('Install', '<h1>Install My ISP Billing</h1>'.$errHtml
    .'<form method="post">'
    .'<label>Base domain (e.g. example.com)</label>'
    .'<input name="domain" required value="'.e($old['domain']).'" placeholder="example.com">'
    .'<label>Database name</label><input name="db_name" required value="'.e($old['db_name']).'">'
    .'<label>Database username</label><input name="db_user" required value="'.e($old['db_user']).'">'
    .'<label>Database password</label><input name="db_password" type="password">'
    .'<label>Admin name</label><input name="admin_name" required value="'.e($old['admin_name']).'">'
    .'<label>Admin email</label><input name="admin_email" type="email" required value="'.e($old['admin_email']).'">'
    .'<label>Admin password (min 8 characters)</label>'
    .'<input name="admin_password" type="password" required minlength="8">'
    .'<button type="submit">Install</button></form>');

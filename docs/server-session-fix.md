# Fix sessions on new server (run from project root)

On the **new server**, run these from the **Laravel project root** (not from `~`).

## 1. Go to project root

```bash
cd /srv/webapps/hrm/citilight/public_html/app/test_hrm
```

## 2. Create session directory if missing

```bash
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache
```

## 3. Set ownership (web server user)

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

## 4. Verify

```bash
ls -la storage/framework/sessions
# Should show www-data and be writable
```

Then try logging in again. If session path was the issue, login should persist after this.

# Starting afresh: Top Weddings Africa on topweddings.africa

Use this when the old site's files are gone and you want to install from scratch. It takes about ten minutes.

**You need:** the zip `wwm-platform.zip`, and your Namecheap cPanel login.

## 1. Make a database

cPanel → **MySQL® Databases**

1. **Create New Database**. Call it `twa`. cPanel saves it as `yourcpuser_twa`.
2. **Add New User**. Choose a strong password and keep it.
3. **Add User To Database** → tick **ALL PRIVILEGES** → Make Changes.

Write down the three full names exactly as cPanel shows them (database, user, password).

If the old database is still there, you have two choices: make a new one as above (cleanest), or reuse the old one and tick **Erase everything in this database first** in step 3. That box deletes every table in it for good.

## 2. Upload the files

1. cPanel → **Domains**. Find topweddings.africa and read its **Document Root**. It is `public_html` if this is your main domain. For an addon domain it is its own folder.
2. cPanel → **File Manager** → open that folder. It should be empty. If anything old is left, delete it. Tick **Settings → Show Hidden Files** first so you can see `.htaccess` files.
3. **Upload** `wwm-platform.zip` → right-click it → **Extract** → delete the zip.

You should now see `install.php`, `app`, `config`, `db`, `public`, `storage` and a `.htaccess` file directly in that folder (not inside another folder).

## 3. Run the installer

Open **https://topweddings.africa/install.php** (use `http://` if the padlock is not on yet).

Fill in:

- **Database name, user, password:** the three from step 1. Host stays `localhost`.
- **Site address:** `https://topweddings.africa` (no slash at the end).
- **Erase everything in this database first:** leave it off for a new database. Tick it only when reusing an old one.
- **Your name, email and password** (10 or more characters). This becomes the owner account.
- **Add demo content:** tick it to see the site full of sample weddings. You can remove it later with one button.

Press **Install**. When it says **Done**, go straight to the next step.

## 4. Delete install.php

File Manager → right-click `install.php` → Delete. Do this immediately.

## 5. Turn on HTTPS

cPanel → **SSL/TLS Status** → tick topweddings.africa → **Run AutoSSL**. Then open `config/config.php` in File Manager and check that `'url'` starts with `https://`.

## 6. Make the site email work

cPanel → **Email Accounts** → create `noreply@topweddings.africa`. The installer sets this as the sender. Without a real mailbox, password-reset and approval emails land in spam.

## 7. Add the background job

cPanel → **Cron Jobs** → every five minutes:

```
/usr/local/bin/php /home/YOURCPUSER/public_html/cron.php
```

Change `public_html` if the site is in another folder. It sends livestream reminders and guest photos on time.

## 8. Sign in and set up

Go to **https://topweddings.africa/sign-in** with the owner email and password from step 3. Then, in **HQ → Settings**:

- Check the plan prices and the add-on prices.
- Add your Bachs keys for gifts and spraying.
- If you ticked demo content, press **Remove all demo content** before you launch.
- Press **Clear the page cache** whenever you change something and a visitor still sees the old version.

## If something goes wrong

- **"Could not connect to the database":** all three names need the full cPanel prefix, for example `cpuser_twa`. Check the user is added to the database with ALL PRIVILEGES.
- **"This database already has tables":** use a new empty database, or tick the Erase box.
- **500 error or a blank page:** open `config/config.php`, set `'debug' => true`, reload to read the message, then set it back to `false`.
- **Every page is a 404 except the homepage:** the `.htaccess` file did not extract. Turn on Show Hidden Files and check it is in the folder.
- **Page looks like plain text:** the `public/assets` folder did not extract. Upload the zip again.
- **Installer says it is already installed:** a `config/config.php` is still in the folder. Delete that one file and reload.

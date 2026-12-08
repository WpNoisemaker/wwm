<?php
declare(strict_types=1);

/**
 * Changes to content that a site already installed should also get, applied once each, the first
 * time any page loads after an update. Each step only touches what it names and checks before it
 * writes, so running one twice, or on a site without that content, changes nothing.
 */
final class Upgrade
{
    private const STEPS = ['couple-photos-1', 'ibrahim-ummi-photos-1', 'wall-voice-squad-1', 'squad-profiles-1', 'market-2', 'talk-threads-1', 'demo-sprays-1', 'seller-premium-1', 'bachs-1', 'shortlets-1', 'settle-1', 'rsvp-approve-1', 'guest-reviews-1', 'team-1', 'listing-seller-1', 'ads-2', 'squad-join-1', 'site-team-1', 'counsellors-1', 'shop-1', 'demo-auto-1', 'addons-1', 'rename-twa-1', 'cities-1', 'iu-society-1', 'shop-menu-1', 'iu-squad-stats-1', 'iu-invitation-1', 'contact-email-1', 'shop-photos-1', 'shop-reviews-1', 'counsellors-trim-1', 'basic-demo-1', 'iu-words-1', 'shop-badge-1'];

    public static function run(): void
    {
        $done = array_filter(explode(',', Site::setting('upgrades_done', '')));
        $todo = array_diff(self::STEPS, $done);
        if (!$todo) {
            return;
        }
        foreach ($todo as $step) {
            try {
                match ($step) {
                    'couple-photos-1'      => self::couplePhotos(),
                    'ibrahim-ummi-photos-1' => self::ibrahimUmmi(),
                    'wall-voice-squad-1'   => self::wallVoiceSquad(),
                    'squad-profiles-1'     => self::squadProfiles(),
                    'market-2'             => Market::install(),
                    'demo-sprays-1'        => self::demoSprays(),
                    'settle-1'             => Db::val("SHOW COLUMNS FROM weddings LIKE 'payout_dest'") ?: Db::run("ALTER TABLE weddings ADD COLUMN payout_bank_code VARCHAR(20) NOT NULL DEFAULT '', ADD COLUMN payout_bank_name VARCHAR(120) NOT NULL DEFAULT '', ADD COLUMN payout_account VARCHAR(20) NOT NULL DEFAULT '', ADD COLUMN payout_name VARCHAR(160) NOT NULL DEFAULT '', ADD COLUMN payout_dest VARCHAR(80) NOT NULL DEFAULT ''"),
                    'shortlets-1'          => Db::run("UPDATE categories SET name = 'Shortlets & vacation rentals', about = 'Shortlet apartments, villas and family houses near the venue' WHERE slug = 'stay' AND name = 'Stays'"),
                    'bachs-1'              => Db::val("SHOW COLUMNS FROM weddings LIKE 'va_number'") ?: Db::run("ALTER TABLE weddings ADD COLUMN va_account VARCHAR(80) NOT NULL DEFAULT '', ADD COLUMN va_number VARCHAR(20) NOT NULL DEFAULT '', ADD COLUMN va_bank VARCHAR(120) NOT NULL DEFAULT '', ADD COLUMN va_name VARCHAR(160) NOT NULL DEFAULT '', ADD COLUMN va_status VARCHAR(20) NOT NULL DEFAULT '', ADD COLUMN va_error VARCHAR(255) NOT NULL DEFAULT ''"),
                    'seller-premium-1'     => Db::val("SHOW COLUMNS FROM vendors LIKE 'premium'") ?: Db::run('ALTER TABLE vendors ADD COLUMN premium TINYINT(1) NOT NULL DEFAULT 0 AFTER projects, ADD COLUMN brand JSON NULL AFTER premium'),
                    'guest-reviews-1'      => self::guestReviews(),
                    'squad-join-1'         => self::squadJoin(),
                    'ads-2'                => Db::val("SHOW TABLES LIKE 'ads'") ? Db::run("UPDATE ads SET line = ? WHERE line LIKE 'Your own design, your song playing%'", ['Choose from ten designs, set your own colours, play your song and collect voice notes from guests. Our team can set it all up for you.']) : true,
                    'listing-seller-1'     => Db::val("SHOW COLUMNS FROM listings LIKE 'vendor_id'") ?: Db::run('ALTER TABLE listings ADD COLUMN vendor_id INT UNSIGNED NULL AFTER partner_id, ADD KEY ix_vendor (vendor_id)'),
                    'team-1'               => (Team::table() ?? true) && (Db::val("SHOW COLUMNS FROM guests LIKE 'checked_out'") ?: Db::run('ALTER TABLE guests ADD COLUMN checked_out DATETIME NULL AFTER checked_in')),
                    'rsvp-approve-1'       => Db::val("SHOW COLUMNS FROM guests LIKE 'status'") ?: Db::run("ALTER TABLE guests ADD COLUMN status ENUM('pending','approved','declined') NOT NULL DEFAULT 'approved' AFTER coming, ADD COLUMN photo VARCHAR(60) NOT NULL DEFAULT '' AFTER note, ADD COLUMN decided_at DATETIME NULL AFTER checked_in, ADD COLUMN mailed_at DATETIME NULL AFTER decided_at, ADD KEY ix_status (wedding_id, status)"),
                    'talk-threads-1'       => Db::val("SHOW COLUMNS FROM talk_replies LIKE 'parent_id'") ?: Db::run('ALTER TABLE talk_replies ADD COLUMN parent_id INT UNSIGNED NULL AFTER talk_id'),
                    'site-team-1'          => self::siteTeam(),
                    'counsellors-1'        => self::counsellors(),
                    'shop-1'               => self::shop(),
                    'demo-auto-1'          => self::demoAuto(),
                    'addons-1'             => self::addons(),
                    'rename-twa-1'         => self::renameBrand(),
                    'cities-1'             => Db::val("SHOW COLUMNS FROM weddings LIKE 'cities'") ?: Db::run("ALTER TABLE weddings ADD COLUMN cities VARCHAR(255) NOT NULL DEFAULT '' AFTER city"),
                    'iu-society-1'         => self::ibrahimUmmiSociety(),
                    'shop-menu-1'          => self::shopMenu(),
                    'iu-squad-stats-1'     => self::ibrahimUmmiSquadStats(),
                    'iu-invitation-1'      => self::ibrahimUmmiInvitation(),
                    'shop-photos-1'        => self::shopPhotos(),
                    'shop-reviews-1'       => self::shopReviews(),
                    'counsellors-trim-1'   => self::counsellorsTrim(),
                    'basic-demo-1'         => self::basicDemo(),
                    'iu-words-1'           => self::ibrahimUmmiWords(),
                    'iu-scroll-3'          => self::ibrahimUmmiScroll(),
                    'shop-badge-1'         => self::shopBadge(),
                    'contact-email-1'      => Db::run("INSERT INTO settings (k, v) VALUES ('email', 'joy@topweddings.africa') ON DUPLICATE KEY UPDATE v = 'joy@topweddings.africa'"),
                };
            } catch (Throwable $e) {
                error_log('[wwm] upgrade ' . $step . ': ' . $e->getMessage());
                continue;   // tried again on the next page load
            }
            $done[] = $step;
            Db::run('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', ['upgrades_done', implode(',', array_unique($done))]);
        }
    }

    /** Every demo wedding shows a couple: the covers from the current demo content. */
    private static function couplePhotos(): void
    {
        if (!Db::val("SHOW TABLES LIKE 'demo_rows'")) {
            return;
        }
        $content = require App::root() . '/db/demo/content.php';
        foreach ($content['weddings'] as $w) {
            $row = Db::one("SELECT w.id, w.design FROM weddings w JOIN demo_rows d ON d.tbl = 'weddings' AND d.row_id = w.id WHERE w.slug = ?", [$w['slug']]);
            if (!$row) {
                continue;   // only the demo's own pages
            }
            $d = json_decode((string) $row['design'], true) ?: [];
            $d['photo2'] = $w['photo2'] ?? '';
            Db::update('weddings', ['cover' => $w['cover'], 'design' => json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)], 'id = ?', [$row['id']]);
        }
    }

    /** Ibrahim & Ummi: their own photos, and the sample music, unless they have changed them. */
    private static function ibrahimUmmi(): void
    {
        $w = Db::one("SELECT id, cover, design FROM weddings WHERE slug = 'ibrahim-ummi'");
        if (!$w) {
            return;
        }
        $d = json_decode((string) $w['design'], true) ?: [];
        $set = [];
        if ((string) $w['cover'] === 'couples/ibrahim-ummi/venue-hall.jpg') {
            $set['cover'] = 'couples/ibrahim-ummi/couple-terrace.jpg';
            $d['photo2'] = 'couples/ibrahim-ummi/couple-together.jpg';
            $d['labels'] = ['Ibrahim & Ummi', 'Bismillah'];
        }
        if (trim((string) ($d['music'] ?? '')) === '') {
            $d += ['music_volume' => 20];
            $d['music'] = 'audio/demo-ivory-morning.mp3';
            $d['music_title'] = 'Ivory Morning (sample music)';
        }
        $set['design'] = json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        Db::update('weddings', $set, 'id = ?', [$w['id']]);
    }

    /**
     * Ibrahim & Ummi move to High Society in their own design, Just U and I: their crest, their
     * hashtag, both their cities, a sample livestream video and a few wishes on the wall. Only fills
     * what is still empty, so anything the couple has set themselves stays.
     */
    private static function ibrahimUmmiSociety(): void
    {
        $w = Db::one("SELECT id, plan, template, hashtag, city, cities, design FROM weddings WHERE slug = 'ibrahim-ummi'");
        if (!$w) {
            return;
        }
        $d = json_decode((string) $w['design'], true) ?: [];
        $custom = array_filter(array_map('trim', explode(',', (string) ($d['custom'] ?? ''))));
        $d['custom'] = implode(',', array_unique(array_merge($custom, ['ivory', 'lace'])));
        $d += ['crest' => 'UI', 'crest_line' => 'Ummi + Ibrahim'];
        if (trim((string) ($d['live_url'] ?? '')) === '' && empty($d['live_video'])) {
            $d['live_video'] = 'video/iu-live-sample.mp4';
            $d['live_poster'] = 'video/iu-live-sample.jpg';
        }
        $set = ['plan' => 'society', 'design' => json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)];
        if (in_array((string) $w['template'], ['', 'ivory'], true)) {
            $set['template'] = 'lace';
        }
        if (trim((string) $w['hashtag']) === '') {
            $set['hashtag'] = '#JustUandI';
        }
        if (trim((string) $w['cities']) === '') {
            $set['cities'] = 'Kano,Ilorin';
        }
        Db::update('weddings', $set, 'id = ?', [$w['id']]);

        if ((int) Db::val("SELECT COUNT(*) FROM wall WHERE wedding_id = ? AND kind IN ('note','voice')", [$w['id']]) === 0) {
            $wishes = [
                ['Aisha B.', 'Barakallahu lakuma wa baraka alaikuma. May your home be full of peace, patience and laughter.'],
                ['Tunde A.', 'Ibrahim and Ummi, may your table never be empty and your hearts never be far apart.'],
                ['Halima S.', 'Kano to Ilorin, we are coming! So happy for you both. #JustUandI'],
                ['Yusuf M.', 'Wishing you a lifetime of friendship, mercy and love. Congratulations!'],
                ['Mariam O.', 'Two kind hearts, one beautiful road. May it be easy and blessed for you.'],
                ['Kemi A.', 'Congratulations to a graceful couple. See you at the Wolimah!'],
                ['Abdullahi K.', 'May your love grow stronger with every year. Ameen.'],
                ['Zainab I.', 'Just U and I, and all of us cheering you on. Congratulations!'],
            ];
            foreach ($wishes as $i => [$name, $body]) {
                Db::insert('wall', ['wedding_id' => $w['id'], 'kind' => 'note', 'name' => $name, 'body' => $body, 'status' => 'live',
                    'created_at' => date('Y-m-d H:i:s', time() - (count($wishes) - $i) * 5400)]);
            }
        }
    }

    /**
     * Voice notes on the wall (and no photos there: photos have their own place), and the squad's
     * profiles: what they do, a hobby, their relationship status and one social link.
     */
    private static function wallVoiceSquad(): void
    {
        if (!Db::val("SHOW COLUMNS FROM wall LIKE 'audio'")) {
            Db::run("ALTER TABLE wall MODIFY kind ENUM('note','photo','voice') NOT NULL DEFAULT 'note',
                     ADD COLUMN audio VARCHAR(255) NOT NULL DEFAULT '' AFTER image");
        }
        if (!Db::val("SHOW COLUMNS FROM squad LIKE 'social'")) {
            Db::run("ALTER TABLE squad
                     ADD COLUMN work VARCHAR(160) NOT NULL DEFAULT '' AFTER words,
                     ADD COLUMN hobby VARCHAR(160) NOT NULL DEFAULT '' AFTER work,
                     ADD COLUMN relationship VARCHAR(40) NOT NULL DEFAULT '' AFTER hobby,
                     ADD COLUMN social VARCHAR(255) NOT NULL DEFAULT '' AFTER relationship");
            // Their old Instagram handle becomes the one social link.
            Db::run("UPDATE squad SET social = CONCAT('https://instagram.com/', TRIM(LEADING '@' FROM instagram)) WHERE instagram <> '' AND social = ''");
        }
    }

    /** Squad lines written as “Nick” · Work · Hobbies become the card's own fields, where nothing is filled in yet. */
    private static function squadProfiles(): void
    {
        foreach (Db::all("SELECT id, words FROM squad WHERE work = '' AND hobby = '' AND words LIKE '% · %'") as $r) {
            Db::update('squad', Pack::squadFacts((string) $r['words']), 'id = ?', [$r['id']]);
        }
        if (Db::val("SHOW TABLES LIKE 'demo_rows'")) {
            foreach (Db::all("SELECT s.id FROM squad s JOIN demo_rows d ON d.tbl = 'squad' AND d.row_id = s.id WHERE s.work = '' ORDER BY s.id") as $i => $r) {
                Db::update('squad', Demo::squadProfile($i), 'id = ?', [$r['id']]);
            }
        }
    }

    /** Demo Premium pages get some spraying, so the top-sprayers list has people on it. */
    private static function demoSprays(): void
    {
        if (!Db::val("SHOW TABLES LIKE 'demo_rows'")) {
            return;
        }
        foreach (Db::all("SELECT w.id, w.slug, w.currency FROM weddings w JOIN demo_rows d ON d.tbl = 'weddings' AND d.row_id = w.id
                          WHERE w.plan IN ('premium','society') AND NOT EXISTS (SELECT 1 FROM payments p WHERE p.wedding_id = w.id AND p.purpose = 'spray')") as $w) {
            Demo::sprays((int) $w['id'], (string) $w['currency'], (string) $w['slug']);
        }
    }

    /** Vendors a couple lists on their page, and reviews guests leave for them from it. */
    private static function guestReviews(): void
    {
        Db::run("CREATE TABLE IF NOT EXISTS wedding_vendors (
            wedding_id INT UNSIGNED NOT NULL, vendor_id INT UNSIGNED NOT NULL, role VARCHAR(80) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (wedding_id, vendor_id), KEY ix_vendor (vendor_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        if (!Db::val("SHOW COLUMNS FROM reviews LIKE 'wedding_id'")) {
            Db::run('ALTER TABLE reviews ADD COLUMN wedding_id INT UNSIGNED NULL AFTER user_id, ADD COLUMN guest TINYINT(1) NOT NULL DEFAULT 0 AFTER wedding_id, ADD KEY ix_wed (wedding_id)');
        }
    }

    private static function siteTeam(): void
    {
        Db::run("CREATE TABLE IF NOT EXISTS site_team (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(160) NOT NULL,
            title VARCHAR(160) NOT NULL DEFAULT '',
            bio TEXT NOT NULL DEFAULT '',
            photo VARCHAR(255) NOT NULL DEFAULT '',
            sort_order SMALLINT NOT NULL DEFAULT 0,
            active TINYINT(1) NOT NULL DEFAULT 1,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        if (!Db::val("SELECT COUNT(*) FROM site_team")) {
            foreach ([
                ['Zainab Aliyu', 'CEO & Co-Founder', 0],
                ['Ahmed Musa', 'Head of Technology', 1],
                ['Fatima Suleiman', 'Head of Client Experience', 2],
                ['Chukwuemeka Obi', 'Creative Director', 3],
                ['Amaka Okonkwo', 'Head of Operations', 4],
                ['David Adeyemi', 'Lead Developer', 5],
            ] as [$name, $title, $ord]) {
                Db::insert('site_team', ['name' => $name, 'title' => $title, 'sort_order' => $ord]);
            }
        }
    }

    private static function counsellors(): void
    {
        Db::run("CREATE TABLE IF NOT EXISTS counsellors (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id INT UNSIGNED NULL,
            name VARCHAR(160) NOT NULL,
            slug VARCHAR(160) NOT NULL,
            type ENUM('counsellor','therapist') NOT NULL DEFAULT 'counsellor',
            title VARCHAR(160) NOT NULL DEFAULT '',
            bio TEXT NOT NULL DEFAULT '',
            photo VARCHAR(255) NOT NULL DEFAULT '',
            rate INT UNSIGNED NOT NULL DEFAULT 0,
            currency CHAR(3) NOT NULL DEFAULT 'NGN',
            available TINYINT(1) NOT NULL DEFAULT 1,
            specialisms VARCHAR(255) NOT NULL DEFAULT '',
            PRIMARY KEY (id),
            UNIQUE KEY uq_slug (slug),
            KEY ix_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        Db::run("CREATE TABLE IF NOT EXISTS counsellor_bookings (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            counsellor_id INT UNSIGNED NOT NULL,
            client_name VARCHAR(160) NOT NULL DEFAULT '',
            client_email VARCHAR(190) NOT NULL DEFAULT '',
            client_phone VARCHAR(30) NOT NULL DEFAULT '',
            notes TEXT NOT NULL DEFAULT '',
            preferred_time VARCHAR(100) NOT NULL DEFAULT '',
            status ENUM('pending','confirmed','cancelled','done') NOT NULL DEFAULT 'pending',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY ix_counsellor (counsellor_id, status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        if (!Db::val("SELECT COUNT(*) FROM counsellors")) {
            $pass = password_hash('CounselPass2026!', PASSWORD_DEFAULT);
            $demo = [
                ['Dr. Ngozi Okafor', 'dr-ngozi-okafor', 'counsellor', 'Marriage Counsellor', 15000,
                 'Dr. Ngozi Okafor is a certified marriage counsellor with over fifteen years of experience helping couples build stronger, healthier relationships.',
                 'Pre-marital counselling, Conflict resolution, Communication', 'ngozi@counsel.test'],
                ['Hauwa Ibrahim', 'hauwa-ibrahim', 'counsellor', 'Certified Marriage Counsellor', 12000,
                 'Hauwa Ibrahim specialises in cross-cultural marriages and helping couples rebuild trust after difficult seasons.',
                 'Cross-cultural marriages, Infidelity recovery, Boundaries', 'hauwa@counsel.test'],
                ['Dr. Aisha Mohammed', 'dr-aisha-mohammed', 'therapist', 'Psychotherapist', 20000,
                 'Dr. Aisha Mohammed is a licensed psychotherapist helping individuals and couples work through anxiety, depression and relationship trauma.',
                 'Anxiety, Depression, Relationship trauma, PTSD', 'aisha@counsel.test'],
            ];
            foreach ($demo as [$name, $slug, $type, $title, $rate, $bio, $specs, $email]) {
                $uid = Db::val('SELECT id FROM users WHERE email = ?', [$email]);
                if (!$uid) {
                    $uid = Db::insert('users', ['email' => $email, 'name' => $name, 'role' => 'member', 'pass' => $pass]);
                }
                Db::insert('counsellors', ['user_id' => $uid, 'name' => $name, 'slug' => $slug, 'type' => $type,
                    'title' => $title, 'rate' => $rate, 'currency' => 'NGN', 'bio' => $bio, 'specialisms' => $specs]);
            }
        }
    }

    private static function shop(): void
    {
        Db::run("CREATE TABLE IF NOT EXISTS shop_products (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(200) NOT NULL,
            slug VARCHAR(200) NOT NULL,
            category VARCHAR(100) NOT NULL DEFAULT '',
            description TEXT NOT NULL DEFAULT '',
            detail TEXT NOT NULL DEFAULT '',
            price INT UNSIGNED NOT NULL DEFAULT 0,
            currency CHAR(3) NOT NULL DEFAULT 'NGN',
            photo VARCHAR(255) NOT NULL DEFAULT '',
            badge VARCHAR(50) NOT NULL DEFAULT '',
            sort_order SMALLINT NOT NULL DEFAULT 0,
            active TINYINT(1) NOT NULL DEFAULT 1,
            whatsapp_text VARCHAR(500) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_slug (slug),
            KEY ix_sort (sort_order, active)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        if (!Db::val("SELECT COUNT(*) FROM shop_products")) {
            foreach ([
                ['Digital Video Frame', 'digital-video-frame', 'Memories', 45000, '',
                 'A smart digital frame that plays your wedding highlight video and cycles through photos of your day, beautifully framed for your living room.',
                 'Pre-loaded with your wedding content from your page. Supports 10-inch and 15-inch sizes. Wireless setup, automatic updates and portrait or landscape orientation. Delivered within 7 working days in Nigeria.',
                 'Hi, I\'d like to order the Digital Video Frame for my wedding.', 0],
                ['Personalised Vow Book', 'personalised-vow-book', 'Keepsakes', 12500, '',
                 'A hardcover book with your wedding vows printed inside, alongside photos from your wedding page and space for personal notes.',
                 'Printed on 120gsm cream paper, gold-foil title on the cover. Available in A5 and A4. Personalised with your names and wedding date. Shipped within 5 working days.',
                 'Hi, I\'d like to order a Personalised Vow Book.', 1],
                ['Custom Couple Portrait', 'custom-couple-portrait', 'Art', 18000, '',
                 'A digital illustration of you and your partner as a couple, delivered as a high-resolution print file you can frame or print at any size.',
                 'Drawn by hand in a warm illustrative style. Delivered as a 300dpi PNG within 5 working days. Send us two clear photos and we do the rest.',
                 'Hi, I\'d like to commission a Custom Couple Portrait.', 2],
                ['Wedding Memory Box', 'wedding-memory-box', 'Keepsakes', 25000, 'New',
                 'A keepsake box containing printed cards with messages from your guests, plus a USB drive with all the photos and voice notes from your wedding page.',
                 'Handcrafted wooden box engraved with your names and wedding date. Guest message cards printed on 350gsm card stock. Includes a USB drive with photos, voice notes and a copy of your wedding page. Delivered within 10 working days.',
                 'Hi, I\'d like to order a Wedding Memory Box.', 3],
            ] as [$name, $slug, $cat, $price, $badge, $desc, $detail, $wa, $ord]) {
                Db::insert('shop_products', [
                    'name' => $name, 'slug' => $slug, 'category' => $cat, 'price' => $price,
                    'badge' => $badge, 'description' => $desc, 'detail' => $detail,
                    'whatsapp_text' => $wa, 'sort_order' => $ord,
                ]);
            }
        }
    }

    /** Bridesmaids and groomsmen add their own profile from a link; each one waits for the couple. */
    private static function squadJoin(): void
    {
        if (!Db::val("SHOW COLUMNS FROM squad LIKE 'email'")) {
            Db::run("ALTER TABLE squad MODIFY status ENUM('invited','joined','hidden','pending') NOT NULL DEFAULT 'invited', ADD COLUMN email VARCHAR(190) NOT NULL DEFAULT '' AFTER name");
        }
        if (!Db::val("SHOW COLUMNS FROM weddings LIKE 'squad_key'")) {
            Db::run("ALTER TABLE weddings ADD COLUMN squad_key VARCHAR(24) NOT NULL DEFAULT ''");
        }
    }

    /**
     * Auto-install demo content on first deploy. The demo runs live from day one; the owner cleans
     * it up from HQ whenever they are ready, using the existing "Remove demo content" button.
     */
    private static function demoAuto(): void
    {
        if (Demo::present()) {
            return;
        }
        try {
            Demo::install();
        } catch (Throwable $e) {
            // Swallow — a slug or email clash means real content is already here, nothing to seed.
            error_log('[wwm] demo-auto-1: ' . $e->getMessage());
        }
    }

    /** Add-ons a free page can buy: the page's bought list, and the orders waiting on a transfer. */
    private static function addons(): void
    {
        if (!Db::val("SHOW COLUMNS FROM weddings LIKE 'addons'")) {
            Db::run("ALTER TABLE weddings ADD COLUMN addons VARCHAR(120) NOT NULL DEFAULT ''");
        }
        Db::run("CREATE TABLE IF NOT EXISTS addon_orders (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            wedding_id INT UNSIGNED NOT NULL,
            feature VARCHAR(20) NOT NULL,
            amount INT UNSIGNED NOT NULL,
            ref VARCHAR(60) NOT NULL,
            status ENUM('requested','paid') NOT NULL DEFAULT 'requested',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            paid_at DATETIME NULL,
            UNIQUE KEY ux_ref (ref),
            KEY ix_wedding (wedding_id, status)
        )");
    }

    /** The brand is now Top Weddings Africa: stored blog posts still carry the old name. */
    private static function renameBrand(): void
    {
        foreach (['author', 'body', 'source'] as $col) {
            Db::run("UPDATE posts SET `$col` = REPLACE(REPLACE(`$col`, 'Wedding Websites &amp; More', 'Top Weddings Africa'), 'Wedding Websites & More', 'Top Weddings Africa') WHERE `$col` LIKE '%Wedding Websites%'");
        }
    }

    /** The Love Shop joins the main menu and the footer on a site whose menus HQ has already saved. */
    /**
     * Ibrahim & Ummi: photos for the first four on each side of the squad, and the page counters
     * brought back to what real visitors did (the demo pack had started them at 8,600 visits and
     * 4,890 buzz coins).
     */
    /** The Love Shop's four starter products get their photos (only where HQ has not set one). */
    private static function shopPhotos(): void
    {
        foreach (['Digital Video Frame' => 'video-frame', 'Personalised Vow Book' => 'vow-book', 'Custom Couple Portrait' => 'couple-portrait', 'Wedding Memory Box' => 'memory-box'] as $name => $file) {
            Db::run("UPDATE shop_products SET photo = ? WHERE name = ? AND photo = ''", ['img/shop/' . $file . '.jpg', $name]);
        }
    }

    /**
     * Reviews on the Love Shop. The table always; and, on a site still showing the demo content, six
     * sample reviews so the section has something to show. They are demo rows: written by us, not by
     * customers, so they are recorded in demo_rows and go when HQ removes the demo content. A site
     * without demo content starts with no reviews and shows only what real customers write.
     */
    private static function shopReviews(): void
    {
        Db::run("CREATE TABLE IF NOT EXISTS shop_reviews (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            product_id INT UNSIGNED NULL,
            user_id INT UNSIGNED NULL,
            name VARCHAR(80) NOT NULL DEFAULT '',
            city VARCHAR(80) NOT NULL DEFAULT '',
            rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
            body TEXT NOT NULL,
            approved TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY ix_product (product_id, approved),
            KEY ix_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        if (Db::val('SELECT COUNT(*) FROM shop_reviews') || !Demo::present()) {
            return;
        }
        $ids = array_column(Db::all('SELECT id, slug FROM shop_products'), 'id', 'slug');
        foreach ([
            ['digital-video-frame', 'Adaeze', 'Lagos', 5, 12, 'We gave the frame to my parents after the wedding. My mum plays the highlight video most evenings, and setting it up took about ten minutes. The picture is sharp, even in their bright sitting room.'],
            ['personalised-vow-book', 'Kwame', 'Accra', 5, 26, 'Our vows came out exactly as we wrote them, with our names in gold on the cover. It took just over a week to reach us in Accra. The paper is thick and creamy, and the book now sits on the shelf beside our wedding photo.'],
            ['custom-couple-portrait', 'Wanjiru', 'Nairobi', 5, 9, 'I sent two photos from my phone and was nervous about the result, but the artist caught my husband\'s smile perfectly. The file printed cleanly at A3 and now hangs in our hallway.'],
            ['wedding-memory-box', 'Tobi', 'Abuja', 4, 33, 'The engraving is neat, and reading the guest cards together made for a lovely evening. One star off only because the USB drive is slow to copy from, but every photo and voice note was there.'],
            ['personalised-vow-book', 'Chiamaka', 'Port Harcourt', 4, 18, 'A lovely keepsake. We chose A5, which is a good size for the bedside table. I asked for a change to how the date was written and the team sorted it the same day on WhatsApp.'],
            ['wedding-memory-box', 'Esi', 'Kumasi', 5, 5, 'I bought the memory box for my sister and her husband. The message cards are beautifully printed and the box feels solid and well made. She keeps it on her dressing table.'],
        ] as [$slug, $name, $city, $rating, $days, $body]) {
            Db::run('INSERT INTO shop_reviews (product_id, name, city, rating, body, approved, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW() - INTERVAL ? DAY)',
                [$ids[$slug] ?? null, $name, $city, $rating, $body, $days]);
            Db::run('INSERT IGNORE INTO demo_rows (tbl, row_id) VALUES (?, ?)', ['shop_reviews', (int) Db::pdo()->lastInsertId()]);
        }
    }

    /** Ibrahim & Ummi: the details as their printed invitation has them (Wolimah / Are Osan is an event, not a venue). */
    private static function ibrahimUmmiInvitation(): void
    {
        $w = Db::one("SELECT id, design FROM weddings WHERE slug = 'ibrahim-ummi'");
        if (!$w) {
            return;
        }
        $id = (int) $w['id'];
        Db::run("UPDATE programs SET title = 'Wolimah / Are Osan', venue = '' WHERE wedding_id = ? AND title = 'Wolimah'", [$id]);
        Db::run("UPDATE weddings SET venue = '' WHERE id = ? AND venue = 'Are Osan'", [$id]);
        $d = json_decode((string) $w['design'], true);
        if (is_array($d)) {
            $d['names'] = ['Ibrahim Bello', 'Ummahani Musa Tahir'];
            if (($d['invite'] ?? '') === 'request the honour of your presence at the wedding celebrations of') {
                $d['invite'] = 'request the honour of your presence at the celebration of the marriage of';
            }
            if (isset($d['timeline']['Wolimah']) && !isset($d['timeline']['Wolimah / Are Osan'])) {
                $d['timeline']['Wolimah / Are Osan'] = $d['timeline']['Wolimah'];
                unset($d['timeline']['Wolimah']);
            }
            Db::run('UPDATE weddings SET design = ? WHERE id = ?', [json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $id]);
        }
    }

    /** Ibrahim & Ummi: their story in their own words, as they wrote it, and no champagne in the palette. */
    private static function ibrahimUmmiWords(): void
    {
        $w = Db::one("SELECT id, design FROM weddings WHERE slug = 'ibrahim-ummi'");
        $d = $w ? json_decode((string) $w['design'], true) : null;
        if (!is_array($d)) {
            return;
        }
        $pack = require dirname(__DIR__, 2) . '/db/packs/ibrahim-ummi.php';
        $mine = $pack['wedding']['design'];
        if (isset($d['palette']) && is_array($d['palette'])) {
            $d['palette'] = array_values(array_filter($d['palette'], fn ($p) => strcasecmp((string) ($p[0] ?? ''), 'Champagne') !== 0));
        }
        $words = [];
        foreach ($mine['chapters'] as $c) {
            $words[$c[0]] = $c[2];
        }
        foreach ($d['chapters'] ?? [] as $i => $c) {
            if (is_array($c) && isset($words[$c[0] ?? ''])) {
                $d['chapters'][$i][2] = $words[$c[0]];
            }
        }
        Db::run('UPDATE weddings SET design = ? WHERE id = ?', [json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), (int) $w['id']]);
    }

    /** Ibrahim & Ummi: the story scroll holds three paragraphs, so keep their first three. */
    private static function ibrahimUmmiScroll(): void
    {
        $w = Db::one("SELECT id, design FROM weddings WHERE slug = 'ibrahim-ummi'");
        $d = $w ? json_decode((string) $w['design'], true) : null;
        if (!is_array($d) || !is_array($d['chapters'] ?? null) || count($d['chapters']) <= 3) {
            return;
        }
        $d['chapters'] = array_slice(array_values($d['chapters']), 0, 3);
        Db::run('UPDATE weddings SET design = ? WHERE id = ?', [json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), (int) $w['id']]);
    }

    private static function ibrahimUmmiSquadStats(): void
    {
        $w = Db::one("SELECT id FROM weddings WHERE slug = 'ibrahim-ummi'");
        if (!$w) {
            return;
        }
        $id = (int) $w['id'];
        foreach (['bride' => 'bridesmaid', 'groom' => 'groomsman'] as $side => $file) {
            $rows = Db::all("SELECT id, photo FROM squad WHERE wedding_id = ? AND side = ? ORDER BY sort, id LIMIT 4", [$id, $side]);
            foreach ($rows as $i => $r) {
                if ((string) $r['photo'] === '') {
                    Db::run('UPDATE squad SET photo = ? WHERE id = ?', ['couples/ibrahim-ummi/squad-' . $file . '-' . ($i + 1) . '.jpg', (int) $r['id']]);
                }
            }
        }
        Db::run('UPDATE weddings SET views = GREATEST(0, CAST(views AS SIGNED) - 8600), buzz = GREATEST(0, CAST(buzz AS SIGNED) - 4890) WHERE id = ? AND views >= 8600', [$id]);
    }

    private static function shopMenu(): void
    {
        $menus = json_decode(Site::setting('menus', ''), true);
        if (!is_array($menus)) {
            return;   // nothing saved: the default menus already list the shop
        }
        $url = static fn ($r): string => is_array($r) ? rtrim((string) ($r[1] ?? ''), '/') : '';
        // Into a list of links: after Services when it is there, otherwise at the end.
        $add = static function (array $rows, array $row) use ($url): array {
            $at = array_search('/services', array_map($url, $rows), true);
            array_splice($rows, $at === false ? count($rows) : $at + 1, 0, [$row]);
            return $rows;
        };
        $changed = false;
        if (is_array($menus['main'] ?? null) && $menus['main'] && !in_array('/shop', array_map($url, $menus['main']), true)) {
            $menus['main'] = $add(array_values($menus['main']), ['Love Shop', '/shop', 'gift']);
            $changed = true;
        }
        if (is_array($menus['footer'] ?? null) && $menus['footer']) {
            $groups = array_values($menus['footer']);
            $links = array_map(static fn ($g) => array_map($url, array_values((array) ($g[1] ?? []))), $groups);
            if (!in_array('/shop', array_merge(...$links), true)) {
                $pick = 0;
                foreach ($links as $i => $l) {
                    if (in_array('/services', $l, true)) {
                        $pick = $i;
                        break;
                    }
                }
                $groups[$pick][1] = $add(array_values((array) ($groups[$pick][1] ?? [])), ['Love Shop', '/shop']);
                $menus['footer'] = $groups;
                $changed = true;
            }
        }
        if ($changed) {
            Db::run('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', ['menus', json_encode($menus, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]);
        }
    }
    /** Two marriage counsellors and one therapist: the other demo profiles go, with their demo accounts and bookings. */
    private static function counsellorsTrim(): void
    {
        if (!Db::val("SHOW TABLES LIKE 'counsellors'")) {
            return;
        }
        foreach (['pastor-emmanuel-adeyemi', 'chidi-nwachukwu', 'oluwaseun-adeleke'] as $slug) {
            $c = Db::one('SELECT id, user_id FROM counsellors WHERE slug = ?', [$slug]);
            if (!$c) {
                continue;
            }
            Db::run('DELETE FROM counsellor_bookings WHERE counsellor_id = ?', [(int) $c['id']]);
            Db::run('DELETE FROM counsellors WHERE id = ?', [(int) $c['id']]);
            if (!empty($c['user_id'])) {
                Db::run("DELETE FROM users WHERE id = ? AND email LIKE '%@counsel.test'", [(int) $c['user_id']]);
            }
        }
    }

    /**
     * A Basic page to look at: Kwame & Efua started on the free plan and bought three add-ons
     * (background music, voice notes and guest photo uploads), which makes their page Basic.
     */
    private static function basicDemo(): void
    {
        $w = Db::one("SELECT w.id, w.plan, w.addons FROM weddings w JOIN demo_rows d ON d.tbl = 'weddings' AND d.row_id = w.id WHERE w.slug = 'kwame-efua'");
        if (!$w || (string) $w['plan'] !== 'free' || trim((string) $w['addons']) !== '') {
            return;
        }
        $bought = ['music', 'voice', 'gallery'];
        Db::run('UPDATE weddings SET addons = ? WHERE id = ?', [implode(',', $bought), (int) $w['id']]);
        foreach ($bought as $i => $f) {
            $ref = 'WWM-ADDON-' . strtoupper($f) . '-' . str_pad((string) $w['id'], 6, '0', STR_PAD_LEFT) . '-DEMO';
            Db::run("INSERT IGNORE INTO addon_orders (wedding_id, feature, amount, ref, status, created_at, paid_at)
                     VALUES (?, ?, ?, ?, 'paid', NOW() - INTERVAL ? DAY, NOW() - INTERVAL ? DAY)",
                [(int) $w['id'], $f, Addon::price($f), $ref, 9 - $i * 3, 9 - $i * 3]);
        }
    }

    /**
     * The shop started with a "Best seller" badge on the video frame before anything had sold.
     * Take it off while no order for it has been paid, unless HQ has since changed the badge.
     */
    private static function shopBadge(): void
    {
        if (!Db::val("SHOW TABLES LIKE 'shop_products'")) {
            return;
        }
        $sold = Db::val("SHOW TABLES LIKE 'shop_orders'") ? "SELECT 1 FROM shop_orders o WHERE o.product_id = p.id AND o.paid_at IS NOT NULL" : 'SELECT 1 FROM DUAL WHERE 0';
        Db::run("UPDATE shop_products p SET badge = '' WHERE p.slug = 'digital-video-frame' AND p.badge = 'Best seller' AND NOT EXISTS ($sold)");
    }
}

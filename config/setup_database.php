<?php
/**
 * Database Setup and Seeder Script
 * Cloud Closet Rental System
 *
 * This script initializes missing tables (notifications, reviews),
 * verifies table schemas, and populates initial sample data (categories,
 * sample luxury dresses, approved vendors, demo bookings & payments).
 */

require_once __DIR__ . '/database.php';

try {
    echo "Starting Cloud Closet Database Setup...\n";

    // 0. Remove any legacy admin tables
    $pdo->exec("DROP TABLE IF EXISTS `admins`");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `notifications` (
            `notification_id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_type` ENUM('user', 'vendor') NOT NULL,
            `user_id` INT NOT NULL,
            `title` VARCHAR(255) NOT NULL,
            `message` TEXT NOT NULL,
            `type` VARCHAR(50) DEFAULT 'info',
            `is_read` TINYINT(1) DEFAULT 0,
            `link` VARCHAR(255) DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "✔ Notifications table ready.\n";

    // 2. Create Reviews Table if not exists
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `reviews` (
            `review_id` INT AUTO_INCREMENT PRIMARY KEY,
            `rental_id` INT NOT NULL,
            `user_id` INT NOT NULL,
            `dress_id` INT NOT NULL,
            `rating` INT NOT NULL DEFAULT 5,
            `comment` TEXT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "✔ Reviews table ready.\n";

    // 3. Seed Categories if empty
    $catCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($catCount == 0) {
        $categories = [
            ['NEPALI TRADITIONAL', 'Handcrafted traditional Nepali kurtha suruwal, daura suruwal, and cultural heritage garments.'],
            ['NEWARI COLLECTION', 'Authentic Newari traditional attire including Haku Patasi, Newari Bakhu, and traditional sets.'],
            ['WEDDING & BRIDAL', 'Exquisite bridal sarees, groom Daura Suruwal sets, and luxury wedding lehengas.'],
            ['MEN\'S TRADITIONAL', 'Authentic Nepali Daura Suruwal, Dhaka Topi ensembles, waistcoats, and formal banquet attire.'],
            ['FESTIVE WEAR', 'Vibrant festival outfits, silk sarees, and party kurtha sets for Teej, Dashain, and Tihar.'],
            ['CULTURAL WEAR', 'Traditional ethnic garments including Gunyo Cholo, Himalayan Bakhu, and handwoven cultural sets.']
        ];
        $catStmt = $pdo->prepare("INSERT INTO categories (category_name, description) VALUES (?, ?)");
        foreach ($categories as $cat) {
            $catStmt->execute($cat);
        }
        echo "✔ Seeded " . count($categories) . " luxury categories.\n";
    }

    // 4. Update vendor 1 to 'approved' so we have active vendor items
    $pdo->exec("UPDATE vendors SET status = 'approved' WHERE vendor_id = 1");
    echo "✔ Verified approved vendor exists.\n";

    // 5. Seed sample dresses if empty
    $dressCount = $pdo->query("SELECT COUNT(*) FROM dresses")->fetchColumn();
    if ($dressCount == 0) {
        // Fetch category IDs
        $cats = $pdo->query("SELECT category_id, category_name FROM categories")->fetchAll(PDO::FETCH_KEY_PAIR);
        $catMap = array_flip($cats);

        $sampleDresses = [
            [
                'vendor_id' => 1,
                'category_id' => $catMap['NEPALI TRADITIONAL'] ?? 1,
                'dress_name' => 'Elegant Nepali Kurtha Suruwal',
                'description' => 'Handcrafted teal and gold Nepali kurtha suruwal with intricate zari thread embroidery, matching tailored trousers, and sheer chiffon dupatta.',
                'size' => 'M',
                'color' => 'Teal & Gold',
                'rental_price' => 2500.00,
                'security_deposit' => 1000.00,
                'image' => 'assets/images/nepali_kurtha_suruwal.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['NEWARI COLLECTION'] ?? 2,
                'dress_name' => 'Traditional Newari Haku Patasi',
                'description' => 'Authentic Newari Haku Patasi handwoven black cotton saree with rich red border, vibrant red blouse, and traditional white patuka waist wrap.',
                'size' => 'Free Size',
                'color' => 'Black & Red',
                'rental_price' => 4500.00,
                'security_deposit' => 2000.00,
                'image' => 'assets/images/newari_haku_patasi.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['NEWARI COLLECTION'] ?? 2,
                'dress_name' => 'Traditional Newari Bakhu',
                'description' => 'Luxurious traditional Himalayan and Newari Bakhu wrap-around silk brocade gown with long-sleeved silk blouse and striped apron.',
                'size' => 'M',
                'color' => 'Royal Blue & Gold',
                'rental_price' => 5500.00,
                'security_deposit' => 2500.00,
                'image' => 'assets/images/traditional_bakhu_dress.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['NEPALI TRADITIONAL'] ?? 1,
                'dress_name' => 'Traditional Nepali Saree',
                'description' => 'Traditional pure silk emerald green Nepali saree with rich woven gold zari border and pallu, paired with matching designer blouse.',
                'size' => 'Free Size',
                'color' => 'Emerald Green & Gold',
                'rental_price' => 3500.00,
                'security_deposit' => 1500.00,
                'image' => 'assets/images/nepali_silk_saree.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['WEDDING & BRIDAL'] ?? 3,
                'dress_name' => 'Classic Red Bridal Saree',
                'description' => 'Majestic crimson red Nepali bridal silk saree heavily embroidered with golden zari, stone embellishments, and matching bridal veil.',
                'size' => 'Free Size',
                'color' => 'Crimson Red',
                'rental_price' => 6500.00,
                'security_deposit' => 3000.00,
                'image' => 'assets/images/red_bridal_saree.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['WEDDING & BRIDAL'] ?? 3,
                'dress_name' => 'Nepali Wedding Lehenga',
                'description' => 'Opulent bridal wedding lehenga choli handcrafted with velvet and zardozi embroidery, flared skirt, and scalloped net dupatta.',
                'size' => 'L',
                'color' => 'Ruby Red & Maroon',
                'rental_price' => 5500.00,
                'security_deposit' => 2500.00,
                'image' => 'assets/images/nepali_wedding_lehenga.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['CULTURAL WEAR'] ?? 6,
                'dress_name' => 'Gunyo Cholo',
                'description' => 'Authentic Nepali Gunyo Cholo ceremony outfit featuring handwoven Palpali Dhaka blouse, pleated printed skirt, and cotton patuka.',
                'size' => 'S',
                'color' => 'Red & Yellow Dhaka',
                'rental_price' => 3500.00,
                'security_deposit' => 1500.00,
                'image' => 'assets/images/traditional_gunyo_cholo.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['FESTIVE WEAR'] ?? 5,
                'dress_name' => 'Traditional Party Kurtha Set',
                'description' => 'Chic festive party kurtha set with delicate embroidery, organza dupatta, and comfortable tailored pants.',
                'size' => 'M',
                'color' => 'Pastel Pink & Silver',
                'rental_price' => 3000.00,
                'security_deposit' => 1200.00,
                'image' => 'assets/images/party_kurtha_set.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['MEN\'S TRADITIONAL'] ?? 4,
                'dress_name' => 'Daura Suruwal',
                'description' => 'Classic Nepali national dress featuring traditional eight-string tied Daura and tapered Suruwal in premium natural cotton.',
                'size' => 'L',
                'color' => 'Off-White Cream',
                'rental_price' => 3500.00,
                'security_deposit' => 1500.00,
                'image' => 'assets/images/classic_daura_suruwal.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['MEN\'S TRADITIONAL'] ?? 4,
                'dress_name' => 'Traditional Nepali Daura Suruwal with Dhaka Topi',
                'description' => 'Tailored Daura Suruwal ensemble paired with an authentic Palpali Dhaka Topi, suitable for formal events and banquets.',
                'size' => 'XL',
                'color' => 'Charcoal Grey & Dhaka',
                'rental_price' => 4000.00,
                'security_deposit' => 1800.00,
                'image' => 'assets/images/daura_suruwal_dhaka_topi.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['NEWARI COLLECTION'] ?? 2,
                'dress_name' => 'Newari Men\'s Traditional Outfit',
                'description' => 'Traditional Newari men\'s cultural outfit including Tapālan tunic, suruwal, red border waist sash, and festive topi.',
                'size' => 'L',
                'color' => 'White & Red Sash',
                'rental_price' => 4500.00,
                'security_deposit' => 2000.00,
                'image' => 'assets/images/newari_mens_traditional.png',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['MEN\'S TRADITIONAL'] ?? 4,
                'dress_name' => 'Daura Suruwal with Waistcoat',
                'description' => 'Modern tailored Nepali Daura Suruwal accompanied by an elegant formal waistcoat (Eastcoat) and classic accents.',
                'size' => 'M',
                'color' => 'Navy Blue & Charcoal',
                'rental_price' => 4500.00,
                'security_deposit' => 2000.00,
                'image' => 'assets/images/daura_suruwal_waistcoat.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['NEPALI TRADITIONAL'] ?? 1,
                'dress_name' => 'Formal Nepali Traditional Outfit',
                'description' => 'Formal Nepali groom and ceremony outfit featuring fine silk Daura Suruwal, embroidered Jawahar coat, and Dhaka accessories.',
                'size' => 'L',
                'color' => 'Maroon & Gold',
                'rental_price' => 5000.00,
                'security_deposit' => 2200.00,
                'image' => 'assets/images/formal_nepali_traditional.jpg',
                'availability' => 'available'
            ],
            [
                'vendor_id' => 1,
                'category_id' => $catMap['CULTURAL WEAR'] ?? 6,
                'dress_name' => 'Traditional Dhaka Topi + Daura Suruwal Set',
                'description' => 'Complete heritage cultural set featuring hand-spun cream Daura Suruwal, Palpali Dhaka waistcoat, and matching Dhaka Topi.',
                'size' => 'M',
                'color' => 'Cream & Palpali Dhaka',
                'rental_price' => 4000.00,
                'security_deposit' => 1800.00,
                'image' => 'assets/images/dhaka_topi_daura_set.jpg',
                'availability' => 'available'
            ]
        ];

        $dressStmt = $pdo->prepare("
            INSERT INTO dresses (vendor_id, category_id, dress_name, description, size, color, rental_price, security_deposit, image, availability) 
            VALUES (:vendor_id, :category_id, :dress_name, :description, :size, :color, :rental_price, :security_deposit, :image, :availability)
        ");

        foreach ($sampleDresses as $d) {
            $dressStmt->execute($d);
        }
        echo "✔ Seeded " . count($sampleDresses) . " luxury sample dresses.\n";
    }

    // 6. Seed sample rentals & payments if empty
    $rentalCount = $pdo->query("SELECT COUNT(*) FROM rentals")->fetchColumn();
    if ($rentalCount == 0) {
        $userId = $pdo->query("SELECT user_id FROM users LIMIT 1")->fetchColumn() ?: 1;
        $dresses = $pdo->query("SELECT dress_id, rental_price, security_deposit FROM dresses LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($dresses)) {
            // Rental 1: Returned
            $d1 = $dresses[0];
            $days1 = 4;
            $rentalAmt1 = $d1['rental_price'];
            $secDep1 = $d1['security_deposit'];
            $total1 = $rentalAmt1 + $secDep1;
            
            $pdo->exec("
                INSERT INTO rentals (user_id, dress_id, rental_start_date, rental_end_date, total_days, rental_amount, security_deposit, total_amount, rental_status, request_date, approved_at, returned_at)
                VALUES ($userId, {$d1['dress_id']}, DATE_SUB(CURRENT_DATE, INTERVAL 15 DAY), DATE_SUB(CURRENT_DATE, INTERVAL 11 DAY), $days1, $rentalAmt1, $secDep1, $total1, 'returned', DATE_SUB(NOW(), INTERVAL 16 DAY), DATE_SUB(NOW(), INTERVAL 15 DAY), DATE_SUB(NOW(), INTERVAL 11 DAY))
            ");
            $rId1 = $pdo->lastInsertId();
            $pdo->exec("
                INSERT INTO payments (rental_id, payment_method, amount, payment_status, transaction_id, payment_date)
                VALUES ($rId1, 'esewa', $total1, 'paid', 'TXN_ESEWA_".rand(100000, 999999)."', DATE_SUB(NOW(), INTERVAL 15 DAY))
            ");

            // Rental 2: Active
            if (isset($dresses[1])) {
                $d2 = $dresses[1];
                $days2 = 4;
                $rentalAmt2 = $d2['rental_price'];
                $secDep2 = $d2['security_deposit'];
                $total2 = $rentalAmt2 + $secDep2;

                $pdo->exec("
                    INSERT INTO rentals (user_id, dress_id, rental_start_date, rental_end_date, total_days, rental_amount, security_deposit, total_amount, rental_status, request_date, approved_at)
                    VALUES ($userId, {$d2['dress_id']}, DATE_SUB(CURRENT_DATE, INTERVAL 1 DAY), DATE_ADD(CURRENT_DATE, INTERVAL 3 DAY), $days2, $rentalAmt2, $secDep2, $total2, 'active', DATE_SUB(NOW(), INTERVAL 3 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY))
                ");
                $rId2 = $pdo->lastInsertId();
                $pdo->exec("
                    INSERT INTO payments (rental_id, payment_method, amount, payment_status, transaction_id, payment_date)
                    VALUES ($rId2, 'esewa', $total2, 'paid', 'TXN_ESEWA_".rand(100000, 999999)."', DATE_SUB(NOW(), INTERVAL 2 DAY))
                ");
            }

            // Rental 3: Approved / Upcoming
            if (isset($dresses[2])) {
                $d3 = $dresses[2];
                $days3 = 4;
                $rentalAmt3 = $d3['rental_price'];
                $secDep3 = $d3['security_deposit'];
                $total3 = $rentalAmt3 + $secDep3;

                $pdo->exec("
                    INSERT INTO rentals (user_id, dress_id, rental_start_date, rental_end_date, total_days, rental_amount, security_deposit, total_amount, rental_status, request_date, approved_at)
                    VALUES ($userId, {$d3['dress_id']}, DATE_ADD(CURRENT_DATE, INTERVAL 5 DAY), DATE_ADD(CURRENT_DATE, INTERVAL 9 DAY), $days3, $rentalAmt3, $secDep3, $total3, 'approved', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW())
                ");
                $rId3 = $pdo->lastInsertId();
                $pdo->exec("
                    INSERT INTO payments (rental_id, payment_method, amount, payment_status, transaction_id, payment_date)
                    VALUES ($rId3, 'cash_on_delivery', $total3, 'pending', 'TXN_COD_".rand(100000, 999999)."', NOW())
                ");
            }

            echo "✔ Seeded sample rentals & transaction payments.\n";
        }
    }

    // 7. Seed Notifications
    $notifCount = $pdo->query("SELECT COUNT(*) FROM notifications")->fetchColumn();
    if ($notifCount == 0) {
        $userId = $pdo->query("SELECT user_id FROM users LIMIT 1")->fetchColumn() ?: 1;
        $vendorId = 1;

        $pdo->exec("
            INSERT INTO notifications (user_type, user_id, title, message, type, is_read, link) VALUES
            ('user', $userId, 'Booking Confirmed!', 'Your booking for Emerald Radiance Gown has been approved by the vendor.', 'success', 0, 'user/bookings.php'),
            ('user', $userId, 'Welcome to Cloud Closet', 'Enjoy 10% off your first sustainable designer dress rental with code SUSTAIN10.', 'info', 0, 'user/dresses.php'),
            ('vendor', $vendorId, 'New Booking Request', 'You have a new pending rental request for Liquid Gold Sequin Maxi.', 'info', 0, 'vendor/bookings.php'),
            ('vendor', $vendorId, 'Vendor Application Approved', 'Welcome to Cloud Closet! Your store account is fully approved.', 'success', 1, 'vendor/dashboard.php')
        ");
        echo "✔ Seeded sample notifications.\n";
    }

    echo "\n=== Cloud Closet Database Setup Successfully Completed! ===\n";

} catch (Exception $e) {
    echo "Setup Error: " . $e->getMessage() . "\n";
}

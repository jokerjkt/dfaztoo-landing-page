<?php
/**
 * D'Faztoo Menu Import Script
 * 
 * This script imports menu items from menu-data.json to WordPress.
 * 
 * Usage:
 * 1. Upload this file to your WordPress root directory
 * 2. Run via WP-CLI: wp eval-file import-menu.php
 * 3. Or access via browser: http://your-site.com/import-menu.php (will run automatically)
 * 
 * @package D_Faztoo
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    require_once('wp-load.php');
}

// Check if running via WP-CLI or browser
if (defined('WP_CLI') && WP_CLI) {
    echo "Importing menu items...\n";
    dfaztoo_import_menu();
} elseif (isset($_GET['import']) && $_GET['import'] == 'true') {
    // Run import
    dfaztoo_import_menu();
    echo "<h1>Menu Import Complete!</h1>";
    echo "<p><a href='" . admin_url('edit.php?post_type=dfaztoo_menu') . "'>View Menu Items</a></p>";
} else {
    // Show import form
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>D'Faztoo Menu Import</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 40px; }
            .button { 
                display: inline-block; 
                padding: 15px 30px; 
                background: #c9a227; 
                color: white; 
                text-decoration: none; 
                border-radius: 5px;
                font-size: 18px;
            }
            .button:hover { background: #a8871c; }
            .info { background: #f5f5f5; padding: 20px; border-radius: 5px; margin-top: 20px; }
        </style>
    </head>
    <body>
        <h1>D'Faztoo Menu Import</h1>
        <p>Click the button below to import menu items from menu-data.json to WordPress.</p>
        <a href="?import=true" class="button">Import Menu Items</a>
        <div class="info">
            <p><strong>Note:</strong> This will create 13 menu items in the "Menu Items" custom post type.</p>
            <p>Make sure you have activated the D'Faztoo theme first.</p>
        </div>
    </body>
    </html>
    <?php
}

function dfaztoo_import_menu() {
    // Menu data
    $menu_data = array(
        array(
            'name' => 'Spaghetti Vongole',
            'price' => '15K',
            'ingredients' => 'Spaghetti, clams, lemon, dry chili, parsley',
            'description' => 'Classic spaghetti with fresh clams (vongole) available in Original (Italian seasoning) or Spicy Blackpepper variants.',
            'weight' => '150 gr / 250 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => 'Best Seller',
            'category' => 'Pasta',
        ),
        array(
            'name' => 'Triple Combo',
            'price' => '18K',
            'ingredients' => 'Macaroni, carbonara sauce, potato wedges, beef sausage, bolognese sauce, mozzarella',
            'description' => 'A combination of carbonara macaroni, crunchy potato wedges, and fried sausage topped with bolognese sauce and melted mozzarella.',
            'weight' => '150 gr / 250 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => 'Must Try',
            'category' => 'Pasta',
        ),
        array(
            'name' => 'Croissant Hotdogs',
            'price' => '20K',
            'ingredients' => 'Danish pastry, beef sausage, bolognese sauce, cheese sauce, mozzarella',
            'description' => 'A croissant pastry filled with bolognese sauce, cheese sauce, and fried sausage topped with melted mozzarella.',
            'weight' => '150 gr / 250 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => 'Must Try',
            'category' => 'Pastry',
        ),
        array(
            'name' => 'Chicken Sausage Black Pepper',
            'price' => '25K',
            'ingredients' => 'Chicken sausage, black pepper sauce, mashed potatoes / wedges / waffles, eggs',
            'description' => 'English Breakfast series featuring chicken sausage with black pepper sauce and potato sides.',
            'weight' => '-',
            'heating' => 'Heat in microwave at 125°C for 5 minutes',
            'tags' => '',
            'category' => 'Pasta',
        ),
        array(
            'name' => 'Spaghetti Brulee',
            'price' => '-',
            'ingredients' => 'Spaghetti, bolognese sauce, bechamel sauce, mozzarella',
            'description' => 'Baked bolognese spaghetti topped with a layer of creamy bechamel sauce and mozzarella.',
            'weight' => '200 gr / 300 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pasta',
        ),
        array(
            'name' => 'Penne Spicy Tuna',
            'price' => '-',
            'ingredients' => 'Penne pasta, canned tuna, tomato sauce, chili oil, cheddar cheese, parsley',
            'description' => 'Sautéed penne pasta with spicy tuna sauce, topped with cheddar cheese and parsley.',
            'weight' => '150 gr / 250 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pasta',
        ),
        array(
            'name' => 'Lasagna Kerang',
            'price' => '-',
            'ingredients' => 'Lasagna pasta, bamboo clams, marinara sauce, bechamel sauce, lemon zest, mozzarella',
            'description' => 'Baked lasagna layered with clam marinara sauce and creamy bechamel, topped with lemon zest and mozzarella.',
            'weight' => '150 gr / 250 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pasta',
        ),
        array(
            'name' => 'Baked Potato Chili n Cheese',
            'price' => '-',
            'ingredients' => 'Mashed potato, beef sausage, bolognese sauce, mozzarella',
            'description' => 'Savory baked mashed potato filled with bolognese sauce and spicy beef sausage, topped with stretchy mozzarella.',
            'weight' => '150 gr / 250 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pasta',
        ),
        array(
            'name' => 'Zuppa Soup Kerang',
            'price' => '-',
            'ingredients' => 'Puff pastry, bamboo clams, button mushrooms, mixed vegetables, milk, cream',
            'description' => 'Creamy clam soup topped with a crunchy puff pastry lid.',
            'weight' => '250 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pastry',
        ),
        array(
            'name' => "Mac N' Cheese",
            'price' => '-',
            'ingredients' => 'Macaroni, cheese sauce, crunchy smoked beef',
            'description' => 'Creamy cheese sauce macaroni topped with crunchy smoked beef bits.',
            'weight' => '200 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pasta',
        ),
        array(
            'name' => 'Bolognese Beef Puff',
            'price' => '-',
            'ingredients' => 'Puff pastry, smoked beef, cornet beef, bolognese sauce',
            'description' => 'Crunchy puff pastry filled with generous amounts of smoked beef and savory bolognese sauce.',
            'weight' => '50 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pastry',
        ),
        array(
            'name' => 'Carbonara Puff',
            'price' => '-',
            'ingredients' => 'Puff pastry, smoked beef, button mushrooms, milk, cheddar cheese, cream',
            'description' => 'Crunchy puff pastry filled with creamy and savory carbonara sauce.',
            'weight' => '50 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pastry',
        ),
        array(
            'name' => 'Croissant Bites Saus Krim Kerang',
            'price' => '-',
            'ingredients' => 'Puff pastry, minced bamboo clams, milk, cream cheese, cheddar cheese, lemon zest',
            'description' => 'Crunchy croissant bites served with a creamy and cheesy clam dipping sauce.',
            'weight' => '50 gr',
            'heating' => 'Heat in microwave at 165°C for 5 minutes',
            'tags' => '',
            'category' => 'Pastry',
        ),
    );
    
    // Create categories first
    $categories = array('Pasta', 'Pastry', 'Lainnya');
    $category_ids = array();
    
    foreach ($categories as $cat_name) {
        $term = term_exists($cat_name, 'menu_category');
        if (!$term) {
            $term = wp_insert_term($cat_name, 'menu_category');
        }
        if (!is_wp_error($term)) {
            $category_ids[$cat_name] = is_array($term) ? $term['term_id'] : $term;
        }
    }
    
    // Import menu items
    $imported = 0;
    $skipped = 0;
    
    foreach ($menu_data as $item) {
        // Check if menu item already exists
        $existing = get_posts(array(
            'post_type' => 'dfaztoo_menu',
            'title' => $item['name'],
            'post_status' => 'publish',
            'numberposts' => 1,
        ));
        
        if (!empty($existing)) {
            echo "Skipped: {$item['name']} (already exists)\n";
            $skipped++;
            continue;
        }
        
        // Create menu item
        $post_id = wp_insert_post(array(
            'post_title' => $item['name'],
            'post_type' => 'dfaztoo_menu',
            'post_status' => 'publish',
            'post_excerpt' => $item['description'],
            'post_content' => $item['description'],
        ));
        
        if (is_wp_error($post_id)) {
            echo "Error creating: {$item['name']} - " . $post_id->get_error_message() . "\n";
            continue;
        }
        
        // Save meta data
        update_post_meta($post_id, '_dfaztoo_price', $item['price']);
        update_post_meta($post_id, '_dfaztoo_weight', $item['weight']);
        update_post_meta($post_id, '_dfaztoo_ingredients', $item['ingredients']);
        update_post_meta($post_id, '_dfaztoo_heating', $item['heating']);
        update_post_meta($post_id, '_dfaztoo_tags', $item['tags']);
        
        // Assign category
        if (!empty($item['category']) && !empty($category_ids[$item['category']])) {
            wp_set_object_terms($post_id, intval($category_ids[$item['category']]), 'menu_category');
        }
        
        echo "Imported: {$item['name']}\n";
        $imported++;
    }
    
    echo "\nImport complete!\n";
    echo "Imported: {$imported} items\n";
    echo "Skipped: {$skipped} items\n";
}

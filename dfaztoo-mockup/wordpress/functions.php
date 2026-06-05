<?php
/**
 * D'Faztoo Pasta & Pastry Theme Functions
 *
 * @package D_Faztoo
 * @version 1.0.0
 */

// Theme setup
function dfaztoo_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    
    // Set custom image sizes
    add_image_size('hero-bg', 1920, 1080, true);
    add_image_size('menu-card', 600, 400, true);
    add_image_size('gallery', 600, 600, true);
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'dfaztoo'),
        'footer' => __('Footer Menu', 'dfaztoo'),
    ));
    
    // Add theme support for Custom Logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Add theme support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'dfaztoo_setup');

// Enqueue scripts and styles
function dfaztoo_scripts() {
    // Google Fonts
    wp_enqueue_style('dfaztoo-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap', array(), null);
    
    // Font Awesome
    wp_enqueue_style('dfaztoo-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Main stylesheet
    wp_enqueue_style('dfaztoo-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Main script
    wp_enqueue_script('dfaztoo-script', get_template_directory_uri() . '/js/script.js', array(), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('dfaztoo-script', 'dfaztooAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('dfaztoo_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'dfaztoo_scripts');

// Register widget areas
function dfaztoo_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'dfaztoo'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'dfaztoo'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'dfaztoo'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets to footer area.', 'dfaztoo'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'dfaztoo_widgets_init');

// Customizer settings
function dfaztoo_customize_register($wp_customize) {
    // D'Faztoo Section
    $wp_customize->add_section('dfaztoo_section', array(
        'title'    => __('D\'Faztoo Settings', 'dfaztoo'),
        'priority' => 30,
    ));
    
    // WhatsApp Number
    $wp_customize->add_setting('dfaztoo_whatsapp', array(
        'default'           => '6281703935133',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('dfaztoo_whatsapp', array(
        'label'   => __('WhatsApp Number', 'dfaztoo'),
        'section' => 'dfaztoo_section',
        'type'    => 'text',
    ));
    
    // Instagram Username
    $wp_customize->add_setting('dfaztoo_instagram', array(
        'default'           => 'rizma_dfaztoo',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('dfaztoo_instagram', array(
        'label'   => __('Instagram Username', 'dfaztoo'),
        'section' => 'dfaztoo_section',
        'type'    => 'text',
    ));
    
    // Address
    $wp_customize->add_setting('dfaztoo_address', array(
        'default'           => 'Pesona Permata Gading 2/HH-11, Bluru Kidul, Sidoarjo',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('dfaztoo_address', array(
        'label'   => __('Address', 'dfaztoo'),
        'section' => 'dfaztoo_section',
        'type'    => 'textarea',
    ));
    
    // Halal Certificate
    $wp_customize->add_setting('dfaztoo_halal', array(
        'default'           => '35410022552430525',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('dfaztoo_halal', array(
        'label'   => __('Halal Certificate Number', 'dfaztoo'),
        'section' => 'dfaztoo_section',
        'type'    => 'text',
    ));
}
add_action('customize_register', 'dfaztoo_customize_register');

// Custom walker for navigation menu
class Dfaztoo_Nav_Walker extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu\">\n";
    }
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        $li_class = empty($item->classes) ? '' : implode(' ', $item->classes);
        
        $output .= $indent . '<li class="' . esc_attr($li_class) . '">';
        
        $att = '';
        if (!empty($item->url)) {
            $att .= ' href="' . esc_attr($item->url) . '"';
        }
        
        $output .= '<a' . $att . '>';
        $output .= esc_html($item->title);
        $output .= '</a>';
    }
}

// Custom post type for Menu Items
function dfaztoo_register_menu_post_type() {
    register_post_type('dfaztoo_menu', array(
        'labels' => array(
            'name'               => __('Menu Items', 'dfaztoo'),
            'singular_name'      => __('Menu Item', 'dfaztoo'),
            'add_new_item'       => __('Add New Menu Item', 'dfaztoo'),
            'edit_item'          => __('Edit Menu Item', 'dfaztoo'),
            'view_item'          => __('View Menu Item', 'dfaztoo'),
            'search_items'       => __('Search Menu Items', 'dfaztoo'),
            'not_found'          => __('No menu items found', 'dfaztoo'),
            'not_found_in_trash' => __('No menu items found in Trash', 'dfaztoo'),
        ),
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-food',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'rewrite'            => array('slug' => 'menu'),
        'show_in_rest'       => true,
    ));
    
    register_taxonomy('menu_category', 'dfaztoo_menu', array(
        'labels' => array(
            'name'          => __('Menu Categories', 'dfaztoo'),
            'singular_name' => __('Menu Category', 'dfaztoo'),
            'search_items'  => __('Search Categories', 'dfaztoo'),
            'all_items'     => __('All Categories', 'dfaztoo'),
            'edit_item'     => __('Edit Category', 'dfaztoo'),
            'add_new_item'  => __('Add New Category', 'dfaztoo'),
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => array('slug' => 'menu-category'),
    ));
}
add_action('init', 'dfaztoo_register_menu_post_type');

// Add meta box for menu item details
function dfaztoo_add_menu_meta_boxes() {
    add_meta_box(
        'dfaztoo_menu_details',
        __('Menu Item Details', 'dfaztoo'),
        'dfaztoo_menu_details_callback',
        'dfaztoo_menu',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'dfaztoo_add_menu_meta_boxes');

function dfaztoo_menu_details_callback($post) {
    wp_nonce_field('dfaztoo_menu_details', 'dfaztoo_menu_details_nonce');
    
    $price = get_post_meta($post->ID, '_dfaztoo_price', true);
    $weight = get_post_meta($post->ID, '_dfaztoo_weight', true);
    $ingredients = get_post_meta($post->ID, '_dfaztoo_ingredients', true);
    $heating = get_post_meta($post->ID, '_dfaztoo_heating', true);
    $tags = get_post_meta($post->ID, '_dfaztoo_tags', true);
    
    ?>
    <table class="form-table">
        <tr>
            <th><label for="dfaztoo_price"><?php _e('Price', 'dfaztoo'); ?></label></th>
            <td><input type="text" id="dfaztoo_price" name="dfaztoo_price" value="<?php echo esc_attr($price); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="dfaztoo_weight"><?php _e('Weight', 'dfaztoo'); ?></label></th>
            <td><input type="text" id="dfaztoo_weight" name="dfaztoo_weight" value="<?php echo esc_attr($weight); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="dfaztoo_ingredients"><?php _e('Ingredients', 'dfaztoo'); ?></label></th>
            <td><textarea id="dfaztoo_ingredients" name="dfaztoo_ingredients" class="large-text"><?php echo esc_textarea($ingredients); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="dfaztoo_heating"><?php _e('Heating Instructions', 'dfaztoo'); ?></label></th>
            <td><input type="text" id="dfaztoo_heating" name="dfaztoo_heating" value="<?php echo esc_attr($heating); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="dfaztoo_tags"><?php _e('Tags (comma separated)', 'dfaztoo'); ?></label></th>
            <td><input type="text" id="dfaztoo_tags" name="dfaztoo_tags" value="<?php echo esc_attr($tags); ?>" class="regular-text"></td>
        </tr>
    </table>
    <?php
}

function dfaztoo_save_menu_details($post_id) {
    if (!isset($_POST['dfaztoo_menu_details_nonce']) || !wp_verify_nonce($_POST['dfaztoo_menu_details_nonce'], 'dfaztoo_menu_details')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['dfaztoo_price'])) {
        update_post_meta($post_id, '_dfaztoo_price', sanitize_text_field($_POST['dfaztoo_price']));
    }
    
    if (isset($_POST['dfaztoo_weight'])) {
        update_post_meta($post_id, '_dfaztoo_weight', sanitize_text_field($_POST['dfaztoo_weight']));
    }
    
    if (isset($_POST['dfaztoo_ingredients'])) {
        update_post_meta($post_id, '_dfaztoo_ingredients', sanitize_textarea_field($_POST['dfaztoo_ingredients']));
    }
    
    if (isset($_POST['dfaztoo_heating'])) {
        update_post_meta($post_id, '_dfaztoo_heating', sanitize_text_field($_POST['dfaztoo_heating']));
    }
    
    if (isset($_POST['dfaztoo_tags'])) {
        update_post_meta($post_id, '_dfaztoo_tags', sanitize_text_field($_POST['dfaztoo_tags']));
    }
}
add_action('save_post_dfaztoo_menu', 'dfaztoo_save_menu_details');

// Helper function to get menu items
function dfaztoo_get_menu_items($category = '') {
    $args = array(
        'post_type'      => 'dfaztoo_menu',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    );
    
    if (!empty($category)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'menu_category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }
    
    return get_posts($args);
}

// Helper function to get menu item details
function dfaztoo_get_menu_details($post_id) {
    return array(
        'price'       => get_post_meta($post_id, '_dfaztoo_price', true),
        'weight'      => get_post_meta($post_id, '_dfaztoo_weight', true),
        'ingredients' => get_post_meta($post_id, '_dfaztoo_ingredients', true),
        'heating'     => get_post_meta($post_id, '_dfaztoo_heating', true),
        'tags'        => get_post_meta($post_id, '_dfaztoo_tags', true),
    );
}

// Add custom CSS
function dfaztoo_custom_css() {
    $custom_css = '
    .whatsapp-float {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 70px;
        height: 70px;
        background: #25D366;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
        transition: all 0.3s ease;
        z-index: 1000;
        animation: pulse 2s infinite;
    }
    
    .whatsapp-float:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 30px rgba(37, 211, 102, 0.5);
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
        70% { box-shadow: 0 0 0 20px rgba(37, 211, 102, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
    }
    ';
    wp_add_inline_style('dfaztoo-style', $custom_css);
}
add_action('wp_enqueue_scripts', 'dfaztoo_custom_css');

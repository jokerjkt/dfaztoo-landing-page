<?php
/**
 * Front page template
 *
 * @package D_Faztoo
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <?php if (has_custom_logo()) : ?>
            <?php the_custom_logo('hero-logo'); ?>
        <?php else : ?>
            <h1 class="logo-text"><?php bloginfo('name'); ?></h1>
        <?php endif; ?>
        
        <h1>Pasta & Pastry</h1>
        <p class="tagline">Rasa Elite, Bayar Ngirit</p>
        
        <div class="hero-cta">
            <a href="#menu" class="btn btn-primary">Lihat Menu</a>
            <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('dfaztoo_whatsapp', '6281703935133')); ?>" class="btn btn-whatsapp" target="_blank">
                <i class="fab fa-whatsapp"></i> Order Sekarang
            </a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about" id="about">
    <div class="container">
        <h2>Tentang D'Faztoo</h2>
        <div class="about-content">
            <div class="about-text">
                <p>D'Faztoo menyajikan pasta dan pastry homemade dengan bahan-bahan segar dan berkualitas tinggi. Setiap produk dibuat dengan penuh cinta dan mengutamakan rasa.</p>
                <div class="features">
                    <div class="feature">
                        <i class="fas fa-certificate"></i>
                        <span>Halal Certified</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-fire"></i>
                        <span>Easy Heat & Serve</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-truck"></i>
                        <span>Delivery Available</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Section -->
<section class="menu" id="menu">
    <div class="container">
        <h2>Menu Kami</h2>
        <p class="subtitle">Pilihan pasta dan pastry favorit</p>
        
        <div class="menu-grid">
            <?php
            $menu_items = dfaztoo_get_menu_items();
            
            foreach ($menu_items as $item) {
                $details = dfaztoo_get_menu_details($item->ID);
                $terms = get_the_terms($item->ID, 'menu_category');
                $category = !empty($terms) ? $terms[0]->slug : '';
                
                // Determine if featured
                $is_featured = in_array('Best Seller', explode(',', $details['tags'])) || 
                               in_array('Must Try', explode(',', $details['tags']));
                $badge = '';
                if (in_array('Best Seller', explode(',', $details['tags']))) {
                    $badge = '<div class="card-badge">Best Seller</div>';
                } elseif (in_array('Must Try', explode(',', $details['tags']))) {
                    $badge = '<div class="card-badge">Must Try</div>';
                }
                ?>
                <div class="menu-card <?php echo $is_featured ? 'featured' : ''; ?>" data-category="<?php echo esc_attr($category); ?>">
                    <?php echo $badge; ?>
                    
                    <div class="card-image">
                        <?php if (has_post_thumbnail($item->ID)) : ?>
                            <?php echo get_the_post_thumbnail($item->ID, 'menu-card'); ?>
                        <?php else : ?>
                            <div class="placeholder-image">
                                <i class="fas fa-utensils"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-content">
                        <h3><?php echo esc_html($item->post_title); ?></h3>
                        <p class="description"><?php echo esc_html($item->post_excerpt); ?></p>
                        
                        <?php if (!empty($details['ingredients'])) : ?>
                            <div class="ingredients">
                                <small><strong>Bahan:</strong> <?php echo esc_html($details['ingredients']); ?></small>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card-footer">
                            <span class="price"><?php echo esc_html($details['price'] ? $details['price'] : 'Hubungi Kami'); ?></span>
                            <span class="portion"><?php echo esc_html($details['weight']); ?></span>
                        </div>
                        
                        <?php if (!empty($details['heating'])) : ?>
                            <div class="heating-info">
                                <small><i class="fas fa-microwave"></i> <?php echo esc_html($details['heating']); ?></small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="gallery" id="gallery">
    <div class="container">
        <h2>Gallery</h2>
        <p class="subtitle">Lihat produk kami dari berbagai angle</p>
        
        <div class="gallery-grid">
            <?php
            $gallery_items = dfaztoo_get_menu_items();
            $count = 0;
            
            foreach ($gallery_items as $item) {
                if ($count >= 6) break;
                
                if (has_post_thumbnail($item->ID)) {
                    ?>
                    <div class="gallery-item">
                        <?php echo get_the_post_thumbnail($item->ID, 'gallery'); ?>
                        <div class="gallery-overlay">
                            <span><?php echo esc_html($item->post_title); ?></span>
                        </div>
                    </div>
                    <?php
                    $count++;
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- Testimonial Section -->
<section class="testimonial" id="testimonial">
    <div class="container">
        <h2>Testimonial</h2>
        <p class="subtitle">Apa kata pelanggan kami</p>
        
        <div class="testimonial-grid">
            <?php
            // You can customize these testimonials or create a custom post type for them
            $testimonials = array(
                array(
                    'text' => '"Spaghetti Vongole-nya enak banget! Clams-nya fresh dan bumbunya pas. Pasti order lagi!"',
                    'author' => 'Rina',
                    'role' => 'Pelanggan Setia',
                ),
                array(
                    'text' => '"Triple Combo favorit anak-anak! Carbonara-nya creamy dan potato wedges-nya crunchy. Recommended!"',
                    'author' => 'Budi',
                    'role' => 'Pelanggan',
                ),
                array(
                    'text' => '"Packaging-nya rapi dan mudah dihangatkan. Cocok buat makan di rumah atau kantor."',
                    'author' => 'Ani',
                    'role' => 'Pelanggan',
                ),
            );
            
            foreach ($testimonials as $testimonial) {
                ?>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <i class="fas fa-quote-left"></i>
                        <p><?php echo esc_html($testimonial['text']); ?></p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <strong><?php echo esc_html($testimonial['author']); ?></strong>
                            <span><?php echo esc_html($testimonial['role']); ?></span>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>

<!-- How to Order -->
<section class="how-to-order" id="order">
    <div class="container">
        <h2>Cara Pesan</h2>
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Pilih Menu</h3>
                <p>Pilih pasta atau pastry favoritmu dari menu kami</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h3>Chat WhatsApp</h3>
                <p>Hubungi kami via WhatsApp untuk pesan</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h3>Heat & Enjoy!</h3>
                <p>Tinggal panaskan di microwave 5 menit, siap dinikmati!</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact" id="contact">
    <div class="container">
        <h2>Hubungi Kami</h2>
        <div class="contact-grid">
            <div class="contact-item">
                <i class="fab fa-whatsapp"></i>
                <h3>WhatsApp</h3>
                <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('dfaztoo_whatsapp', '6281703935133')); ?>" target="_blank">
                    <?php echo esc_html(get_theme_mod('dfaztoo_whatsapp', '0817-0393-5133')); ?>
                </a>
            </div>
            <div class="contact-item">
                <i class="fab fa-instagram"></i>
                <h3>Instagram</h3>
                <a href="https://instagram.com/<?php echo esc_attr(get_theme_mod('dfaztoo_instagram', 'rizma_dfaztoo')); ?>" target="_blank">
                    @<?php echo esc_html(get_theme_mod('dfaztoo_instagram', 'rizma_dfaztoo')); ?>
                </a>
            </div>
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Alamat</h3>
                <p><?php echo esc_html(get_theme_mod('dfaztoo_address', 'Pesona Permata Gading 2/HH-11, Bluru Kidul, Sidoarjo')); ?></p>
            </div>
        </div>
    </div>
</section>

<script>
// Menu filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const menuCards = document.querySelectorAll('.menu-card');
    
    // Add hover effects
    menuCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>

<?php
get_footer();
?>

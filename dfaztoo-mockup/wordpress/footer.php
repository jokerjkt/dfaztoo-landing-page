<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-brand">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <h3><?php bloginfo('name'); ?></h3>
                <?php endif; ?>
                <p class="tagline">Rasa Elite, Bayar Ngirit</p>
            </div>
            
            <div class="footer-links">
                <h4>Quick Links</h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'menu_class'     => 'footer-menu',
                    'container'      => false,
                    'fallback_cb'    => false,
                ));
                ?>
            </div>
            
            <div class="footer-contact">
                <h4>Hubungi Kami</h4>
                <div class="contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('dfaztoo_whatsapp', '6281703935133')); ?>" target="_blank">
                        <?php echo esc_html(get_theme_mod('dfaztoo_whatsapp', '0817-0393-5133')); ?>
                    </a>
                </div>
                <div class="contact-item">
                    <i class="fab fa-instagram"></i>
                    <a href="https://instagram.com/<?php echo esc_attr(get_theme_mod('dfaztoo_instagram', 'rizma_dfaztoo')); ?>" target="_blank">
                        @<?php echo esc_html(get_theme_mod('dfaztoo_instagram', 'rizma_dfaztoo')); ?>
                    </a>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <p><?php echo esc_html(get_theme_mod('dfaztoo_address', 'Pesona Permata Gading 2/HH-11, Bluru Kidul, Sidoarjo')); ?></p>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <p class="halal-badge">
                <i class="fas fa-certificate"></i> 
                Halal Certified: <?php echo esc_html(get_theme_mod('dfaztoo_halal', '35410022552430525')); ?>
            </p>
        </div>
    </div>
</footer>

<!-- WhatsApp Float -->
<a href="https://wa.me/<?php echo esc_attr(get_theme_mod('dfaztoo_whatsapp', '6281703935133')); ?>" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<style>
/* Footer Styles */
.site-footer {
    background: #1a1a1a;
    color: white;
    padding: 80px 0 30px;
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 50px;
    margin-bottom: 50px;
}

.footer-brand h3 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: #c9a227;
    margin-bottom: 15px;
}

.footer-brand .tagline {
    color: rgba(255,255,255,0.8);
    font-size: 1.1rem;
}

.footer-links h4,
.footer-contact h4 {
    font-size: 1.3rem;
    margin-bottom: 25px;
    color: white;
}

.footer-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-menu li {
    margin-bottom: 12px;
}

.footer-menu li a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: all 0.3s ease;
}

.footer-menu li a:hover {
    color: #c9a227;
    padding-left: 5px;
}

.footer-contact .contact-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 20px;
}

.footer-contact i {
    font-size: 1.3rem;
    color: #c9a227;
    margin-top: 3px;
}

.footer-contact a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: all 0.3s ease;
}

.footer-contact a:hover {
    color: #c9a227;
}

.footer-contact p {
    color: rgba(255,255,255,0.8);
    line-height: 1.6;
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 30px;
    text-align: center;
}

.footer-bottom p {
    margin-bottom: 10px;
    color: rgba(255,255,255,0.7);
}

.halal-badge {
    color: #c9a227;
    font-weight: 500;
}

/* WhatsApp Float */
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

@media (max-width: 768px) {
    .whatsapp-float {
        width: 60px;
        height: 60px;
        font-size: 1.8rem;
        bottom: 20px;
        right: 20px;
    }
}
</style>

<?php wp_footer(); ?>
</body>
</html>

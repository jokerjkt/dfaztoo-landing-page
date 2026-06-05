<?php
/**
 * The 404 template
 *
 * @package D_Faztoo
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <section class="error-404">
            <div class="error-content">
                <div class="error-number">404</div>
                <h1 class="error-title">Page Not Found</h1>
                <p class="error-message">
                    The page you're looking for doesn't exist or has been moved.
                </p>
                <div class="error-actions">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                    <a href="<?php echo esc_url(home_url('/menu')); ?>" class="btn btn-secondary">
                        <i class="fas fa-utensils"></i> Lihat Menu
                    </a>
                </div>
                
                <div class="search-box">
                    <h3>Atau Cari di Sini:</h3>
                    <?php get_search_form(); ?>
                </div>
            </div>
        </section>
    </div>
</main>

<style>
/* 404 Error Page Styles */
.site-main {
    padding: 120px 0 80px;
    min-height: 100vh;
    background: #fafafa;
    display: flex;
    align-items: center;
}

.error-404 {
    text-align: center;
    padding: 60px 20px;
}

.error-content {
    max-width: 600px;
    margin: 0 auto;
}

.error-number {
    font-size: 10rem;
    font-weight: 700;
    color: #c9a227;
    line-height: 1;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.error-title {
    font-family: 'Playfair Display', serif;
    font-size: 3rem;
    color: #1a1a1a;
    margin-bottom: 20px;
}

.error-message {
    font-size: 1.2rem;
    color: #666;
    margin-bottom: 40px;
    line-height: 1.6;
}

.error-actions {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 60px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #c9a227;
    color: white;
}

.btn-primary:hover {
    background: #a8871c;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(201, 162, 39, 0.3);
}

.btn-secondary {
    background: white;
    color: #1a1a1a;
    border: 2px solid #eee;
}

.btn-secondary:hover {
    border-color: #c9a227;
    color: #c9a227;
    transform: translateY(-3px);
}

.search-box {
    max-width: 500px;
    margin: 0 auto;
}

.search-box h3 {
    font-size: 1.2rem;
    color: #1a1a1a;
    margin-bottom: 20px;
}

.search-form {
    display: flex;
    gap: 10px;
}

.search-form .search-field {
    flex: 1;
    padding: 15px 20px;
    border: 2px solid #eee;
    border-radius: 50px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search-form .search-field:focus {
    outline: none;
    border-color: #c9a227;
}

.search-form .search-submit {
    padding: 15px 30px;
    background: #1a1a1a;
    color: white;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-form .search-submit:hover {
    background: #333;
    transform: translateY(-3px);
}

@media (max-width: 768px) {
    .error-number {
        font-size: 6rem;
    }
    
    .error-title {
        font-size: 2rem;
    }
    
    .search-form {
        flex-direction: column;
    }
}
</style>

<?php
get_footer();
?>

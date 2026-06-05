<?php
/**
 * The template for displaying all pages
 *
 * @package D_Faztoo
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
                
                <header class="page-header">
                    <?php the_title('<h1 class="page-title">', '</h1>'); ?>
                </header>
                
                <div class="page-body">
                    <?php the_content(); ?>
                </div>
                
                <?php
                wp_link_pages(array(
                    'before' => '<div class="page-links">Pages:',
                    'after'  => '</div>',
                ));
                ?>
                
            </article>
            
            <?php if (comments_open() || get_comments_number()) : ?>
                <?php comments_template(); ?>
            <?php endif; ?>
            
        <?php endwhile; ?>
    </div>
</main>

<style>
/* Page Styles */
.site-main {
    padding: 120px 0 80px;
    min-height: 100vh;
    background: #fafafa;
}

.page-content {
    max-width: 900px;
    margin: 0 auto;
}

.page-header {
    text-align: center;
    margin-bottom: 50px;
}

.page-title {
    font-family: 'Playfair Display', serif;
    font-size: 3rem;
    color: #1a1a1a;
}

.page-body {
    background: white;
    padding: 60px;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.page-body h2 {
    font-size: 2rem;
    color: #1a1a1a;
    margin: 40px 0 20px;
}

.page-body h3 {
    font-size: 1.5rem;
    color: #333;
    margin: 30px 0 15px;
}

.page-body p {
    color: #666;
    line-height: 1.8;
    margin-bottom: 20px;
}

.page-body ul,
.page-body ol {
    color: #666;
    line-height: 1.8;
    margin-bottom: 20px;
    padding-left: 30px;
}

.page-body li {
    margin-bottom: 10px;
}

.page-body blockquote {
    border-left: 4px solid #c9a227;
    padding: 20px 30px;
    margin: 30px 0;
    background: #fafafa;
    border-radius: 0 10px 10px 0;
}

.page-body blockquote p {
    font-style: italic;
    color: #333;
    margin: 0;
}

.page-body img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 20px 0;
}

.page-body a {
    color: #c9a227;
    text-decoration: none;
    border-bottom: 1px solid transparent;
    transition: all 0.3s ease;
}

.page-body a:hover {
    border-bottom-color: #c9a227;
}

.page-links {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

/* Responsive */
@media (max-width: 768px) {
    .page-title {
        font-size: 2.5rem;
    }
    
    .page-body {
        padding: 30px;
    }
}
</style>

<?php
get_footer();
?>

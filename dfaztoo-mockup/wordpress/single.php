<?php
/**
 * The template for displaying single posts
 *
 * @package D_Faztoo
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-content'); ?>>
                
                <header class="single-header">
                    <?php
                    $categories = get_the_category();
                    if (!empty($categories)) : ?>
                        <div class="single-category">
                            <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>">
                                <?php echo esc_html($categories[0]->name); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php the_title('<h1 class="single-title">', '</h1>'); ?>
                    
                    <div class="single-meta">
                        <span class="posted-on">
                            <i class="far fa-calendar-alt"></i>
                            <?php echo get_the_date(); ?>
                        </span>
                        <span class="posted-by">
                            <i class="far fa-user"></i>
                            <?php the_author(); ?>
                        </span>
                        <span class="reading-time">
                            <i class="far fa-clock"></i>
                            <?php echo estimate_reading_time(get_the_content()); ?> min read
                        </span>
                    </div>
                </header>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="single-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>
                
                <div class="single-body">
                    <?php the_content(); ?>
                </div>
                
                <?php
                wp_link_pages(array(
                    'before' => '<div class="page-links">Pages:',
                    'after'  => '</div>',
                ));
                ?>
                
                <footer class="single-footer">
                    <?php
                    $tags = get_the_tags();
                    if (!empty($tags)) : ?>
                        <div class="single-tags">
                            <i class="fas fa-tags"></i>
                            <?php foreach ($tags as $tag) : ?>
                                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>">
                                    <?php echo esc_html($tag->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="single-nav">
                        <?php
                        $prev_post = get_previous_post();
                        $next_post = get_next_post();
                        
                        if (!empty($prev_post)) : ?>
                            <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="nav-prev">
                                <i class="fas fa-arrow-left"></i>
                                <span><?php echo esc_html($prev_post->post_title); ?></span>
                            </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($next_post)) : ?>
                            <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="nav-next">
                                <span><?php echo esc_html($next_post->post_title); ?></span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </footer>
            </article>
            
            <?php if (comments_open() || get_comments_number()) : ?>
                <?php comments_template(); ?>
            <?php endif; ?>
            
        <?php endwhile; ?>
    </div>
</main>

<style>
/* Single Post Styles */
.site-main {
    padding: 120px 0 80px;
    min-height: 100vh;
    background: #fafafa;
}

.single-content {
    max-width: 900px;
    margin: 0 auto;
}

.single-header {
    text-align: center;
    margin-bottom: 40px;
}

.single-category {
    margin-bottom: 20px;
}

.single-category a {
    display: inline-block;
    padding: 8px 20px;
    background: #c9a227;
    color: white;
    border-radius: 30px;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.single-category a:hover {
    background: #a8871c;
}

.single-title {
    font-family: 'Playfair Display', serif;
    font-size: 3rem;
    color: #1a1a1a;
    margin-bottom: 20px;
}

.single-meta {
    display: flex;
    justify-content: center;
    gap: 30px;
    color: #666;
    font-size: 0.95rem;
}

.single-meta i {
    margin-right: 8px;
    color: #c9a227;
}

.single-thumbnail {
    margin-bottom: 40px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.single-thumbnail img {
    width: 100%;
    height: auto;
    display: block;
}

.single-body {
    background: white;
    padding: 60px;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.single-body h2 {
    font-size: 2rem;
    color: #1a1a1a;
    margin: 40px 0 20px;
}

.single-body h3 {
    font-size: 1.5rem;
    color: #333;
    margin: 30px 0 15px;
}

.single-body p {
    color: #666;
    line-height: 1.8;
    margin-bottom: 20px;
}

.single-body ul,
.single-body ol {
    color: #666;
    line-height: 1.8;
    margin-bottom: 20px;
    padding-left: 30px;
}

.single-body li {
    margin-bottom: 10px;
}

.single-body blockquote {
    border-left: 4px solid #c9a227;
    padding: 20px 30px;
    margin: 30px 0;
    background: #fafafa;
    border-radius: 0 10px 10px 0;
}

.single-body blockquote p {
    font-style: italic;
    color: #333;
    margin: 0;
}

.single-body img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 20px 0;
}

.single-body a {
    color: #c9a227;
    text-decoration: none;
    border-bottom: 1px solid transparent;
    transition: all 0.3s ease;
}

.single-body a:hover {
    border-bottom-color: #c9a227;
}

.single-footer {
    margin-top: 40px;
    padding-top: 30px;
    border-top: 1px solid #eee;
}

.single-tags {
    margin-bottom: 30px;
}

.single-tags i {
    margin-right: 10px;
    color: #c9a227;
}

.single-tags a {
    display: inline-block;
    padding: 5px 15px;
    background: #f5f5f5;
    color: #666;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.9rem;
    margin-right: 10px;
    margin-bottom: 10px;
    transition: all 0.3s ease;
}

.single-tags a:hover {
    background: #c9a227;
    color: white;
}

.single-nav {
    display: flex;
    justify-content: space-between;
    gap: 20px;
}

.nav-prev,
.nav-next {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: white;
    border-radius: 15px;
    text-decoration: none;
    color: #333;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    flex: 1;
}

.nav-prev:hover,
.nav-next:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.12);
}

.nav-prev i,
.nav-next i {
    color: #c9a227;
    font-size: 1.2rem;
}

.nav-next {
    text-align: right;
    justify-content: flex-end;
}

/* Responsive */
@media (max-width: 768px) {
    .single-title {
        font-size: 2.5rem;
    }
    
    .single-meta {
        flex-direction: column;
        gap: 15px;
    }
    
    .single-body {
        padding: 30px;
    }
    
    .single-nav {
        flex-direction: column;
    }
}
</style>

<?php
get_footer();
?>

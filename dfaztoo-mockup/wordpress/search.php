<?php
/**
 * The search results template
 *
 * @package D_Faztoo
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <?php if (have_posts()) : ?>

            <header class="page-header">
                <h1 class="page-title">
                    <?php
                    printf(
                        /* translators: %s: search query */
                        esc_html__('Search Results for: %s', 'dfaztoo'),
                        '<span>' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
            </header>

            <div class="posts-grid">
                <?php while (have_posts()) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>

                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <header class="entry-header">
                                <?php
                                the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
                                ?>

                                <div class="entry-meta">
                                    <span class="posted-on">
                                        <i class="far fa-calendar-alt"></i>
                                        <?php echo get_the_date(); ?>
                                    </span>
                                    <span class="posted-by">
                                        <i class="far fa-user"></i>
                                        <?php the_author(); ?>
                                    </span>
                                </div>
                            </header>

                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>

                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                </a>
                            </footer>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <?php the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => '<i class="fas fa-chevron-left"></i> Sebelumnya',
                'next_text' => 'Selanjutnya <i class="fas fa-chevron-right"></i>',
            )); ?>

        <?php else : ?>

            <section class="no-results">
                <div class="no-results-content">
                    <i class="fas fa-search"></i>
                    <h2>Nothing Found</h2>
                    <p>Sorry, but nothing matched your search terms. Please try again with different keywords.</p>
                    <?php get_search_form(); ?>
                </div>
            </section>

        <?php endif; ?>
    </div>
</main>

<style>
/* Search Results Styles */
.site-main {
    padding: 120px 0 80px;
    min-height: 100vh;
    background: #fafafa;
}

.page-header {
    text-align: center;
    margin-bottom: 50px;
}

.page-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    color: #1a1a1a;
}

.page-title span {
    color: #c9a227;
}

.posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
}

.post-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.post-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.post-thumbnail {
    height: 250px;
    overflow: hidden;
}

.post-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.post-card:hover .post-thumbnail img {
    transform: scale(1.1);
}

.post-content {
    padding: 30px;
}

.entry-title {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: #1a1a1a;
}

.entry-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.entry-title a:hover {
    color: #c9a227;
}

.entry-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
    color: #666;
    font-size: 0.9rem;
}

.entry-meta i {
    margin-right: 5px;
    color: #c9a227;
}

.entry-summary {
    color: #666;
    line-height: 1.8;
    margin-bottom: 20px;
}

.entry-footer {
    border-top: 1px solid #eee;
    padding-top: 20px;
}

.read-more {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #c9a227;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.read-more:hover {
    color: #a8871c;
    gap: 15px;
}

/* No Results */
.no-results {
    text-align: center;
    padding: 100px 20px;
}

.no-results i {
    font-size: 5rem;
    color: #ddd;
    margin-bottom: 30px;
}

.no-results h2 {
    font-size: 2rem;
    color: #1a1a1a;
    margin-bottom: 15px;
}

.no-results p {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 30px;
}

/* Search Form */
.search-form {
    max-width: 500px;
    margin: 0 auto;
}

.search-form .search-field {
    width: 100%;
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
    display: none;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 50px;
}

.pagination .page-numbers {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    background: white;
    color: #1a1a1a;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.pagination .page-numbers:hover,
.pagination .page-numbers.current {
    background: #c9a227;
    color: white;
}

@media (max-width: 768px) {
    .posts-grid {
        grid-template-columns: 1fr;
    }
    
    .page-title {
        font-size: 2rem;
    }
}
</style>

<?php
get_footer();
?>

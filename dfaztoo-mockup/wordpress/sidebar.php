<?php
/**
 * The sidebar template
 *
 * @package D_Faztoo
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside>

<style>
/* Sidebar Styles */
.widget-area {
    padding: 30px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.widget {
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid #eee;
}

.widget:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.widget-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: #1a1a1a;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #c9a227;
}

.widget ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.widget ul li {
    margin-bottom: 12px;
}

.widget ul li a {
    color: #666;
    text-decoration: none;
    transition: all 0.3s ease;
}

.widget ul li a:hover {
    color: #c9a227;
    padding-left: 5px;
}

.widget_search .search-form {
    display: flex;
    gap: 10px;
}

.widget_search .search-field {
    flex: 1;
    padding: 12px 15px;
    border: 2px solid #eee;
    border-radius: 50px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.widget_search .search-field:focus {
    outline: none;
    border-color: #c9a227;
}

.widget_search .search-submit {
    padding: 12px 20px;
    background: #c9a227;
    color: white;
    border: none;
    border-radius: 50px;
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.widget_search .search-submit:hover {
    background: #a8871c;
}
</style>

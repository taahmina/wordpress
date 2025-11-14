<?php get_header(); ?>
<?php get_template_part('template/topbar'); ?>
<?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h2 class="entry-title text-center"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile;

        // Pagination (if needed)
        the_posts_navigation();

    else :
        echo '<p>No posts found.</p>';
    endif;
?>
	
	

	
	 <?php get_footer(); ?>

	
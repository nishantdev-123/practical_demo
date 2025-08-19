<?php
get_header();

while ( have_posts() ) : the_post(); 
    $project_url  = get_post_meta( get_the_ID(), '_portfolio_project_url', true );
    $client_name  = get_post_meta( get_the_ID(), '_portfolio_client_name', true );
    $project_date = get_post_meta( get_the_ID(), '_portfolio_project_date', true );
?>
    <article class="portfolio-single">
        <h1><?php the_title(); ?></h1>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="portfolio-thumb">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>

        <div class="portfolio-meta">
            <p><strong>Client:</strong> <?php echo esc_html($client_name); ?></p>
            <p><strong>Date:</strong> <?php echo esc_html($project_date); ?></p>
            <?php if ( $project_url ) : ?>
                <p><strong>Project URL: </strong> <a href="<?php echo esc_url($project_url); ?>" target="_blank">Visit Project</a></p>
            <?php endif; ?>
        </div>

        <div class="portfolio-content">
            <?php the_content(); ?>
        </div>
    </article>
<?php endwhile;

get_footer();

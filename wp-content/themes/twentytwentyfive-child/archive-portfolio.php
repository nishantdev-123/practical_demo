<?php
get_header();
?>

<section class="portfolio-archive">
    <div class="container">
        <h1 class="archive-title"><?php post_type_archive_title(); ?></h1>

        <?php if ( have_posts() ) : ?>
            <div class="portfolio-grid">
                <?php while ( have_posts() ) : the_post(); 
                    $project_url  = get_post_meta( get_the_ID(), '_portfolio_project_url', true );
                    $client_name  = get_post_meta( get_the_ID(), '_portfolio_client_name', true );
                    $project_date = get_post_meta( get_the_ID(), '_portfolio_project_date', true );
                ?>
                    <article class="portfolio-item">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="portfolio-thumb">
                                <?php the_post_thumbnail( 'medium_large' ); ?>
                            </a>
                        <?php endif; ?>

                        <h2 class="portfolio-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>

                        <?php if ( $client_name ) : ?>
                            <p><strong>Client:</strong> <?php echo esc_html( $client_name ); ?></p>
                        <?php endif; ?>

                        <?php if ( $project_date ) : ?>
                            <p><strong>Date:</strong> <?php echo esc_html( $project_date ); ?></p>
                        <?php endif; ?>

                        <?php if ( $project_url ) : ?>
                           <p><strong>Project URL: </strong> <a class="project-link" href="<?php echo esc_url( $project_url ); ?>" target="_blank" rel="noopener">
                                View Project
                            </a></p>


                        <?php endif; ?>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php the_posts_pagination(); ?>
            </div>
        <?php else : ?>
            <p>No portfolio items found.</p>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();

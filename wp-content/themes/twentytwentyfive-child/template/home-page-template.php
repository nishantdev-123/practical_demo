<?php
/**
 * Template Name: Home Page Template
 */

get_header();

// Featured portfolio posts query
$portfolio_query = new WP_Query( array(
    'post_type'      => 'portfolio',
    'posts_per_page' => 6,
    'meta_key'       => '_portfolio_feature_post',
    'meta_value'     => '1',
) );
?>

<?php if ( $portfolio_query->have_posts() ) : ?>
    <section class="portfolio-featured">
        <div class="container">
            <h2 class="section-title">Featured Projects</h2>

            <div class="portfolio-grid">
                <?php while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post(); 
                    $project_url  = get_post_meta( get_the_ID(), '_portfolio_project_url', true );
                    $client_name  = get_post_meta( get_the_ID(), '_portfolio_client_name', true );
                    $project_date = get_post_meta( get_the_ID(), '_portfolio_project_date', true );
                ?>
                    <article class="portfolio-item">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="portfolio-thumb">
                                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'img-fluid' ) ); ?>
                            </a>
                        <?php endif; ?>

                        <h3 class="portfolio-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>

                        <?php if ( $client_name ) : ?>
                            <p><strong>Client:</strong> <?php echo esc_html( $client_name ); ?></p>
                        <?php endif; ?>

                        <?php if ( $project_date ) : ?>
                            <p><strong>Date:</strong> <?php echo esc_html( $project_date ); ?></p>
                        <?php endif; ?>

                        <?php if ( $project_url ) : ?>
                            <a class="project-link" href="<?php echo esc_url( $project_url ); ?>" target="_blank" rel="noopener">
                                View Project
                            </a>
                        <?php endif; ?>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- View all portfolio button -->
            <div class="view-all">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>" class="btn">
                    View All Projects
                </a>
            </div>
        </div>
    </section>
    <?php wp_reset_postdata(); ?>
<?php else : ?>
    <p>No Featured Projects Found.</p>
<?php endif; ?>

<?php get_footer(); ?>

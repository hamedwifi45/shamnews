<?php 

/*   
 *  
 * Template Name: Blog Template 
 * @package SHAMNEWS
 */


get_header();
?>

<main>
<section class="news" style="margin-top: 185px;">
        <div class="container">
          <h2 class="section-title">
            جميع الاخبار
          </h2>
          <div class="row">
            <?php
                    $AllPostsQuery = new WP_Query(array(
                      'post_type' => 'post',
                      'posts_per_page' => 8 ,
                      'post_status' => 'publish'));
                      if($AllPostsQuery->have_posts()):
                      while( $AllPostsQuery->have_posts() ) : $AllPostsQuery->the_post();
                    ?>
                      <div class="col-lg-3 col-md-4 col-sm-6 mt-4">
                              <a href="<?php the_permalink(); ?>" class="article-link">
                              <?php if ( has_post_thumbnail() ) {
                                the_post_thumbnail('full', array( 'class' => 'd-block w-100' ));
                              } else { ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/images/default.jpg" class="d-block w-100" alt="<?php the_title(); ?>">
                              <?php } ?>
                            </a>                          <div class="article-text mt-3">
                            <span class="article-category">
                              <?php the_category(', ')?>
                            </span>
                            <h5 class="article-title">
                              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                          </h5>
                          </div>
                      </div>
            <?php endwhile; ?>
            <div class="row">
              <div class="pagination mt-5">
                <?php
                  echo paginate_links( array(
                    'total' => $AllPostsQuery->max_num_pages
                  ) );
                ?>
              </div>
            </div>
            <?php else :?>
                <div class="alert alert-primary" role="alert">
                    <?php _e('للأسف لا يوجد اخبار الان')?>
                </div>
            <?php endif;?>
          </div>
          
        </div>
      </section>
</main>

<?php
get_footer();
?>





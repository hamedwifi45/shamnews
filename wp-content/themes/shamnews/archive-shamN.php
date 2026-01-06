<?php 

/*   
 *  
 * Template Name: Blog Template 
 * @package SHAMNEWS
 */


get_header();
?>

<main>
<section class="news" style="margin-top: 100px;">
        <div class="container">
          <h2 class="section-title">
            جميع مقالات الرأي
          </h2>
          <div class="row">
            <?php
                   
                      while( have_posts() ) : the_post();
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
                              <?php the_author(get_the_author_meta('ID'))?>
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
                  echo paginate_links( );
                ?>
              </div>
            </div>
            
          </div>
          
        </div>
      </section>
</main>

<?php
get_footer();
?>





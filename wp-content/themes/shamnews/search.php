<?php

/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package SHAMNEWS
 */

get_header();
?>

<main class="">
	<div class="container my-2">
		<div class="row">
			<div class="col-md-8">
				<div class="search-line">
					<h3 class="mt-5 mb-4">نتائج البحث عن: "<?php echo get_search_query(); ?>"</h3>

				</div>
				<?php if(have_posts()) : while(have_posts()) :?>
					<?php the_post();?>
				<div class="search-articles" id="search-articles">
					<div class="article-card">
						<a href="<?php the_permalink()?>" class="article-link">
							<div class="row">
								<div class="col-md-4">
									<?php if ( has_post_thumbnail() ) {
                                		the_post_thumbnail('full', array( 'class' => 'd-block w-100' ));
                              		} else { ?>
                                		<img src="<?php echo get_template_directory_uri(); ?>/images/default.jpg" class="d-block w-100" alt="<?php the_title(); ?>">
                              		<?php } ?>
								</div>
								<div class="col-md-8">
									<h4><?php the_title();?></h4>
									<p> <?php the_excerpt(); ?> </p>
									<time datetime="<?php the_time('d/m/y')?>"><?php the_time('J F Y')?></time>
								</div>
							</div>
						</a>
					</div>
				</div>
				<?php endwhile; ?>
				<div class="row">
              <div class="pagination mt-5">
                <?php
                  echo paginate_links( array(
                    'total' => $wp_query->max_num_pages
                  ) );
                ?>
              </div>
            </div>
				<?php else : ?>
				<div class="alert alert-danger mt-5" role="alert">
					للأسف لا يوجد اخبار عن <?php echo get_search_query()?>
				</div>
				<?php endif; ?>
			</div>
			
		</div>
		
		
	</div>
</main>

<?php
get_footer();

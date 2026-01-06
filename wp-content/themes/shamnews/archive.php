<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SHAMNEWS
 */

get_header();
?>

	<main>
		<section class="news" style="margin-top: 6rem;">
			<div class="container">
				<div class="row">
					<h3 class="mr-5 ">جميع الاخبار العائدة لتصنيف <?php single_cat_title()?></h3>
				</div>
				<div class="row">
					<?php while(have_posts()) {
						the_post(); ?>
					<div class="col-lg-3 col-md-4 col-sm-6 mt-4 mb-5">
						<a href="<?php the_permalink(); ?>" class="article-link">
                          <?php if ( has_post_thumbnail() ) {
                            the_post_thumbnail('full', array( 'class' => 'd-block w-100' ));
                          } else { ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/default.jpg" class="d-block w-100" alt="<?php the_title(); ?>">
                          <?php } ?>
                        </a>
						<div class="article-text mt-3">
							<span class="article-category">
								<?php the_category(', ');?>
							</span>
							<h5 class="article-title">
								<a href="<?php the_permalink()?>">
									<?php the_title(); ?>
								</a>
							</h5>
						</div>
					</div>

					<?php } ?>
				</div>

			</div>
		</section>
	</main>

<?php
get_footer();

<?php
/**
 * Single blog post.
 *
 * @package bplive
 */

get_header();

while ( have_posts() ) :
	the_post();
	$bpl_cats  = get_the_category();
	$bpl_words = str_word_count( wp_strip_all_tags( get_the_content() ) );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<section class="page-hero post-hero">
			<div class="glow glow-arc" aria-hidden="true"></div>
			<div class="grid-bg" aria-hidden="true"></div>
			<div class="container container-narrow page-hero-inner">
				<?php if ( $bpl_cats ) : ?>
					<a class="post-cat" data-reveal href="<?php echo esc_url( get_category_link( $bpl_cats[0] ) ); ?>"><?php echo esc_html( $bpl_cats[0]->name ); ?></a>
				<?php endif; ?>
				<h1 class="display" data-reveal style="--d:.08s"><?php the_title(); ?></h1>
				<div class="item-meta" data-reveal style="--d:.16s">
					<span><i class="far fa-calendar" aria-hidden="true"></i> <?php echo esc_html( get_the_date() ); ?></span>
					<?php if ( get_the_author() ) : ?><span><i class="far fa-user" aria-hidden="true"></i> <?php the_author(); ?></span><?php endif; ?>
					<span><i class="far fa-clock" aria-hidden="true"></i>
						<?php
						/* translators: %d: minutes */
						printf( esc_html__( '%d min read', 'bplive' ), max( 1, (int) ceil( $bpl_words / 200 ) ) );
						?>
					</span>
				</div>
			</div>
		</section>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="post-thumb" data-reveal="scale"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>

		<div class="post-body">
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<?php the_tags( '<div class="post-tags">', '', '</div>' ); ?>

			<nav class="post-nav" aria-label="<?php esc_attr_e( 'More articles', 'bplive' ); ?>">
				<div class="prev"><?php previous_post_link( '%link', '<small>&larr; ' . esc_html__( 'Previous', 'bplive' ) . '</small><span>%title</span>' ); ?></div>
				<div class="next"><?php next_post_link( '%link', '<small>' . esc_html__( 'Next', 'bplive' ) . ' &rarr;</small><span>%title</span>' ); ?></div>
			</nav>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
endwhile;

get_template_part( 'template-parts/cta-band' );
get_footer();

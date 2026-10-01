<?php
/**
 * Blog listing: posts page, categories, tags, authors, dates and search results.
 *
 * @package bplive
 */

get_header();

if ( is_search() ) {
	/* translators: %s: search term */
	$bpl_title = sprintf( __( 'Results for %s', 'bplive' ), '<span class="text-grad">&ldquo;' . esc_html( get_search_query() ) . '&rdquo;</span>' );
	$bpl_lead  = '';
	$bpl_eye   = __( 'Search', 'bplive' );
} elseif ( is_archive() ) {
	$bpl_title = '<span class="text-grad">' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
	$bpl_lead  = wp_strip_all_tags( get_the_archive_description() );
	$bpl_eye   = __( 'Blog', 'bplive' );
} else {
	$bpl_title = 'Latest <span class="text-grad">Insights</span>';
	$bpl_lead  = __( 'Expert analysis, industry trends and practical guides on marketing, automation and software.', 'bplive' );
	$bpl_eye   = __( 'Blog', 'bplive' );
}

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => $bpl_eye,
		'title'   => $bpl_title,
		'lead'    => $bpl_lead,
		'actions' => false,
	)
);
?>
<section class="section-tight" style="padding-top:0">
	<div class="container">
		<div class="toolbar" data-reveal>
			<form class="search-wrapper" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
				<label class="screen-reader-text" for="bp-blog-search"><?php esc_html_e( 'Search articles', 'bplive' ); ?></label>
				<input type="search" id="bp-blog-search" class="search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles...', 'bplive' ); ?>">
			</form>
			<?php
			$bpl_cats = get_categories(
				array(
					'hide_empty' => true,
					'number'     => 6,
					'orderby'    => 'count',
					'order'      => 'DESC',
				)
			);
			if ( count( $bpl_cats ) > 1 ) :
				$bpl_blog_url = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' );
				?>
				<nav class="cat-filter" aria-label="<?php esc_attr_e( 'Categories', 'bplive' ); ?>">
					<a href="<?php echo esc_url( $bpl_blog_url ); ?>" class="<?php echo is_home() ? 'is-active' : ''; ?>"><?php esc_html_e( 'All', 'bplive' ); ?></a>
					<?php foreach ( $bpl_cats as $bpl_cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $bpl_cat ) ); ?>" class="<?php echo is_category( $bpl_cat->term_id ) ? 'is-active' : ''; ?>"><?php echo esc_html( $bpl_cat->name ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php
				$bpl_i = 0;
				while ( have_posts() ) :
					the_post();
					$bpl_cat = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'item-card' ); ?> data-reveal style="--d:<?php echo esc_attr( ( $bpl_i++ % 3 ) * 0.08 ); ?>s">
						<a class="item-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'bpl-card', array( 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<div class="thumb-placeholder"><i class="fas fa-newspaper"></i></div>
							<?php endif; ?>
							<?php if ( $bpl_cat ) : ?>
								<span class="item-badge"><?php echo esc_html( $bpl_cat[0]->name ); ?></span>
							<?php endif; ?>
						</a>
						<div class="item-body">
							<div class="item-meta">
								<span><?php echo esc_html( get_the_date() ); ?></span>
								<?php if ( get_the_author() ) : ?><span><?php the_author(); ?></span><?php endif; ?>
							</div>
							<h2 class="item-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="item-desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
							<a href="<?php the_permalink(); ?>" class="item-link"><?php esc_html_e( 'Read article', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => '&larr;<span class="screen-reader-text">' . __( 'Previous', 'bplive' ) . '</span>',
					'next_text' => '<span class="screen-reader-text">' . __( 'Next', 'bplive' ) . '</span>&rarr;',
				)
			);
			?>
		<?php else : ?>
			<div class="empty-state">
				<i class="fas fa-pen-nib" aria-hidden="true"></i>
				<p><?php echo is_search() ? esc_html__( 'No articles found. Try a different search.', 'bplive' ) : esc_html__( 'No articles published yet. Check back soon!', 'bplive' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta-band' );
get_footer();

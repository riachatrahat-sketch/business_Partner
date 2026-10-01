<?php
/**
 * Default page (any page without a special template).
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'title'   => esc_html( get_the_title() ),
			'actions' => false,
		)
	);
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'bp-page-wrap' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="bp-page-thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>
		<div class="entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;

get_footer();

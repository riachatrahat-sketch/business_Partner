<?php
/**
 * "Two ways to work with us".
 *
 * @package bplive
 */

$bpl_plans = bpl_plans();
?>
<section class="section section-white" id="how-we-work">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow" data-reveal><?php esc_html_e( 'How we work', 'bplive' ); ?></span>
			<h2 class="h2" data-reveal style="--d:.08s">Two Simple Ways to <span class="text-grad">Work With Us</span></h2>
			<p class="lead" data-reveal style="--d:.16s"><?php esc_html_e( 'Hire a full team for a fixed monthly price, or give us one project and get it delivered.', 'bplive' ); ?></p>
		</div>

		<div class="ways grid grid-2">
			<article class="way-card way-team" data-reveal>
				<div class="way-top">
					<span class="icon-tile"><i class="fas fa-people-group" aria-hidden="true"></i></span>
					<span class="way-tag"><?php esc_html_e( 'Monthly', 'bplive' ); ?></span>
				</div>
				<h3 class="h3"><?php esc_html_e( 'Hire a dedicated team', 'bplive' ); ?></h3>
				<p><?php echo esc_html( sprintf( 'A managed team of %s professionals for marketing, ads, SEO, video, design, CRM and admin.', bpl_opt( 'plan_people' ) ) ); ?></p>
				<div class="way-price"><span><?php esc_html_e( 'From', 'bplive' ); ?></span> <strong><?php echo esc_html( $bpl_plans[0]['price'] ); ?></strong><small>/<?php esc_html_e( 'month', 'bplive' ); ?></small></div>
				<ul class="check-list">
					<li><?php esc_html_e( '9 roles in one team', 'bplive' ); ?></li>
					<li><?php esc_html_e( 'Project manager included', 'bplive' ); ?></li>
					<li><?php esc_html_e( 'Weekly performance reports', 'bplive' ); ?></li>
				</ul>
				<a class="btn btn-accent" href="<?php echo esc_url( bpl_page_url( 'hire-us' ) ); ?>"><?php esc_html_e( 'See team plans', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			</article>

			<article class="way-card way-project" data-reveal style="--d:.1s">
				<div class="way-top">
					<span class="icon-tile"><i class="fas fa-rocket" aria-hidden="true"></i></span>
					<span class="way-tag"><?php esc_html_e( 'One-time', 'bplive' ); ?></span>
				</div>
				<h3 class="h3"><?php esc_html_e( 'Start a project', 'bplive' ); ?></h3>
				<p><?php esc_html_e( 'Websites, mobile apps and custom software, designed, built and launched for you.', 'bplive' ); ?></p>
				<div class="way-price"><span><?php esc_html_e( 'From', 'bplive' ); ?></span> <strong><?php echo esc_html( bpl_opt( 'price_web' ) ); ?></strong><small>/<?php esc_html_e( 'project', 'bplive' ); ?></small></div>
				<ul class="check-list">
					<li><?php esc_html_e( 'Website, app or custom software', 'bplive' ); ?></li>
					<li><?php esc_html_e( 'Clear quote before we start', 'bplive' ); ?></li>
					<li><?php esc_html_e( 'Built for speed and conversions', 'bplive' ); ?></li>
				</ul>
				<a class="btn btn-ghost" href="<?php echo esc_url( bpl_page_url( 'start-a-project' ) ); ?>"><?php esc_html_e( 'Start a project', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			</article>
		</div>
	</div>
</section>

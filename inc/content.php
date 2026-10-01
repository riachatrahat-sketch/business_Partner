<?php
/**
 * Site content used by several pages (services, plans, process, FAQ, niches).
 * Edit the text here if your offer changes. Prices & hours are in the Customizer.
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The roles inside a dedicated team.
 *
 * @return array[]
 */
function bpl_team_roles() {
	return array(
		array(
			'icon'  => 'fas fa-code',
			'title' => 'CRM & Web Development',
			'desc'  => 'Websites, funnels and CRM set-up that capture every lead and follow up automatically.',
			'tags'  => array( 'GoHighLevel', 'Funnels', 'Membership portals', 'AI chatbots' ),
		),
		array(
			'icon'  => 'fas fa-bullhorn',
			'title' => 'Media Buying',
			'desc'  => 'Paid ads that bring new customers, tested and reported every week.',
			'tags'  => array( 'Facebook', 'Google', 'TikTok', 'YouTube' ),
		),
		array(
			'icon'  => 'fas fa-magnifying-glass-chart',
			'title' => 'SEO',
			'desc'  => 'Get found on Google and Maps when customers search for what you sell.',
			'tags'  => array( 'Local SEO', 'On-page', 'Backlinks', 'Reviews' ),
		),
		array(
			'icon'  => 'fas fa-hashtag',
			'title' => 'Social Media Management',
			'desc'  => 'A content calendar planned a month ahead, so every important date is covered.',
			'tags'  => array( 'Calendar', 'Posting', 'Community' ),
		),
		array(
			'icon'  => 'fas fa-headset',
			'title' => 'Appointment Setting',
			'desc'  => 'Fast follow-up by call, SMS, email and Messenger that turns leads into booked calls.',
			'tags'  => array( 'Speed to lead', 'Nurture', 'Outreach' ),
		),
		array(
			'icon'  => 'fas fa-film',
			'title' => 'Video Editing',
			'desc'  => 'Long videos cut into short clips and reels to grow your organic reach.',
			'tags'  => array( 'Reels', 'Shorts', 'Ad creatives' ),
		),
		array(
			'icon'  => 'fas fa-pen-nib',
			'title' => 'Graphic Design',
			'desc'  => 'Scroll-stopping graphics for ads, social media, websites and UI/UX.',
			'tags'  => array( 'Ads', 'Social', 'UI/UX' ),
		),
		array(
			'icon'  => 'fas fa-table-list',
			'title' => 'Data Entry & Admin',
			'desc'  => 'Lead research, CRM clean-up and the admin work that eats your day.',
			'tags'  => array( 'Lead lists', 'CRM hygiene', 'Admin' ),
		),
		array(
			'icon'  => 'fas fa-user-tie',
			'title' => 'Project Manager',
			'desc'  => 'One person who runs the team for you and reports every week. Included free.',
			'tags'  => array( 'Bonus', 'Weekly reports' ),
			'bonus' => true,
		),
	);
}

/**
 * One-time project types.
 *
 * @return array[]
 */
function bpl_project_types() {
	return array(
		array(
			'key'      => 'web',
			'icon'     => 'fas fa-globe',
			'title'    => 'Website Development',
			'price'    => bpl_opt( 'price_web' ),
			'desc'     => 'Fast, modern websites built to turn visitors into customers.',
			'features' => array( 'Landing pages & business sites', 'SEO-ready', 'CMS & e-commerce', 'Mobile-first design' ),
		),
		array(
			'key'      => 'app',
			'icon'     => 'fas fa-mobile-screen',
			'title'    => 'App Development',
			'price'    => bpl_opt( 'price_app' ),
			'desc'     => 'iOS & Android apps built with Flutter, one codebase for both.',
			'features' => array( 'Flutter', 'Firebase', 'Push notifications', 'Offline support' ),
		),
		array(
			'key'      => 'software',
			'icon'     => 'fas fa-gears',
			'title'    => 'Custom Software',
			'price'    => bpl_opt( 'price_software' ),
			'desc'     => 'Software built around how your business actually works.',
			'features' => array( 'SaaS platforms', 'APIs & integrations', 'Cloud infrastructure', 'Dashboards & analytics' ),
		),
	);
}

/**
 * Monthly plans (numbers come from the Customizer).
 *
 * @return array[]
 */
function bpl_plans() {
	$people = bpl_opt( 'plan_people' );
	return array(
		array(
			'name'     => 'Starter',
			'price'    => bpl_opt( 'plan_starter_price' ),
			'hours'    => bpl_opt( 'plan_starter_hours' ),
			'people'   => $people,
			'desc'     => 'For owners who want help with the basics every day.',
			'featured' => false,
		),
		array(
			'name'     => 'Expansion',
			'price'    => bpl_opt( 'plan_expansion_price' ),
			'hours'    => bpl_opt( 'plan_expansion_hours' ),
			'people'   => $people,
			'desc'     => 'For growing businesses that need steady output.',
			'featured' => false,
		),
		array(
			'name'     => 'Growth',
			'price'    => bpl_opt( 'plan_growth_price' ),
			'hours'    => bpl_opt( 'plan_growth_hours' ),
			'people'   => $people,
			'desc'     => 'A full-time team working on your business all day.',
			'featured' => true,
		),
	);
}

/**
 * What every plan includes.
 *
 * @return string[]
 */
function bpl_plan_includes() {
	return array(
		'Marketing, video editing, operations & technical team',
		'Fully managed by us',
		'Dedicated project manager (bonus)',
		'Weekly performance reports',
		'Work tracked in Slack & ClickUp',
		'Monday to Friday',
	);
}

/**
 * The 4-step process.
 *
 * @return array[]
 */
function bpl_process_steps() {
	return array(
		array(
			'icon'  => 'fab fa-whatsapp',
			'title' => 'Discovery call',
			'desc'  => 'Tell us about your business and goals on a quick call or WhatsApp.',
		),
		array(
			'icon'  => 'fas fa-file-signature',
			'title' => 'Sign up',
			'desc'  => 'Pick a plan or a project. We set up your team and tools.',
		),
		array(
			'icon'  => 'fas fa-list-check',
			'title' => 'Assign tasks',
			'desc'  => 'Send work to your team. Your project manager keeps it moving.',
		),
		array(
			'icon'  => 'fab fa-slack',
			'title' => 'Track everything',
			'desc'  => 'See progress in Slack & ClickUp and get a report every week.',
		),
	);
}

/**
 * Who we help.
 *
 * @return array[]
 */
function bpl_niches() {
	return array(
		array( 'fas fa-stethoscope', 'Healthcare & clinics', 'Med spas, dental and private clinics: fast follow-up, recalls and reviews.', 'for-healthcare' ),
		array( 'fas fa-chalkboard-user', 'Coaches & creators', 'Clips, funnels, DM setting and community set-up.', 'for-coaches' ),
		array( 'fas fa-graduation-cap', 'Education', 'Admissions marketing, enquiry follow-up and admin.', 'for-education' ),
		array( 'fas fa-screwdriver-wrench', 'Home services', 'Roofing, HVAC, plumbing, cleaning: never miss a call again.', 'for-home-services' ),
		array( 'fas fa-bullseye', 'Marketing agencies', 'White-label team so you can take on more clients.', 'for-agencies' ),
		array( 'fas fa-dumbbell', 'Gyms & fitness', 'Fast lead follow-up and member retention.', 'for-gyms' ),
		array( 'fas fa-house', 'Real estate', 'Long-term follow-up and listing videos.', 'for-real-estate' ),
		array( 'fas fa-bag-shopping', 'E-commerce', 'Ad creatives, product content and support.', 'for-ecommerce' ),
	);
}

/**
 * FAQ.
 *
 * @return array[]
 */
function bpl_faqs() {
	return array(
		array( 'What do I get with a monthly plan?', 'A dedicated team of ' . bpl_opt( 'plan_people' ) . ' professionals covering marketing, ads, SEO, social media, video, design, CRM and admin, plus a project manager at no extra cost. Plans differ only in hours per day.' ),
		array( 'What is the difference between the plans?', 'Starter gives you ' . bpl_opt( 'plan_starter_hours' ) . ' hours of work per day, Expansion ' . bpl_opt( 'plan_expansion_hours' ) . ' hours and Growth ' . bpl_opt( 'plan_growth_hours' ) . ' hours, Monday to Friday. The team and services are the same.' ),
		array( 'How do I talk to my team?', 'Through Slack for messages and ClickUp for tasks. Your project manager is your single point of contact and sends a performance report every week.' ),
		array( 'Do you also do one-time projects?', 'Yes. Websites start from ' . bpl_opt( 'price_web' ) . ', apps from ' . bpl_opt( 'price_app' ) . ' and custom software from ' . bpl_opt( 'price_software' ) . '. Book a call and we will quote your project.' ),
		array( 'How do I get started?', 'Book a free discovery call. We learn about your business, you pick a plan or project, and your team starts on the tasks you assign.' ),
		array( 'Do I need to manage the team myself?', 'No. The team is fully managed by us. You tell your project manager what you need; they assign the work and check the quality.' ),
	);
}

/**
 * Tools shown in the marquee.
 *
 * @return array[]
 */
function bpl_tools() {
	return array(
		array( 'fas fa-bolt', 'GoHighLevel' ),
		array( 'fab fa-meta', 'Meta Ads' ),
		array( 'fab fa-google', 'Google Ads' ),
		array( 'fab fa-tiktok', 'TikTok Ads' ),
		array( 'fab fa-youtube', 'YouTube' ),
		array( 'fab fa-shopify', 'Shopify' ),
		array( 'fab fa-wordpress', 'WordPress' ),
		array( 'fab fa-slack', 'Slack' ),
		array( 'fas fa-circle-check', 'ClickUp' ),
		array( 'fab fa-figma', 'Figma' ),
		array( 'fas fa-wand-magic-sparkles', 'Canva' ),
		array( 'fab fa-apple', 'iOS' ),
		array( 'fab fa-android', 'Android' ),
	);
}

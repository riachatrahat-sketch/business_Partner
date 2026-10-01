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
			'icon'  => 'fas fa-handshake',
			'title' => 'Sales Closing',
			'desc'  => 'A closer who takes your booked sales calls, follows up every proposal and turns leads into paying clients.',
			'tags'  => array( 'Sales calls', 'Follow-up', 'Close-rate reports' ),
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
			'desc'     => 'Part-time: 2 hours a day for one job, like calling every new lead or editing your daily videos.',
			'featured' => false,
		),
		array(
			'name'     => 'Expansion',
			'price'    => bpl_opt( 'plan_expansion_price' ),
			'hours'    => bpl_opt( 'plan_expansion_hours' ),
			'people'   => $people,
			'desc'     => 'Half-day: enough for one role plus extra tasks, or two roles working side by side.',
			'featured' => false,
		),
		array(
			'name'     => 'Growth',
			'price'    => bpl_opt( 'plan_growth_price' ),
			'hours'    => bpl_opt( 'plan_growth_hours' ),
			'people'   => $people,
			'desc'     => 'Full-time: a trained employee working only on your business, all day.',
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
		'Pick the role: editor, setter, closer or any other',
		'Hired, trained and managed by us',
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
			'desc'  => 'Pick the role and the hours. We match a trained employee and set up your tools.',
		),
		array(
			'icon'  => 'fas fa-list-check',
			'title' => 'Assign tasks',
			'desc'  => 'Give your employee tasks. Your project manager checks the quality.',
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
	$hours = (int) bpl_opt( 'plan_starter_hours' );
	return array(
		array( 'What exactly do I get for ' . bpl_opt( 'plan_starter_price' ) . ' a month?', $hours . ' hours of work every weekday, about ' . bpl_monthly_hours( $hours ) . ' hours a month, from a trained employee in the role you choose. We hire, train and manage them, a project manager checks the quality, and you get a report every Friday.' ),
		array( 'Which roles can I hire?', 'The most popular are video editors, appointment setters and sales closers. You can also hire a media buyer, SEO, social media manager, graphic designer, CRM and web developer or admin assistant, or mix several roles in one plan.' ),
		array( 'What is the difference between the plans?', 'Only the hours. Starter is ' . bpl_opt( 'plan_starter_hours' ) . ' hours a day, Expansion ' . bpl_opt( 'plan_expansion_hours' ) . ' hours and Growth ' . bpl_opt( 'plan_growth_hours' ) . ' hours, Monday to Friday. Every plan includes the project manager and weekly reports.' ),
		array( 'Who hires and trains the employee?', 'We do. You never post a job, interview or train anyone. You give the tasks; we make sure they get done well.' ),
		array( 'How do I talk to my employee?', 'Through Slack for messages and ClickUp for tasks. Your project manager is your single point of contact and sends a performance report every week.' ),
		array( 'Do you also do one-time projects?', 'Yes. Websites start from ' . bpl_opt( 'price_web' ) . ', apps from ' . bpl_opt( 'price_app' ) . ' and custom software from ' . bpl_opt( 'price_software' ) . '. Book a call and we will quote your project.' ),
	);
}

/**
 * About how many working hours a month a daily plan gives (Mon–Fri, ~21.7 days).
 *
 * @param int $per_day Hours per day.
 * @return int
 */
function bpl_monthly_hours( $per_day ) {
	return (int) round( (float) $per_day * 21.7 );
}

/**
 * The three most-hired roles (Home "Most hired" section).
 *
 * @return array[]
 */
function bpl_hot_roles() {
	return array(
		array(
			'icon'    => 'fas fa-film',
			'role'    => 'Video Editor',
			'need'    => 'You record videos but never have time to edit and post them.',
			'does'    => array( 'Cuts long videos into Reels, Shorts and TikToks', 'Adds captions, hooks, music and thumbnails', 'Edits ad creatives and testimonials', 'Delivers on a daily or weekly schedule' ),
			'result'  => 'Your content goes out every week without you touching an editor.',
		),
		array(
			'icon'    => 'fas fa-headset',
			'role'    => 'Appointment Setter',
			'need'    => 'New leads wait hours for a reply and go cold.',
			'does'    => array( 'Calls and texts every new lead fast', 'Qualifies them with your questions', 'Books calls straight into your calendar', 'Follows up no-shows and old leads' ),
			'result'  => 'More of your leads turn into booked calls.',
			'hot'     => true,
		),
		array(
			'icon'    => 'fas fa-handshake',
			'role'    => 'Sales Closer',
			'need'    => 'Your calendar has sales calls, but you are too busy to take them all.',
			'does'    => array( 'Takes the sales calls your setter books', 'Uses your script, offer and prices', 'Follows up every open proposal', 'Reports close rate every week' ),
			'result'  => 'More booked calls become paying clients, without you on every call.',
		),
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

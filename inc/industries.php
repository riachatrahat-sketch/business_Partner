<?php
/**
 * Industry (niche) landing pages: Coaches, Healthcare, Education.
 * Each page shows how the same BP team and plans work for that industry.
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Industry pages. key => data.
 *
 * Page slugs: for-coaches, for-healthcare, for-education.
 *
 * @return array
 */
function bpl_industries() {
	return array(

		/* ---------------------------------------------------------------
		 * Coaches & course creators
		 * ------------------------------------------------------------- */
		'coaches'    => array(
			'slug'    => 'for-coaches',
			'name'    => 'Coaches & Creators',
			'icon'    => 'fas fa-chalkboard-user',
			'eyebrow' => 'For coaches & course creators',
			'title'   => 'You Coach. <span class="text-grad">We Run the Rest.</span>',
			'lead'    => 'Your clips, funnels, DMs and admin handled by one managed team, so your hours go to clients, content and calls.',
			'chips'   => array( 'Business & life coaches', 'Course creators', 'Consultants', 'Community & membership owners' ),
			'pains'   => array(
				array( 'fas fa-video-slash', 'Your best content is posted once and forgotten', 'Podcasts, lives and webinars hold dozens of clips, but nobody has time to cut them.' ),
				array( 'fas fa-comment-slash', 'Leads go cold in your DMs', 'People ask about your offer, and by the time you reply a day later they have moved on.' ),
				array( 'fas fa-plug-circle-xmark', 'Tech eats your week', 'Funnels, email sequences, payment links and your community set-up keep needing fixes.' ),
			),
			'roles_head' => 'Your Team, Set Up for <span class="text-grad">Coaching</span>',
			'roles'   => array(
				array( 'fas fa-film', 'Video Editing', array( 'Every podcast, live and webinar cut into Reels, Shorts and TikToks', 'Captions, hooks and thumbnails', 'Clean edits for course lessons' ) ),
				array( 'fas fa-headset', 'Appointment Setting', array( 'Fast replies to DMs, comments and form leads', 'Qualify people before they reach your calendar', 'Book discovery calls and send reminders' ) ),
				array( 'fas fa-code', 'Funnels & CRM', array( 'Opt-in pages, webinar and sales funnels', 'Email and SMS follow-up sequences', 'Skool, Kajabi or GoHighLevel set-up' ) ),
				array( 'fas fa-hashtag', 'Social Media', array( 'A month of content planned ahead', 'Posting, story polls and comment replies', 'Repurpose one idea across every platform' ) ),
				array( 'fas fa-bullhorn', 'Media Buying', array( 'Meta and YouTube ads to your webinar or lead magnet', 'New ad versions tested every week', 'Cost per lead and per call in your report' ) ),
				array( 'fas fa-pen-nib', 'Graphic Design', array( 'Lead magnets, workbooks and slide decks', 'Carousels and quote graphics', 'Course and community branding' ) ),
				array( 'fas fa-magnifying-glass-chart', 'SEO', array( 'YouTube titles, descriptions and tags', 'Blog posts from your videos', 'A website that ranks for your topic' ) ),
				array( 'fas fa-table-list', 'Admin & Support', array( 'Client onboarding and scheduling', 'Inbox and community moderation', 'Student support questions answered' ) ),
			),
			'week'    => array(
				array( 'Mon', 'You record one podcast episode', 'The editor turns it into 5 short clips with captions.' ),
				array( 'Tue', 'Designer makes the graphics', 'Thumbnails, a carousel and a quote post from the same episode.' ),
				array( 'Wed', 'Setter works your DMs', 'Every new message answered and qualified leads booked on your calendar.' ),
				array( 'Thu', 'Funnel gets an upgrade', 'A new webinar page and reminder emails go live.' ),
				array( 'Fri', 'You get the report', 'Leads, booked calls and posts published, in one message.' ),
			),
			'plan_tip' => 'Most solo coaches start on Starter or Expansion. In launch months, move up to Growth for more hours.',
			'projects' => array(
				array( 'fas fa-globe', 'web', 'Coaching website', 'A personal brand site with booking, payments and a lead magnet.' ),
				array( 'fas fa-mobile-screen', 'app', 'Your own course or community app', 'Your lessons and community in a branded iOS and Android app.' ),
				array( 'fas fa-gears', 'software', 'Client portal', 'Programs, check-ins and client progress in one place.' ),
			),
			'note'    => array(),
			'faqs'    => array(
				array( 'Can you work in Kajabi, Skool, GoHighLevel or ClickFunnels?', 'Yes. Your team works inside the tools you already use. If you are not set up yet, we recommend a simple stack on the discovery call.' ),
				array( 'Will your setters make income promises to my leads?', 'No. Scripts are written with you, and we never promise results or use fake testimonials. That keeps your brand and your payment accounts safe.' ),
				array( 'Who owns the content and the accounts?', 'You do. We work in your accounts, and every file, video and funnel stays yours.' ),
				array( 'Can you help with a launch?', 'Yes. Tell your project manager the launch date and we plan the clips, emails, ads and setter hours around it. Many coaches move to a bigger plan for launch months.' ),
			),
		),

		/* ---------------------------------------------------------------
		 * Healthcare: clinics, med spas, dental
		 * ------------------------------------------------------------- */
		'healthcare' => array(
			'slug'    => 'for-healthcare',
			'name'    => 'Healthcare & Clinics',
			'icon'    => 'fas fa-stethoscope',
			'eyebrow' => 'For clinics, med spas & dental practices',
			'title'   => 'More Booked Appointments. <span class="text-grad">Less Front-Desk Stress.</span>',
			'lead'    => 'A managed team that follows up every new enquiry, keeps your calendar full and brings patients back, while your staff focus on care.',
			'chips'   => array( 'Med spas', 'Dental practices', 'Physio & chiropractic', 'Private clinics' ),
			'pains'   => array(
				array( 'fas fa-phone-slash', 'Missed calls become lost patients', 'When the front desk is busy, new-patient calls and web forms wait until it is too late.' ),
				array( 'fas fa-calendar-xmark', 'Patients forget to come back', 'Recalls, rebookings and unfinished treatment plans slip through the cracks.' ),
				array( 'fas fa-user-clock', 'Marketing has no owner', 'Posts, ads and review requests only happen when someone finds a spare hour.' ),
			),
			'roles_head' => 'Your Team, Set Up for <span class="text-grad">Your Practice</span>',
			'roles'   => array(
				array( 'fas fa-headset', 'Appointment Setting', array( 'Call back and text every new enquiry fast', 'Book consultations into your calendar', 'Confirmations, reminders and filled cancellations' ) ),
				array( 'fas fa-code', 'CRM & Automation', array( 'Missed-call text back', 'Recall and rebooking reminders', 'Online booking and membership follow-up' ) ),
				array( 'fas fa-magnifying-glass-chart', 'Local SEO & Reviews', array( 'Google Business Profile kept up to date', 'Review requests after every visit', 'Treatment pages that rank in your area' ) ),
				array( 'fas fa-bullhorn', 'Media Buying', array( 'Google and Meta ads for new patients', 'Campaigns for one treatment at a time', 'Cost per booking in your weekly report' ) ),
				array( 'fas fa-hashtag', 'Social Media', array( 'Treatment explainers and patient education', 'Team introductions and clinic news', 'Offers and seasonal campaigns' ) ),
				array( 'fas fa-film', 'Video Editing', array( 'Short treatment and FAQ videos', 'Doctor and team intro reels', 'Clips for ads and your website' ) ),
				array( 'fas fa-pen-nib', 'Graphic Design', array( 'Promo graphics and price menus', 'In-clinic posters and leaflets', 'Website and ad visuals' ) ),
				array( 'fas fa-table-list', 'Admin & Reporting', array( 'Lead tracking in your CRM', 'Weekly booking and source reports', 'Non-clinical admin tasks' ) ),
			),
			'week'    => array(
				array( 'Mon', 'Weekend enquiries followed up', 'Every form and missed call from the weekend gets a call or text back.' ),
				array( 'Tue', 'Recall messages go out', 'Patients due for a check-up or follow-up get a reminder to book.' ),
				array( 'Wed', 'New videos scheduled', 'Two treatment reels edited and planned for the week.' ),
				array( 'Thu', 'Ads checked and improved', 'Best-performing treatments get more budget, weak ads are replaced.' ),
				array( 'Fri', 'Reviews and report', 'Review requests sent and your weekly bookings report delivered.' ),
			),
			'plan_tip' => 'A single-location practice usually starts on Expansion. Growth gives you near full-day follow-up cover.',
			'projects' => array(
				array( 'fas fa-globe', 'web', 'Clinic website with online booking', 'Treatment pages, prices and booking in one fast, mobile-first site.' ),
				array( 'fas fa-mobile-screen', 'app', 'Patient app', 'Bookings, reminders and memberships in your own app.' ),
				array( 'fas fa-gears', 'software', 'Practice tools', 'Intake forms, dashboards and integrations with the software you use.' ),
			),
			'note'    => array(
				'icon'  => 'fas fa-shield-heart',
				'title' => 'Patient privacy comes first',
				'text'  => 'Your team handles marketing, scheduling and non-clinical admin. They work only inside your own systems with the access you give, never download patient data, and never give medical advice. We agree on privacy rules with you before work starts.',
			),
			'faqs'    => array(
				array( 'Does your team give medical advice?', 'No. Your team handles marketing, bookings and admin. Clinical questions always go to your own staff.' ),
				array( 'Can you work with our booking or practice software?', 'In most cases, yes. Your team works inside the tools you already use. Tell us what you use on the discovery call and we will confirm.' ),
				array( 'How do you protect patient information?', 'We work only in your systems with the access you choose, nothing is downloaded or kept on personal devices, and we agree on privacy rules before we start. If your country requires a specific agreement, raise it on the call.' ),
				array( 'Do you follow advertising rules for healthcare?', 'Yes. We write ads and posts to follow the rules in your country, with no fake reviews and no misleading claims or before-and-after promises.' ),
			),
		),

		/* ---------------------------------------------------------------
		 * Education: schools, academies, tutoring
		 * ------------------------------------------------------------- */
		'education'  => array(
			'slug'    => 'for-education',
			'name'    => 'Education',
			'icon'    => 'fas fa-graduation-cap',
			'eyebrow' => 'For schools, academies & tutoring centres',
			'title'   => 'Fill Every Batch. <span class="text-grad">Keep Parents in the Loop.</span>',
			'lead'    => 'A managed team that runs your admissions marketing, answers every enquiry fast and takes the admin off your desk, so your teachers can teach.',
			'chips'   => array( 'Coaching & tutoring centres', 'Online academies', 'Language & skills institutes', 'Private schools' ),
			'pains'   => array(
				array( 'fas fa-inbox', 'Admission season floods your inbox', 'Calls, messages and forms pile up faster than your office can answer them.' ),
				array( 'fas fa-eye-slash', 'Great courses, but nobody sees them', 'Parents and students search online, and your institute does not show up.' ),
				array( 'fas fa-folder-open', 'Admin takes over the day', 'Registrations, fee reminders, timetables and certificates keep your staff busy.' ),
			),
			'roles_head' => 'Your Team, Set Up for <span class="text-grad">Admissions</span>',
			'roles'   => array(
				array( 'fas fa-headset', 'Admissions Follow-up', array( 'Reply to every enquiry the same day', 'Book campus visits and demo classes', 'Follow up until the student enrols' ) ),
				array( 'fas fa-bullhorn', 'Media Buying', array( 'Admission-season ads on Meta, Google and YouTube', 'Separate campaigns for each course', 'Cost per enquiry in your weekly report' ) ),
				array( 'fas fa-magnifying-glass-chart', 'SEO', array( 'A page for every course that ranks', 'Google Business Profile and reviews', 'Show up for "near me" searches' ) ),
				array( 'fas fa-hashtag', 'Social Media', array( 'Study tips and course highlights', 'Event and achievement posts, with permission', 'Replies to comments and messages' ) ),
				array( 'fas fa-film', 'Video Editing', array( 'Demo-class clips and course trailers', 'Teacher introduction videos', 'Recorded lessons cleaned up' ) ),
				array( 'fas fa-code', 'Web, CRM & LMS', array( 'Online admission forms and enquiry pipeline', 'Automatic email and WhatsApp reminders', 'LMS set-up: Moodle, Google Classroom, Teachable' ) ),
				array( 'fas fa-pen-nib', 'Graphic Design', array( 'Brochures, banners and prospectus', 'Course posters and social graphics', 'Certificates and notice templates' ) ),
				array( 'fas fa-table-list', 'Admin & Data', array( 'Student records and attendance data', 'Fee reminders and timetables', 'Certificates prepared for printing' ) ),
			),
			'week'    => array(
				array( 'Mon', 'Weekend enquiries answered', 'Every parent and student who asked gets a reply, and demo classes are booked.' ),
				array( 'Tue', 'A course trailer is ready', 'A one-minute video for your most popular course, cut for Reels and YouTube.' ),
				array( 'Wed', 'Admission ads refreshed', 'New ad versions for the courses with open seats.' ),
				array( 'Thu', 'Admin day', 'Fee reminders sent and attendance data updated.' ),
				array( 'Fri', 'You get the report', 'Enquiries, visits booked and enrolments, in one message.' ),
			),
			'plan_tip' => 'Many institutes start on Starter and move to Growth for the months before admissions open.',
			'projects' => array(
				array( 'fas fa-globe', 'web', 'School or academy website', 'Course pages, online admission and fee details in one site.' ),
				array( 'fas fa-mobile-screen', 'app', 'Student & parent app', 'Notices, class routines, results and fee reminders on every phone.' ),
				array( 'fas fa-gears', 'software', 'Management system', 'Attendance, fees, exams and results in one dashboard.' ),
			),
			'note'    => array(
				'icon'  => 'fas fa-user-shield',
				'title' => 'Student data stays safe',
				'text'  => 'Your team works only in your systems with the access you give, keeps student information off personal devices, and uses photos or results of students only with your permission.',
			),
			'faqs'    => array(
				array( 'Can we get more help during admission season?', 'Yes. Move to a plan with more hours for those months and come back down after. Your project manager plans the season with you.' ),
				array( 'Do you work with our LMS or school software?', 'Your team works inside the tools you already use. If you do not have an LMS yet, we can set up Moodle, Google Classroom or Teachable for you.' ),
				array( 'Will you talk to parents directly?', 'Yes, if you want us to. We reply to enquiries in your name using answers you approve, and pass anything sensitive to your office.' ),
				array( 'Can you build our school app or management software?', 'Yes. Apps start from ' . bpl_opt( 'price_app' ) . ' and custom software from ' . bpl_opt( 'price_software' ) . '. Book a call and we will quote your project.' ),
			),
		),
	);
}

/**
 * Industry key for a page slug (or '').
 *
 * @param string $slug Page slug.
 * @return string
 */
function bpl_industry_key_for_slug( $slug ) {
	foreach ( bpl_industries() as $key => $ind ) {
		if ( $ind['slug'] === $slug ) {
			return $key;
		}
	}
	return '';
}

/**
 * Industry pages for setup: slug => [ title, template ].
 *
 * @return array
 */
function bpl_industry_pages() {
	return array(
		'for-coaches'    => array( 'For Coaches', 'page-templates/template-for-coaches.php' ),
		'for-healthcare' => array( 'For Healthcare', 'page-templates/template-for-healthcare.php' ),
		'for-education'  => array( 'For Education', 'page-templates/template-for-education.php' ),
	);
}

/**
 * Create the industry pages once on sites that already ran setup (theme update).
 */
function bpl_create_industry_pages() {
	if ( get_option( 'bpl_industry_pages_done' ) ) {
		return;
	}
	update_option( 'bpl_industry_pages_done', 1 );

	foreach ( bpl_industry_pages() as $slug => $info ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_title'   => $info[0],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', $info[1] );
		}
	}
}
add_action( 'admin_init', 'bpl_create_industry_pages' );
add_action( 'after_switch_theme', 'bpl_create_industry_pages', 30 );

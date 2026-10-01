<?php
/**
 * Industry (niche) landing pages.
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
 * Page slugs: for-coaches, for-healthcare, for-education, for-home-services,
 * for-agencies, for-gyms, for-real-estate, for-ecommerce.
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
				array( 'fas fa-handshake', 'Sales Closer', array( 'Takes your booked discovery calls', 'Uses your script and offer, never income promises', 'Follows up every open proposal' ) ),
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
		/* ---------------------------------------------------------------
		 * Home services
		 * ------------------------------------------------------------- */
		'home-services' => array(
			'slug'    => 'for-home-services',
			'name'    => 'Home Services',
			'icon'    => 'fas fa-screwdriver-wrench',
			'eyebrow' => 'For HVAC, plumbing, roofing, cleaning & solar',
			'title'   => 'Never Miss <span class="text-grad">Another Job.</span>',
			'lead'    => 'While you are on the roof or under the sink, your team answers every lead, books the job and asks for the review.',
			'chips'   => array( 'HVAC', 'Plumbing', 'Roofing', 'Cleaning', 'Solar & electrical' ),
			'pains'   => array(
				array( 'fas fa-phone-slash', 'Calls ring out while you are on a job', 'A homeowner with a leak calls the next company on Google if nobody picks up.' ),
				array( 'fas fa-file-invoice-dollar', 'Quotes go out and nobody follows up', 'Estimates sit in inboxes and the customer forgets who came round.' ),
				array( 'fas fa-star-half-stroke', 'Competitors have more reviews', 'Happy customers rarely leave a review unless someone asks them.' ),
			),
			'roles_head' => 'Your Team, Set Up for <span class="text-grad">the Trades</span>',
			'roles'   => array(
				array( 'fas fa-headset', 'Appointment Setting', array( 'Call back and text every new lead fast', 'Book jobs and estimates into your calendar', 'Follow up every quote until yes or no' ) ),
				array( 'fas fa-code', 'CRM & Automation', array( 'Missed-call text back', 'Quote follow-up and job reminders', 'GoHighLevel, Jobber or ServiceTitan set-up' ) ),
				array( 'fas fa-magnifying-glass-chart', 'Local SEO & Reviews', array( 'Google Business Profile kept active', 'Review request after every job', 'Service-area pages that rank' ) ),
				array( 'fas fa-bullhorn', 'Media Buying', array( 'Google Local Services and search ads', 'Facebook ads for seasonal offers', 'Cost per booked job in your report' ) ),
				array( 'fas fa-hashtag', 'Social Media', array( 'Before-and-after job posts', 'Seasonal tips and offers', 'Replies to comments and messages' ) ),
				array( 'fas fa-film', 'Video Editing', array( 'Job-site clips turned into Reels', 'Team and truck intro videos', 'Short ads from your phone footage' ) ),
				array( 'fas fa-handshake', 'Sales Closer', array( 'Follows up big-ticket quotes', 'Answers questions and handles objections', 'Books the start date' ) ),
				array( 'fas fa-table-list', 'Admin & Dispatch Support', array( 'Job details entered into your CRM', 'Invoices and payment reminders', 'Supplier and schedule admin' ) ),
			),
			'week'    => array(
				array( 'Mon', 'Weekend leads called back', 'Every missed call and web form from the weekend gets a call or text.' ),
				array( 'Tue', 'Quotes followed up', 'Every open estimate gets a friendly follow-up message.' ),
				array( 'Wed', 'Job videos posted', 'Two before-and-after Reels made from your phone clips.' ),
				array( 'Thu', 'Ads and Google profile', 'Ads checked, new photos and a post added to your Google profile.' ),
				array( 'Fri', 'Reviews and report', 'Review requests sent and your weekly jobs report delivered.' ),
			),
			'plan_tip' => 'Most owner-operators start on Expansion. In your busy season, Growth gives you near full-day call-back cover.',
			'projects' => array(
				array( 'fas fa-globe', 'web', 'Website that books jobs', 'Service pages, service areas, reviews and online booking.' ),
				array( 'fas fa-mobile-screen', 'app', 'Customer app', 'Booking, job updates and maintenance plan reminders.' ),
				array( 'fas fa-gears', 'software', 'Job & quote tools', 'Quote builder, job tracking and dashboards for your crews.' ),
			),
			'note'    => array(
				'icon'  => 'fas fa-comment-sms',
				'title' => 'Calls and texts done the right way',
				'text'  => 'We only call and text people who asked to hear from you, stop the moment someone says stop, and keep to normal hours. All messages go out from your own phone number and CRM.',
			),
			'faqs'    => array(
				array( 'Can your team answer my phone live?', 'Your appointment setter calls back and texts leads during agreed hours, and automations text back missed calls right away. Ask on the discovery call if you need live phone cover.' ),
				array( 'Do you work with Jobber, ServiceTitan or Housecall Pro?', 'Yes. Your team works inside the tools you already use. If you have none, we can set up GoHighLevel for you.' ),
				array( 'Can you help in my busy season only?', 'Yes. Move to a plan with more hours for your peak months and back down after. Your project manager plans the season with you.' ),
				array( 'Do you write the review requests?', 'Yes, in your name and your style. We never write fake reviews; we only ask real customers.' ),
			),
		),

		/* ---------------------------------------------------------------
		 * Marketing agencies (white label)
		 * ------------------------------------------------------------- */
		'agencies' => array(
			'slug'    => 'for-agencies',
			'name'    => 'Marketing Agencies',
			'icon'    => 'fas fa-bullseye',
			'eyebrow' => 'For marketing & digital agencies',
			'title'   => 'Take On More Clients. <span class="text-grad">Hire Nobody.</span>',
			'lead'    => 'A white-label team that delivers ads, content, funnels and SEO under your brand, so you can sell more without adding payroll.',
			'chips'   => array( 'Marketing agencies', 'GoHighLevel agencies', 'Freelancers going agency', 'Consultants' ),
			'pains'   => array(
				array( 'fas fa-user-slash', 'Hiring is slow and expensive', 'Every new client means another hire, more payroll and more training.' ),
				array( 'fas fa-hourglass-half', 'Delivery eats your selling time', 'You are building funnels at night instead of closing the next client.' ),
				array( 'fas fa-chart-line', 'Margins keep getting thinner', 'Clients want more for the same retainer and freelancers are hit and miss.' ),
			),
			'roles_head' => 'Your <span class="text-grad">White-Label</span> Delivery Team',
			'roles'   => array(
				array( 'fas fa-code', 'Funnels & CRM', array( 'GoHighLevel snapshots and sub-accounts', 'Funnels, forms and automations', 'Client website builds and edits' ) ),
				array( 'fas fa-bullhorn', 'Media Buying', array( 'Meta, Google and TikTok campaigns', 'Weekly optimisation and testing', 'Client-ready performance reports' ) ),
				array( 'fas fa-film', 'Video Editing', array( 'UGC-style ad edits and variations', 'Reels and Shorts for client accounts', 'Captions, hooks and thumbnails' ) ),
				array( 'fas fa-pen-nib', 'Graphic Design', array( 'Ad creatives in every size', 'Social posts and carousels', 'Landing page and UI design' ) ),
				array( 'fas fa-hashtag', 'Social Media', array( 'Content calendars per client', 'Posting and community replies', 'Monthly content reports' ) ),
				array( 'fas fa-magnifying-glass-chart', 'SEO', array( 'Local SEO and Google profiles', 'On-page SEO and blog content', 'Monthly ranking reports' ) ),
				array( 'fas fa-headset', 'Appointment Setting', array( 'Speed-to-lead for your clients', 'Outreach to book your own sales calls', 'Lead list building' ) ),
				array( 'fas fa-handshake', 'Sales Closer', array( 'Takes sales calls for your own agency', 'Follows up proposals and quotes', 'Reports close rate every week' ) ),
			),
			'week'    => array(
				array( 'Mon', 'New client onboarded', 'Sub-account, funnel and tracking set up from your snapshot.' ),
				array( 'Tue', 'Ad creatives delivered', '10 new ad variations edited and designed for two clients.' ),
				array( 'Wed', 'Campaigns optimised', 'Budgets moved to winners and new tests launched.' ),
				array( 'Thu', 'Content scheduled', 'Next week of posts planned and scheduled for every client.' ),
				array( 'Fri', 'Client reports ready', 'White-label reports with your logo, ready to send.' ),
			),
			'plan_tip' => 'Agencies with 3–10 clients usually start on Growth for a full-day team. Starter works well for overflow work.',
			'projects' => array(
				array( 'fas fa-globe', 'web', 'Client websites', 'Websites you sell to your clients, built and delivered under your brand.' ),
				array( 'fas fa-mobile-screen', 'app', 'White-label apps', 'Branded mobile apps you can resell to your clients.' ),
				array( 'fas fa-gears', 'software', 'Agency tools', 'Reporting dashboards, client portals or your own SaaS.' ),
			),
			'note'    => array(
				'icon'  => 'fas fa-user-secret',
				'title' => 'Fully white label',
				'text'  => 'Your clients only see your brand. We work in your tools and accounts, never contact your clients unless you ask us to, and are happy to sign an NDA.',
			),
			'faqs'    => array(
				array( 'Will my clients know you exist?', 'No, unless you want them to. Reports, files and emails go out under your brand.' ),
				array( 'Can the team work across many client accounts?', 'Yes. Your project manager splits the hours across your clients each week based on your priorities.' ),
				array( 'Do you work with GoHighLevel snapshots?', 'Yes. We can build snapshots, set up sub-accounts and roll out automations for each new client.' ),
				array( 'What if I lose a client?', 'Nothing changes on your side. The team simply moves the hours to your other clients or your own marketing.' ),
			),
		),

		/* ---------------------------------------------------------------
		 * Gyms & fitness
		 * ------------------------------------------------------------- */
		'gyms' => array(
			'slug'    => 'for-gyms',
			'name'    => 'Gyms & Fitness',
			'icon'    => 'fas fa-dumbbell',
			'eyebrow' => 'For gyms, studios & personal trainers',
			'title'   => 'More Trials Booked. <span class="text-grad">More Members Staying.</span>',
			'lead'    => 'Your team replies to every lead in minutes, books the trial, and keeps new members coming back through their first 90 days.',
			'chips'   => array( 'Independent gyms', 'Boutique studios', 'CrossFit boxes', 'Personal trainers', 'Martial arts' ),
			'pains'   => array(
				array( 'fas fa-hourglass-end', 'Leads wait hours for a reply', 'By the time the front desk calls back, they have joined the gym down the road.' ),
				array( 'fas fa-person-walking-arrow-right', 'New members quit in the first months', 'People sign up full of energy, miss a few weeks and cancel.' ),
				array( 'fas fa-camera', 'Your socials go quiet', 'Coaches are busy coaching, so nobody films, edits or posts.' ),
			),
			'roles_head' => 'Your Team, Set Up for <span class="text-grad">Your Gym</span>',
			'roles'   => array(
				array( 'fas fa-headset', 'Appointment Setting', array( 'Reply to every lead within minutes', 'Book free trials and intro sessions', 'Chase no-shows and rebook them' ) ),
				array( 'fas fa-code', 'CRM & Automation', array( 'Trial reminders and follow-ups', 'First-90-days check-in messages', 'Win-back offers for past members' ) ),
				array( 'fas fa-film', 'Video Editing', array( 'Workout and coaching Reels', 'Member transformation stories, with consent', 'Short ads from class footage' ) ),
				array( 'fas fa-hashtag', 'Social Media', array( 'Class schedules and challenges', 'Member shout-outs and events', 'Replies to DMs and comments' ) ),
				array( 'fas fa-bullhorn', 'Media Buying', array( 'Meta ads for trials and challenges', 'January and summer campaigns', 'Cost per trial in your report' ) ),
				array( 'fas fa-magnifying-glass-chart', 'Local SEO & Reviews', array( 'Google Business Profile updates', 'Review requests from happy members', 'Rank for "gym near me"' ) ),
				array( 'fas fa-handshake', 'Membership Sales', array( 'Calls every trial member after their visit', 'Explains memberships and offers', 'Signs up members and tracks conversion' ) ),
				array( 'fas fa-table-list', 'Admin & Member Support', array( 'Membership records and freezes', 'Billing reminders', 'Member questions answered' ) ),
			),
			'week'    => array(
				array( 'Mon', 'Weekend leads booked', 'Everyone who asked over the weekend gets a reply and a trial slot.' ),
				array( 'Tue', 'New members checked in', 'Members in their first 90 days get a friendly check-in message.' ),
				array( 'Wed', 'Class Reels posted', 'Three short videos edited from your class footage.' ),
				array( 'Thu', 'No-shows rebooked', 'Missed trials and lapsed members get a call or text.' ),
				array( 'Fri', 'You get the report', 'Leads, trials booked, joins and cancellations in one message.' ),
			),
			'plan_tip' => 'One-location gyms usually start on Expansion. Move up to Growth before January and summer for the sign-up rush.',
			'projects' => array(
				array( 'fas fa-globe', 'web', 'Gym website', 'Class schedule, prices and free-trial booking in one fast site.' ),
				array( 'fas fa-mobile-screen', 'app', 'Member app', 'Class booking, workouts, challenges and push reminders.' ),
				array( 'fas fa-gears', 'software', 'Gym dashboard', 'Leads, trials, members and churn in one place.' ),
			),
			'note'    => array(),
			'faqs'    => array(
				array( 'Do you work with Mindbody, Glofox or PushPress?', 'Your team works inside the tools you already use. We can also connect them to GoHighLevel for follow-up.' ),
				array( 'When should we start before January?', 'October or November is best, so ads, follow-up and onboarding messages are ready before the January rush.' ),
				array( 'Will you post photos of our members?', 'Only with their permission and your approval. Nothing goes live without your OK.' ),
				array( 'Can you help us keep members, not just get new ones?', 'Yes. First-90-days check-ins, missed-class nudges and win-back offers are part of the set-up.' ),
			),
		),

		/* ---------------------------------------------------------------
		 * Real estate
		 * ------------------------------------------------------------- */
		'real-estate' => array(
			'slug'    => 'for-real-estate',
			'name'    => 'Real Estate',
			'icon'    => 'fas fa-house',
			'eyebrow' => 'For agents, teams & property managers',
			'title'   => 'Every Lead Followed Up. <span class="text-grad">Every Listing Seen.</span>',
			'lead'    => 'Your team calls new leads fast, nurtures them for months until they are ready, and turns every listing into videos and posts.',
			'chips'   => array( 'Real estate agents', 'Agent teams', 'Brokerages', 'Property managers' ),
			'pains'   => array(
				array( 'fas fa-clock', 'Leads are answered too slowly', 'Portal and ad leads go to whoever calls first, and you are out on a showing.' ),
				array( 'fas fa-calendar-days', 'Long-term leads are forgotten', 'Buyers who are "6 months out" never hear from you again.' ),
				array( 'fas fa-video', 'Listings need content every week', 'Every new listing needs a video, photos and posts, and it all takes time.' ),
			),
			'roles_head' => 'Your Team, Set Up for <span class="text-grad">Real Estate</span>',
			'roles'   => array(
				array( 'fas fa-headset', 'ISA / Appointment Setting', array( 'Call and text new leads fast', 'Book buyer consults and listing appointments', 'Long-term follow-up until they are ready' ) ),
				array( 'fas fa-code', 'CRM & Automation', array( 'Follow Up Boss or GoHighLevel set-up', 'Nurture emails and texts for every lead type', 'New-listing alerts to your database' ) ),
				array( 'fas fa-film', 'Video Editing', array( 'Listing tours and walkthrough Reels', 'Neighbourhood and market update videos', 'Agent intro and testimonial videos' ) ),
				array( 'fas fa-hashtag', 'Social Media', array( 'Just listed and just sold posts', 'Local market tips and open houses', 'Replies to comments and DMs' ) ),
				array( 'fas fa-bullhorn', 'Media Buying', array( 'Seller and buyer lead ads', 'Open-house and listing promotion', 'Cost per lead in your report' ) ),
				array( 'fas fa-magnifying-glass-chart', 'SEO', array( 'Area and neighbourhood pages', 'Google Business Profile and reviews', 'Blog posts on your local market' ) ),
				array( 'fas fa-pen-nib', 'Graphic Design', array( 'Listing flyers and brochures', 'Social templates in your brand', 'Signs and mailers' ) ),
				array( 'fas fa-table-list', 'Transaction Admin', array( 'Listing data entry', 'Showing schedules and feedback', 'Deadlines and document checklists' ) ),
			),
			'week'    => array(
				array( 'Mon', 'New leads called', 'Every weekend lead gets a call, a text and a booked appointment if ready.' ),
				array( 'Tue', 'Listing video ready', 'Your new listing turned into a Reel, a tour video and three posts.' ),
				array( 'Wed', 'Long-term nurture', 'Past leads and past clients get a useful market update.' ),
				array( 'Thu', 'Open house promoted', 'Ads and posts for Saturday’s open house go live.' ),
				array( 'Fri', 'You get the report', 'New leads, appointments booked and active deals, in one message.' ),
			),
			'plan_tip' => 'Solo agents usually start on Starter or Expansion. Teams with an active lead flow get the most from Growth.',
			'projects' => array(
				array( 'fas fa-globe', 'web', 'Agent or team website', 'Listings, area pages, home valuation form and lead capture.' ),
				array( 'fas fa-mobile-screen', 'app', 'Property app', 'Branded app with listings, saved searches and alerts.' ),
				array( 'fas fa-gears', 'software', 'Property management tools', 'Tenant portal, maintenance requests and rent dashboards.' ),
			),
			'note'    => array(
				'icon'  => 'fas fa-scale-balanced',
				'title' => 'Fair, honest marketing',
				'text'  => 'Ads and posts follow fair-housing and local advertising rules, calls and texts go only to people who asked to hear from you, and your team never gives legal or financial advice.',
			),
			'faqs'    => array(
				array( 'Do you work with Follow Up Boss, kvCORE or GoHighLevel?', 'Yes. Your team works inside the CRM you already use and sets up the follow-up for you.' ),
				array( 'Can your ISA talk about prices or contracts?', 'No. Your team books appointments and follows up. Prices, advice and contracts always stay with you.' ),
				array( 'Can you edit listing videos from my phone footage?', 'Yes. Send raw clips and photos, and your editor turns them into Reels, tours and posts.' ),
				array( 'When is the best time to start?', 'Before the spring market. Starting in November to February gives you leads in the pipeline for the busy season.' ),
			),
		),

		/* ---------------------------------------------------------------
		 * E-commerce
		 * ------------------------------------------------------------- */
		'ecommerce' => array(
			'slug'    => 'for-ecommerce',
			'name'    => 'E-commerce',
			'icon'    => 'fas fa-bag-shopping',
			'eyebrow' => 'For Shopify & online brands',
			'title'   => 'Fresh Ads Every Week. <span class="text-grad">A Store That Runs Itself.</span>',
			'lead'    => 'Your team makes new ad creatives, runs your campaigns, handles customer support and keeps your store up to date.',
			'chips'   => array( 'Shopify brands', 'WooCommerce stores', 'Amazon sellers', 'DTC start-ups' ),
			'pains'   => array(
				array( 'fas fa-arrows-rotate', 'Ads stop working after a few weeks', 'The same creatives get tired fast, and new ones take time to make.' ),
				array( 'fas fa-envelope-open-text', 'Customer emails pile up', 'Order questions, returns and DMs eat the whole day.' ),
				array( 'fas fa-store', 'The store needs constant small jobs', 'New products, collections, banners and discount codes never stop.' ),
			),
			'roles_head' => 'Your Team, Set Up for <span class="text-grad">Your Store</span>',
			'roles'   => array(
				array( 'fas fa-film', 'Video Editing', array( 'UGC-style ad edits and variations', 'Product videos and unboxings', 'Reels, TikToks and Shorts' ) ),
				array( 'fas fa-pen-nib', 'Graphic Design', array( 'Static ads in every size', 'Product images and banners', 'Email and landing page design' ) ),
				array( 'fas fa-bullhorn', 'Media Buying', array( 'Meta, TikTok and Google Shopping', 'New creatives tested every week', 'ROAS and cost per purchase reports' ) ),
				array( 'fas fa-code', 'Store & Email', array( 'Shopify or WooCommerce updates', 'Klaviyo email and SMS flows', 'Abandoned cart and post-purchase flows' ) ),
				array( 'fas fa-headset', 'Customer Support', array( 'Order and shipping questions answered', 'Returns and exchanges handled', 'DMs and comments replied to' ) ),
				array( 'fas fa-hashtag', 'Social Media', array( 'Content calendar for launches and sales', 'Posting and community replies', 'Creator and influencer outreach' ) ),
				array( 'fas fa-magnifying-glass-chart', 'SEO', array( 'Product and collection page SEO', 'Blog content that brings traffic', 'Marketplace listing optimisation' ) ),
				array( 'fas fa-table-list', 'Product & Data Admin', array( 'New products uploaded', 'Inventory and price updates', 'Order and sales reports' ) ),
			),
			'week'    => array(
				array( 'Mon', 'Weekend tickets cleared', 'Every order question and DM from the weekend answered.' ),
				array( 'Tue', 'New ad creatives', '8 new video and image ads ready to test.' ),
				array( 'Wed', 'Campaigns optimised', 'Winners scaled, tired ads paused and new tests launched.' ),
				array( 'Thu', 'Store updated', 'New products uploaded and the homepage banner refreshed.' ),
				array( 'Fri', 'You get the report', 'Sales, ad spend, ROAS and support tickets, in one message.' ),
			),
			'plan_tip' => 'Growing stores usually start on Expansion. Move up to Growth from September for Black Friday and the holidays.',
			'projects' => array(
				array( 'fas fa-globe', 'web', 'Shopify or WooCommerce store', 'A fast, mobile-first store design built to convert.' ),
				array( 'fas fa-mobile-screen', 'app', 'Shopping app', 'Your store as an iOS and Android app with push notifications.' ),
				array( 'fas fa-gears', 'software', 'Custom store tools', 'Inventory sync, custom apps and sales dashboards.' ),
			),
			'note'    => array(),
			'faqs'    => array(
				array( 'Do you work with Shopify, WooCommerce and Klaviyo?', 'Yes. Your team works inside your store and email tools with the access you give.' ),
				array( 'How many ad creatives can you make each week?', 'It depends on your plan and how you split the hours. Your project manager agrees a weekly number with you.' ),
				array( 'Can your team handle customer support?', 'Yes. They answer order, shipping and return questions using replies you approve, and pass anything unusual to you.' ),
				array( 'When should we start before Black Friday?', 'August or September, so new creatives, flows and support are ready before November.' ),
			),
		),
	);
}

/**
 * For each industry: who fixes each of the three problems, and how.
 * Same order as 'pains'. [ icon, role, how ].
 *
 * @return array
 */
function bpl_industry_fixes() {
	return array(
		'coaches'       => array(
			array( 'fas fa-film', 'Video Editor', 'Cuts every podcast, live and webinar into a week of Reels and Shorts.' ),
			array( 'fas fa-headset', 'Appointment Setter', 'Replies to every DM the same day, qualifies them and books the call.' ),
			array( 'fas fa-code', 'Funnel & CRM Developer', 'Builds and fixes your funnels, emails and community, so you never touch the tech.' ),
		),
		'healthcare'    => array(
			array( 'fas fa-headset', 'Appointment Setter', 'Calls back and texts every new enquiry and books the consultation.' ),
			array( 'fas fa-code', 'CRM Specialist', 'Sets up recall and rebooking reminders that go out every week.' ),
			array( 'fas fa-hashtag', 'Social Media Manager', 'Plans and posts every week and asks happy patients for reviews.' ),
		),
		'education'     => array(
			array( 'fas fa-headset', 'Admissions Setter', 'Answers every enquiry the same day and books visits and demo classes.' ),
			array( 'fas fa-bullhorn', 'Media Buyer & SEO', 'Runs admission ads and gets your course pages found on Google.' ),
			array( 'fas fa-table-list', 'Admin Assistant', 'Handles registrations, fee reminders, timetables and certificates.' ),
		),
		'home-services' => array(
			array( 'fas fa-headset', 'Appointment Setter', 'Calls back every missed call and web form, and books the job.' ),
			array( 'fas fa-handshake', 'Sales Closer', 'Follows up every estimate, answers questions and gets the yes.' ),
			array( 'fas fa-star', 'Reviews & Local SEO', 'Asks every happy customer for a review and keeps your Google profile active.' ),
		),
		'agencies'      => array(
			array( 'fas fa-user-plus', 'Managed Specialists', 'Add an editor, media buyer or developer this week, with no hiring.' ),
			array( 'fas fa-user-tie', 'Project Manager', 'Runs delivery for every client, so your time goes to selling.' ),
			array( 'fas fa-coins', 'Fixed Monthly Price', 'One set price for delivery, so each new client adds profit.' ),
		),
		'gyms'          => array(
			array( 'fas fa-headset', 'Appointment Setter', 'Replies to every lead within minutes and books the free trial.' ),
			array( 'fas fa-code', 'Retention Specialist', 'Sends first-90-days check-ins, missed-class nudges and win-back offers.' ),
			array( 'fas fa-film', 'Video Editor', 'Turns your class footage into Reels every week.' ),
		),
		'real-estate'   => array(
			array( 'fas fa-headset', 'ISA / Appointment Setter', 'Calls and texts every new lead fast and books the appointment.' ),
			array( 'fas fa-code', 'CRM & Nurture Specialist', 'Keeps every lead warm with useful updates until they are ready.' ),
			array( 'fas fa-film', 'Video Editor', 'Turns each listing into a tour video, Reels and posts.' ),
		),
		'ecommerce'     => array(
			array( 'fas fa-film', 'Video Editor & Designer', 'Makes new ad creatives every week, so you always have fresh ads to test.' ),
			array( 'fas fa-headset', 'Customer Support', 'Answers order, shipping and return questions every day.' ),
			array( 'fas fa-store', 'Store Assistant', 'Uploads products, updates banners and sets up discount codes.' ),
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
		'for-home-services' => array( 'For Home Services', 'page-templates/template-for-home-services.php' ),
		'for-agencies'      => array( 'For Agencies', 'page-templates/template-for-agencies.php' ),
		'for-gyms'          => array( 'For Gyms', 'page-templates/template-for-gyms.php' ),
		'for-real-estate'   => array( 'For Real Estate', 'page-templates/template-for-real-estate.php' ),
		'for-ecommerce'     => array( 'For E-commerce', 'page-templates/template-for-ecommerce.php' ),
	);
}

/**
 * Create the industry pages once on sites that already ran setup (theme update).
 */
function bpl_create_industry_pages() {
	// Remember which pages were already created, so a page you delete is not re-created.
	$done = get_option( 'bpl_industry_pages_created', array() );
	if ( ! is_array( $done ) ) {
		$done = array();
	}
	if ( get_option( 'bpl_industry_pages_done' ) && ! $done ) {
		$done = array( 'for-coaches', 'for-healthcare', 'for-education' ); // created by v2.2
	}
	$todo = array_diff( array_keys( bpl_industry_pages() ), $done );
	if ( ! $todo ) {
		return;
	}
	foreach ( $todo as $slug ) {
		$info = bpl_industry_pages()[ $slug ];
		$done[] = $slug;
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
	update_option( 'bpl_industry_pages_created', array_values( array_unique( $done ) ) );
}
add_action( 'admin_init', 'bpl_create_industry_pages' );
add_action( 'after_switch_theme', 'bpl_create_industry_pages', 30 );

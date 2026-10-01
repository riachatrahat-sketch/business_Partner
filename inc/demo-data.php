<?php
/**
 * Default cards shown until you add your own Projects / Clients / Jobs
 * from the dashboard. As soon as one real item is published, these disappear.
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Demo cards.
 *
 * @param string $type Post type.
 * @return array[]
 */
function bpl_demo_cards( $type ) {
	$u = 'https://images.unsplash.com/';
	$q = '?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80';

	if ( 'bpl_project' === $type ) {
		$raw = array(
			array( 'Dokan Show', 'Iran', 'Mobile App & Website for Shopping Admin Dashboard for Management Product & Category Browsing.', 'photo-1460925895917-afdab827c52f', 'Adobe XD, Django, Flutter' ),
			array( 'Kshofaty', 'Egypt', 'Online Booking System Direct Online Payments Doctor Dashboard Access Admin Dashboard Access.', 'photo-1576091160399-112ba8d25d1d', 'Adobe XD, Django, Flutter' ),
			array( 'Yescab', 'Global', "Join Yescab, Sweden's premier driving platform, and take control of your earning potential.", 'photo-1449965408869-eaa3f722e40d', 'Django, Flutter, React' ),
			array( 'Wassalny', 'Global', 'Welcome to Wassalny, your ultimate app for seamless, safe, and reliable transportation.', 'photo-1511632765486-a01980e01a18', 'Django, Flutter, React' ),
			array( 'TV-ADVISER', 'Global', 'This is a website designed to offer business development services, including tendering and system proposals.', 'photo-1550751827-4bd374c3f58b', 'Django, Flutter, React' ),
			array( 'TransTruck', 'Global', 'TransTruck is a powerful and easy-to-use app designed to make shipping goods more efficient.', 'photo-1601584115197-04ecc0da31d7', 'Django, Flutter, React' ),
			array( 'Tawqeet', 'Global', '"Tawqeet" is an application that displays times and dates, with unique time display features.', 'photo-1508962914676-134849a727f0', 'Django, Flutter, React' ),
			array( 'Soccer Legends', 'Global', 'Mobile application that aims to discover football talents worldwide and allows players to create an account.', 'photo-1517466787929-bc90951d0974', 'Django, Flutter, React' ),
			array( 'Sharks', 'Global', 'Craving something tasty? With the Sharks app, you can effortlessly order your favorite meals.', 'photo-1565299624946-b28f40a0ae38', 'Django, Flutter, React' ),
		);
		$out = array();
		foreach ( $raw as $r ) {
			$out[] = array(
				'title'   => $r[0],
				'country' => $r[1],
				'desc'    => $r[2],
				'image'   => $u . $r[3] . $q,
				'tags'    => bpl_split_tags( $r[4] ),
				'badge'   => 'Featured',
				'year'    => '2025',
				'link'    => '',
			);
		}
		return $out;
	}

	if ( 'bpl_client' === $type ) {
		$raw = array(
			array( 'Tech Corp', 'USA', 'Enterprise', 'Leading innovator in cloud infrastructure solutions handling millions of daily requests.', 'photo-1486406146926-c627a92ad1ab', 'FinTech, Cloud' ),
			array( 'Creative Studio', 'UK', 'Agency', 'Award-winning design agency focusing on brand identity and immersive web experiences.', 'photo-1554469384-e58fac16e23a', 'Design, Marketing' ),
			array( 'Global Logistics', 'Germany', 'Partner', 'Supply chain management firm optimizing routes across Europe and Asia.', 'photo-1497366216548-37526070297c', 'Logistics, SaaS' ),
			array( 'NextGen Health', 'Canada', 'HealthTech', 'Healthcare platform connecting patients with specialists via secure telehealth.', 'photo-1542744173-8e7e53415bb0', 'Healthcare, Mobile App' ),
			array( 'EcoEnergy', 'Australia', 'Sustainable', 'Renewable energy provider managing smart grids and solar distribution networks.', 'photo-1504384764586-bb4cdc1707b0', 'Energy, IoT' ),
			array( 'Urban Realty', 'UAE', 'Real Estate', 'Luxury real estate firm specializing in high-end property sales and management.', 'photo-1556761175-5973dc0f32e7', 'Real Estate, Web' ),
		);
		$out = array();
		foreach ( $raw as $r ) {
			$out[] = array(
				'title'   => $r[0],
				'country' => $r[1],
				'badge'   => $r[2],
				'desc'    => $r[3],
				'image'   => $u . $r[4] . $q,
				'tags'    => bpl_split_tags( $r[5] ),
				'link'    => '',
			);
		}
		return $out;
	}

	if ( 'bpl_job' === $type ) {
		return array(
			array(
				'title'    => 'Senior Full Stack Developer',
				'location' => 'Remote',
				'type'     => 'Full Time',
				'salary'   => 'Competitive Salary',
				'desc'     => 'We are seeking an experienced developer to lead our core product team. You will be responsible for architecting scalable solutions using React and Node.js.',
				'tags'     => array( 'React', 'Node.js', 'AWS' ),
				'apply'    => '',
			),
			array(
				'title'    => 'UI/UX Designer',
				'location' => 'Remote / Hybrid',
				'type'     => 'Full Time',
				'salary'   => '',
				'desc'     => 'Design intuitive and beautiful user interfaces for our web and mobile applications. Work closely with product managers to define user flows.',
				'tags'     => array( 'Figma', 'Prototyping', 'Design Systems' ),
				'apply'    => '',
			),
			array(
				'title'    => 'Digital Marketing Specialist',
				'location' => 'London, UK',
				'type'     => 'Contract',
				'salary'   => '',
				'desc'     => 'Manage our paid ad campaigns and SEO strategy. We need someone who is data-driven and can optimize our conversion funnels.',
				'tags'     => array( 'SEO', 'Google Ads', 'Analytics' ),
				'apply'    => '',
			),
			array(
				'title'    => 'Project Manager',
				'location' => 'Remote',
				'type'     => 'Full Time',
				'salary'   => '',
				'desc'     => 'Keep our projects on track and ensure client satisfaction. You will be the bridge between our technical team and our clients.',
				'tags'     => array( 'Agile', 'Scrum', 'Communication' ),
				'apply'    => '',
			),
		);
	}

	return array();
}

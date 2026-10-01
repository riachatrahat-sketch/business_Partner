=== Business Partner Live ===
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
License: GPLv2 or later

Custom Green + White theme for Business Partner Live: hire managed employees (video editors,
appointment setters, closers and more). Light and dark mode.

== Installation ==
1. Dashboard > Appearance > Themes > Add New > Upload Theme > choose businesspartner-live.zip > Install > Activate.
2. The theme automatically creates these pages with the right design:
   Home, Blog, About Us, Services, Start a Project, Hire Us (Pricing), Hire Team, Projects, Clients, Careers, Contact,
   For Coaches, For Healthcare, For Education, For Home Services, For Agencies, For Gyms,
   For Real Estate, For E-commerce
   It also sets Home as the front page, Blog as the posts page, and creates the header & footer menus.
   (Existing pages with the same slug are reused, never deleted.)

== Editing ==
* Plans, hours, prices, contact info, booking link (Calendly), social links, office address:
  Appearance > Customize > Business Partner Settings
* Logo: Appearance > Customize > Site Identity > Site Logo
* Menus: Appearance > Menus (Header Menu / Footer Quick Links)
* Projects / Clients / Jobs: use the "Projects", "Clients", "Jobs" items in the dashboard menu.
  Sample cards are shown until you publish your first item.
* Blog: Posts > Add New. Featured Image = card image, first Category = badge.
  (Blog is not in the menus since 2.3.0; posts still open from their links.)
* Industry pages (8 niches): text is in inc/industries.php.

== Changelog ==
2.5.1 - Process section: all step boxes the same height, icons drawn as SVG (no icon font needed),
        dots pop in one by one, a light runs along the line and the steps light up in turn.
2.5.0 - New positioning: "Hire Managed Employees & Grow Your Business" (badge: "Hire your team, managed by us").
        New Home section "Most hired": Video Editor -> Appointment Setter -> Sales Closer, with what each does,
        the result, price and a hire button. New role: Sales Closing. Pricing now shows hours of work per month
        and a "$300 = 2h every weekday = ~43h of work + PM" line. FAQ rewritten. Industry pages show which role
        fixes each problem; closers added where they fit. Footer text and Pricing/Services copy updated.
2.4.2 - About page: "Meet The Leadership" section removed.
2.4.1 - Home hero heading animation: words rise in one by one, light sweep over the green words, pulsing badge dot.
2.4.0 - New industry pages: For Home Services, For Agencies (white label), For Gyms, For Real Estate,
        For E-commerce. All 8 "Who we help" cards on Home now open their own page.
2.3.2 - Normal mouse pointer hidden on desktop; the green ring and dot replace it (text fields keep the text cursor).
2.3.1 - Cursor highlight (green ring) and click / tap ripple.
2.3.0 - Green + White brand colors. Light / Dark mode toggle in the header (remembers the visitor's choice,
        follows the device setting by default). Page-to-page transition with the logo. Scroll, text and image
        reveal animations, card tilt and spotlight on mouse, magnetic buttons, touch alternatives on phones.
        Blog removed from the header and footer menus. Respects "reduce motion".
2.2.0 - New industry pages: For Coaches, For Healthcare, For Education. Home "Who we help" cards link to them.
2.1.x - Home rework (services bento, pricing tabs), CTA joins the footer, Elementor fixes.
2.0.0 - New premium light design (red-orange glow), new Home page, Pricing page, animations, FAQ.
        Plans & prices are now edited in Customize > Business Partner Settings > Plans & Prices.
        If your Home page was built with Elementor, use the dashboard notice button to show the new theme Home.

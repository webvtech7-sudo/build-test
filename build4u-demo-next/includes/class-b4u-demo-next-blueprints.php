<?php
/**
 * Industry blueprints for the generated demo.
 *
 * Copy is written for Indian SMEs, avoids invented numbers, and is returned as
 * plain data — the browser renders it with textContent, so nothing here can
 * inject markup. Filter `build4u_demo_next_blueprints` to add your own industries.
 *
 * @package Build4U_Demo_Next
 */

defined( 'ABSPATH' ) || exit;

/**
 * Blueprint library.
 */
final class B4U_Demo_Next_Blueprints {

	/**
	 * Industry key => label used in the picker.
	 *
	 * @return array<string,string>
	 */
	public static function industries() {
		$map = array();
		foreach ( self::all() as $key => $blueprint ) {
			$map[ $key ] = $blueprint['label'];
		}
		return $map;
	}

	/**
	 * All blueprints.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function all() {
		$data = array(
			'saas'        => self::saas(),
			'real_estate' => self::real_estate(),
			'restaurant'  => self::restaurant(),
			'medical'     => self::medical(),
			'education'   => self::education(),
			'retail'      => self::retail(),
			'logistics'   => self::logistics(),
			'construction' => self::construction(),
			'hospitality' => self::hospitality(),
			'legal'       => self::legal(),
			'fintech'     => self::fintech(),
			'manufacturing' => self::manufacturing(),
			'wellness'    => self::wellness(),
			'automotive'  => self::automotive(),
		);

		return apply_filters( 'build4u_demo_next_blueprints', $data );
	}

	/**
	 * One blueprint, with the company name woven in.
	 *
	 * @param string $industry Industry key.
	 * @param string $company  Company name.
	 * @return array<string,mixed>
	 */
	public static function build( $industry, $company ) {
		$all  = self::all();
		$key  = isset( $all[ $industry ] ) ? $industry : 'saas';
		$data = $all[ $key ];
		$name = '' !== $company ? $company : 'Your Company';

		$replacer = static function ( $value ) use ( &$replacer, $name ) {
			if ( is_array( $value ) ) {
				foreach ( $value as $field => $item ) {
					$value[ $field ] = $replacer( $item );
				}
				return $value;
			}
			return is_string( $value ) ? str_replace( '{company}', $name, $value ) : $value;
		};

		$data['key'] = $key;
		foreach ( $data as $field => $value ) {
			$data[ $field ] = $replacer( $value );
		}
		$data['company'] = $name;

		return $data;
	}

	/* ------------------------------------------------------------------ */

	/**
	 * SaaS / agency.
	 *
	 * @return array<string,mixed>
	 */
	private static function saas() {
		return array(
			'label'    => 'SaaS, software, agency or IT services',
			'tagline'  => 'Pipeline, follow-up and reporting in one place',
			'headline' => 'The growth system small teams actually keep using',
			'subhead'  => '{company} brings enquiries, follow-ups and reporting into one workspace, so nothing depends on a single person remembering to call back.',
			'cta'      => 'Book a walkthrough',
			'badges'   => array(
				array( 'value' => 'Same day', 'label' => 'Enquiry response' ),
				array( 'value' => 'Fixed scope', 'label' => 'Onboarding plan' ),
				array( 'value' => 'No lock-in', 'label' => 'Month to month' ),
				array( 'value' => 'Local team', 'label' => 'Support in IST' ),
			),
			'bento'    => array(
				array( 'badge' => 'Capture', 'title' => 'Enquiries land in one queue', 'desc' => 'Website forms, WhatsApp and phone notes create a single lead record with the source attached.' ),
				array( 'badge' => 'Follow-up', 'title' => 'Reminders that do not depend on memory', 'desc' => 'Every lead gets a next-action date, so a quiet week is visible before it becomes a lost quarter.' ),
				array( 'badge' => 'Reporting', 'title' => 'Answers, not dashboards', 'desc' => 'How many enquiries, how fast the first reply, where deals stall. Three numbers your team reviews weekly.' ),
				array( 'badge' => 'Handover', 'title' => 'Everything stays with the company', 'desc' => 'Notes, quotes and call history live in the workspace, not on a salesperson’s phone.' ),
			),
			'process'  => array(
				array( 'title' => 'Share the workflow', 'desc' => 'Tell us how an enquiry reaches you today — website form, WhatsApp, phone or referral — and who answers it.' ),
				array( 'title' => 'Map stages and owners', 'desc' => 'We agree the few stages that actually matter and name one person accountable for each.' ),
				array( 'title' => 'Connect your forms', 'desc' => 'Existing forms keep their design and push leads into the workspace with source and page attached.' ),
				array( 'title' => 'Review and hand over', 'desc' => 'Your team walks through a live week of data, then owns the workspace with a written handover.' ),
			),
			'about'    => array(
				'title'  => 'Built by people who run the follow-up, not just the software',
				'body'   => '{company} works with owner-led businesses that have outgrown spreadsheets and WhatsApp forwards. We map the process first, then fit the system around it, so the team keeps using it after the launch week.',
				'tag'    => 'Who we are',
				'points' => array( 'Process mapped before any setup', 'Your existing website stays as it is', 'Written handover for the team' ),
			),
			'industries' => array(
				array( 'tag' => 'Agencies', 'title' => 'Design and marketing studios', 'desc' => 'Enquiries, proposals and retainers in one queue, with follow-up dates that do not live in someone’s inbox.' ),
				array( 'tag' => 'IT services', 'title' => 'Software and support teams', 'desc' => 'Support tickets and new enquiries share one record, so a service call can turn into a scoped project.' ),
				array( 'tag' => 'Manufacturing', 'title' => 'Industrial suppliers', 'desc' => 'Long cycles with several decision-makers, tracked stage by stage instead of by memory.' ),
			),
			'features' => array(
				array( 'title' => 'Lead capture that fits your current forms', 'desc' => 'Keep the website you have. Enquiries are pushed into the workspace with source and page attached.' ),
				array( 'title' => 'A follow-up rhythm your reps can follow', 'desc' => 'Simple stages, next-action dates and reminders instead of a twenty-field form nobody fills.' ),
				array( 'title' => 'Weekly numbers you can act on', 'desc' => 'Enquiry volume, first-response time and stage movement — exported for your review meeting.' ),
			),
			'proof'    => array(
				'quote'  => 'We stopped losing enquiries in WhatsApp forwards. The weekly review finally has numbers instead of guesses.',
				'author' => 'Operations lead',
				'role'   => 'Engineering services firm, Kanpur',
			),
			'pricing'  => array(
				array( 'name' => 'Starter', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'One workspace', 'Website enquiry capture', 'Weekly report export', 'Email support' ) ),
				array( 'name' => 'Growth', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Unlimited leads', 'WhatsApp follow-up templates', 'Role-based access', 'Onboarding workshop' ) ),
				array( 'name' => 'Custom', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Custom fields and stages', 'API and webhook access', 'Data migration', 'Named account manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'How long does setup take?', 'a' => 'A single workspace with your existing enquiry forms usually goes live in a few working days. Migration of old spreadsheets is scheduled separately.' ),
				array( 'q' => 'Can we keep our current website?', 'a' => 'Yes. The demo is a preview of the system around your website, not a demand to rebuild it.' ),
				array( 'q' => 'What happens to our data if we stop?', 'a' => 'You export leads, notes and reports as CSV. There is no lock-in and no hostage data.' ),
			),
		);
	}

	/**
	 * Real estate.
	 *
	 * @return array<string,mixed>
	 */
	private static function real_estate() {
		return array(
			'label'    => 'Real estate, property or architecture',
			'tagline'  => 'Verified listings, documented before they are shown',
			'headline' => 'Property decisions with the paperwork already checked',
			'subhead'  => '{company} shows fewer listings and documents each one: title chain, approvals, encumbrance and the honest negatives, so a site visit is a decision visit.',
			'cta'      => 'Request a shortlist',
			'badges'   => array(
				array( 'value' => 'Title first', 'label' => 'Checked before listing' ),
				array( 'value' => 'Short lists', 'label' => 'Five options, not fifty' ),
				array( 'value' => 'Site visits', 'label' => 'Scheduled with documents' ),
				array( 'value' => 'One point of contact', 'label' => 'No call centre' ),
			),
			'bento'    => array(
				array( 'badge' => 'Due diligence', 'title' => 'A 30-point check before a site visit', 'desc' => 'Ownership chain, mutation, approvals and encumbrance are reviewed and summarised in plain language.' ),
				array( 'badge' => 'Shortlist', 'title' => 'Five properties that match the brief', 'desc' => 'Budget, locality and use case applied first, so a weekend is not spent driving between mismatches.' ),
				array( 'badge' => 'Walkthrough', 'title' => 'Photos, dimensions and honest notes', 'desc' => 'Room dimensions, facing, parking and known issues recorded at the visit, not remembered later.' ),
				array( 'badge' => 'Closure', 'title' => 'Registry and loan coordination', 'desc' => 'Documentation, stamp duty and bank paperwork tracked in one checklist until handover.' ),
			),
			'process'  => array(
				array( 'title' => 'Understand the brief', 'desc' => 'Budget, location, timeline and who decides — recorded in one place instead of five WhatsApp threads.' ),
				array( 'title' => 'Shortlist with reasons', 'desc' => 'Three to five options with the trade-offs written down, so visits are not spent ruling things out.' ),
				array( 'title' => 'Visit and note', 'desc' => 'Every visit gets a record: what was seen, what the buyer liked, what needs a second look.' ),
				array( 'title' => 'Close with paperwork in order', 'desc' => 'Document checklist, loan coordination and registration dates tracked until handover.' ),
			),
			'about'    => array(
				'title'  => 'Local knowledge, written down for every buyer',
				'body'   => '{company} works with buyers and sellers across the city. Every requirement, visit note and document is recorded, so the advice you get on a call matches what you were told at the site.',
				'tag'    => 'Who we are',
				'points' => array( 'Verified listings, no time-wasting visits', 'Loan and documentation support in house', 'One point of contact until handover' ),
			),
			'industries' => array(
				array( 'tag' => 'Residential', 'title' => 'First-time home buyers', 'desc' => 'Budget-first shortlists, loan guidance and visits that answer the questions buyers actually ask.' ),
				array( 'tag' => 'Commercial', 'title' => 'Offices and retail spaces', 'desc' => 'Footfall, lease terms and fit-out cost compared side by side before you commit.' ),
				array( 'tag' => 'NRI buyers', 'title' => 'Buyers outside India', 'desc' => 'Video walkthroughs, document checks and a single contact across time zones.' ),
			),
			'features' => array(
				array( 'title' => 'Documents before emotions', 'desc' => 'Every shortlisted property arrives with the same document pack, so comparisons are like for like.' ),
				array( 'title' => 'NRI-friendly coordination', 'desc' => 'Video walkthroughs, time-zone aware calls and power-of-attorney guidance for buyers abroad.' ),
				array( 'title' => 'One fee, written down', 'desc' => 'The advisory fee is agreed in writing before the first site visit — no surprise percentage at closure.' ),
			),
			'proof'    => array(
				'quote'  => 'The document pack saved us from a property with a broken title chain. That alone paid for the advisory.',
				'author' => 'First-time buyer',
				'role'   => 'Family purchase, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Buyer advisory', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Requirement mapping', 'Curated shortlist', 'Document review', 'Two accompanied visits' ) ),
				array( 'name' => 'Seller mandate', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Pricing study', 'Photography and listing', 'Qualified buyer screening', 'Negotiation support' ) ),
				array( 'name' => 'Commercial', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Footfall and yield analysis', 'Lease structuring', 'Tenant coordination', 'Handover checklist' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do you charge for the first consultation?', 'a' => 'No. The first conversation is about the requirement and budget, and whether we can help at all.' ),
				array( 'q' => 'Are all properties legally verified?', 'a' => 'Every property we present has a documented review. Where a document is pending, it is stated upfront with a timeline.' ),
			),
		);
	}

	/**
	 * Restaurant.
	 *
	 * @return array<string,mixed>
	 */
	private static function restaurant() {
		return array(
			'label'    => 'Restaurant, cafe, cloud kitchen or bar',
			'tagline'  => 'Seasonal kitchen, small menu, consistent plates',
			'headline' => 'A short menu cooked properly, every service',
			'subhead'  => '{company} keeps the menu deliberately small so the kitchen can repeat it: fresh produce, in-house prep and a room where a table can actually hear itself.',
			'cta'      => 'Reserve a table',
			'badges'   => array(
				array( 'value' => 'Daily prep', 'label' => 'No frozen shortcuts' ),
				array( 'value' => 'Short menu', 'label' => 'Cooked consistently' ),
				array( 'value' => 'Private dining', 'label' => 'Up to 20 guests' ),
				array( 'value' => 'Walk-ins', 'label' => 'Kept for the room' ),
			),
			'bento'    => array(
				array( 'badge' => 'Kitchen', 'title' => 'A menu that changes four times a year', 'desc' => 'Seasonal produce drives the menu, with a handful of signature dishes that never leave.' ),
				array( 'badge' => 'Room', 'title' => 'Built for conversation', 'desc' => 'Soft lighting, upholstered seating and acoustic panels so a table of six is not shouting.' ),
				array( 'badge' => 'Bar', 'title' => 'House cocktails, short wine list', 'desc' => 'A dozen labels chosen for pairing rather than a book nobody reads.' ),
				array( 'badge' => 'Events', 'title' => 'Private room with its own service', 'desc' => 'Set menus, printed cards and a dedicated captain for birthdays and small corporate dinners.' ),
			),
			'process'  => array(
				array( 'title' => 'Book or walk in', 'desc' => 'Reservations from phone, WhatsApp or the website reach one host desk, not two people taking the same table.' ),
				array( 'title' => 'Seat and brief', 'desc' => 'Dietary notes and the occasion reach the table before the first order, so the kitchen is never guessing.' ),
				array( 'title' => 'Serve consistently', 'desc' => 'Standard recipes and portion checks keep the same dish the same on a Tuesday and a Saturday.' ),
				array( 'title' => 'Follow up after', 'desc' => 'Feedback and a reason to return go out the next day, not a month later.' ),
			),
			'about'    => array(
				'title'  => 'A kitchen that runs on routine, not rush',
				'body'   => '{company} serves a short menu built around what the kitchen can do well in every single service. Ingredients are bought fresh, prep is planned a day ahead, and the floor team knows what is running low before a guest asks.',
				'tag'    => 'Our kitchen',
				'points' => array( 'Short menu, cooked to order', 'Vegetarian and Jain options marked clearly', 'Same kitchen, same recipe every service' ),
			),
			'industries' => array(
				array( 'tag' => 'Dine-in', 'title' => 'Family and group dining', 'desc' => 'Tables that fit the group, a menu that covers children and elders, and service that never rushes a table.' ),
				array( 'tag' => 'Celebrations', 'title' => 'Birthdays and small events', 'desc' => 'Set menus, timing and a dedicated host, planned in one conversation instead of ten messages.' ),
				array( 'tag' => 'Corporate', 'title' => 'Team lunches and client dinners', 'desc' => 'Pre-ordered menus, separate billing and a quiet corner when the conversation matters.' ),
			),
			'features' => array(
				array( 'title' => 'Written allergen notes', 'desc' => 'Vegetarian, Jain and gluten-sensitive dishes are marked on the menu, not guessed at the table.' ),
				array( 'title' => 'Reservations that hold', 'desc' => 'Digital booking with confirmation, seating preference noted, and a call if the kitchen runs late.' ),
				array( 'title' => 'Takeaway that travels well', 'desc' => 'A separate takeaway menu, packed to survive the drive home.' ),
			),
			'proof'    => array(
				'quote'  => 'Small menu, everything hot and on time, and we could actually talk. We booked the private room for the next family dinner.',
				'author' => 'Regular guest',
				'role'   => 'Anniversary dinner, Kanpur',
			),
			'pricing'  => array(
				array( 'name' => 'Weekday lunch', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Two-course lunch', 'Seasonal dessert', 'House beverage', 'Reserved seating window' ) ),
				array( 'name' => 'Tasting menu', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Five courses', 'Chef introduction at the table', 'Optional pairing', 'Weekend seat priority' ) ),
				array( 'name' => 'Private room', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Up to 20 guests', 'Set menu planning', 'Dedicated service team', 'Audio-visual setup' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do you take group bookings?', 'a' => 'Yes, the private room seats twenty. Set menus are shared in advance so the kitchen can plan properly.' ),
				array( 'q' => 'Is parking available?', 'a' => 'Valet is available at the entrance during lunch and dinner service.' ),
			),
		);
	}

	/**
	 * Medical.
	 *
	 * @return array<string,mixed>
	 */
	private static function medical() {
		return array(
			'label'    => 'Clinic, hospital, doctor or dental practice',
			'tagline'  => 'Clear explanations, scheduled appointments, calm rooms',
			'headline' => 'Treatment explained before it is recommended',
			'subhead'  => '{company} runs on time-bound appointments and plain-language explanations: what is happening, what it costs, and what happens if you wait.',
			'cta'      => 'Book a consultation',
			'badges'   => array(
				array( 'value' => 'Scheduled slots', 'label' => 'No walk-in queue' ),
				array( 'value' => 'Written plan', 'label' => 'Cost before treatment' ),
				array( 'value' => 'Sterilisation', 'label' => 'Audited protocols' ),
				array( 'value' => 'Insurance desk', 'label' => 'Paperwork assisted' ),
			),
			'bento'    => array(
				array( 'badge' => 'Diagnosis', 'title' => 'Digital scans, explained on screen', 'desc' => 'Findings are shown to the patient on the monitor, with the two or three options that actually apply.' ),
				array( 'badge' => 'Treatment', 'title' => 'Single-visit wherever it is safe', 'desc' => 'Procedures planned to reduce repeat visits, with aftercare written down before you leave.' ),
				array( 'badge' => 'Comfort', 'title' => 'Rooms built for nervous patients', 'desc' => 'Quieter operatories, numbing checked before starting, and permission to pause at any point.' ),
				array( 'badge' => 'Paperwork', 'title' => 'Insurance and estimates handled', 'desc' => 'A written estimate is issued before treatment and claims are filed at the front desk.' ),
			),
			'process'  => array(
				array( 'title' => 'Book with context', 'desc' => 'The reason for the visit is recorded at booking, so the appointment length matches the problem.' ),
				array( 'title' => 'Examine and explain', 'desc' => 'Findings, options and costs explained in plain language before anything is scheduled.' ),
				array( 'title' => 'Treat with a written plan', 'desc' => 'Every patient leaves with the plan, the aftercare steps and who to call if something changes.' ),
				array( 'title' => 'Review and follow up', 'desc' => 'The review appointment is booked before you leave, and records stay with the clinic for next time.' ),
			),
			'about'    => array(
				'title'  => 'Clinical care with the paperwork in order',
				'body'   => '{company} keeps consultations unhurried and records complete. Sterilisation, consent and aftercare follow written protocols, and the same notes are available at every follow-up visit.',
				'tag'    => 'Our clinic',
				'points' => array( 'Written protocols for sterilisation and consent', 'Estimates given before treatment starts', 'Your records available at every visit' ),
			),
			'industries' => array(
				array( 'tag' => 'Preventive', 'title' => 'Routine and preventive care', 'desc' => 'Check-ups and screening that catch small problems before they become expensive ones.' ),
				array( 'tag' => 'Procedures', 'title' => 'Planned procedures', 'desc' => 'Written estimates, consent and aftercare explained ahead of the day, with the review booked in advance.' ),
				array( 'tag' => 'Second opinion', 'title' => 'Second opinions', 'desc' => 'Bring your reports and scans. We review them and say plainly what we would and would not change.' ),
			),
			'features' => array(
				array( 'title' => 'Appointments that start on time', 'desc' => 'Slot-based scheduling with buffer for cases that run long — and a message if the clinic is behind.' ),
				array( 'title' => 'One treating doctor per case', 'desc' => 'You are not re-explaining history at every visit; notes live with the case.' ),
				array( 'title' => 'Aftercare you can read later', 'desc' => 'Discharge instructions on paper and on WhatsApp, in the language the patient prefers.' ),
			),
			'proof'    => array(
				'quote'  => 'Everything was explained on the scan before anything was done. The cost estimate matched the final bill exactly.',
				'author' => 'Patient',
				'role'   => 'Dental treatment, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Consultation', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Clinical examination', 'Digital scan review', 'Written plan and estimate', 'Follow-up call' ) ),
				array( 'name' => 'Single procedure', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Pre-procedure briefing', 'Single visit where safe', 'Aftercare kit', 'Review appointment' ) ),
				array( 'name' => 'Family plan', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Up to four members', 'Preventive check-ups', 'Priority weekend slots', 'Shared records' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do you accept insurance?', 'a' => 'Yes. The front desk files cashless claims and gives a written estimate before treatment begins.' ),
				array( 'q' => 'What about emergencies?', 'a' => 'Emergency slots are held each day for pain and trauma cases. Call before arriving so the team can prepare.' ),
			),
		);
	}

	/**
	 * Education.
	 *
	 * @return array<string,mixed>
	 */
	private static function education() {
		return array(
			'label'    => 'Coaching, school, college or skill training',
			'tagline'  => 'Small batches, visible progress, honest guidance',
			'headline' => 'Teaching that measures the student, not the brochure',
			'subhead'  => '{company} keeps batches small enough to know each student, tests every fortnight and shares the numbers with parents instead of a vague progress report.',
			'cta'      => 'Book a free trial class',
			'badges'   => array(
				array( 'value' => 'Small batches', 'label' => 'Attention per student' ),
				array( 'value' => 'Fortnightly tests', 'label' => 'Progress you can see' ),
				array( 'value' => 'Same teacher', 'label' => 'No substitute churn' ),
				array( 'value' => 'Parent updates', 'label' => 'Written, not verbal' ),
			),
			'bento'    => array(
				array( 'badge' => 'Batch', 'title' => 'Small enough to track everyone', 'desc' => 'Batch size is capped so a struggling student is caught in week two, not at the exam.' ),
				array( 'badge' => 'Assessment', 'title' => 'A test every fortnight', 'desc' => 'Short assessments with a written breakdown of what improved and what is still weak.' ),
				array( 'badge' => 'Doubt support', 'title' => 'Doubt slots outside class', 'desc' => 'Fixed hours each week when any student can walk in with questions and no appointment.' ),
				array( 'badge' => 'Parents', 'title' => 'A monthly note home', 'desc' => 'Attendance, test trend and one concrete suggestion — not a marketing circular.' ),
			),
			'process'  => array(
				array( 'title' => 'Assess the current level', 'desc' => 'A short written test and a conversation show which topics are weak, not just which class the student is in.' ),
				array( 'title' => 'Set a term plan', 'desc' => 'A week-by-week plan mapped to the exam or school syllabus, shared with the student and the parent.' ),
				array( 'title' => 'Teach in small batches', 'desc' => 'Live classes with doubt slots, so questions are answered the week they come up.' ),
				array( 'title' => 'Test and report', 'desc' => 'Fortnightly tests and a short parent note that says what improved and what still needs work.' ),
			),
			'about'    => array(
				'title'  => 'Teaching that shows its work',
				'body'   => '{company} keeps batches small enough that every student is asked something in each class. Parents get a plain-language note every fortnight, and revision is built into the term instead of saved for the last week.',
				'tag'    => 'Our classroom',
				'points' => array( 'Small batches, not recorded lectures', 'Fortnightly tests with written feedback', 'Parent updates every two weeks' ),
			),
			'industries' => array(
				array( 'tag' => 'School', 'title' => 'School students, Class 8 to 12', 'desc' => 'Board syllabus support with tests aligned to the school’s own schedule.' ),
				array( 'tag' => 'Competitive', 'title' => 'Competitive exam aspirants', 'desc' => 'Concept-first teaching, weekly mocks and an honest review of where the score is leaking.' ),
				array( 'tag' => 'Skills', 'title' => 'Skill and language courses', 'desc' => 'Practical, portfolio-based courses for students and working professionals.' ),
			),
			'features' => array(
				array( 'title' => 'A free trial class, no deposit', 'desc' => 'Attend a real class with the batch, meet the teacher, then decide.' ),
				array( 'title' => 'Recorded revision sessions', 'desc' => 'Missed a class? The recording and notes are shared the same evening.' ),
				array( 'title' => 'Fee structure written down', 'desc' => 'One page listing what is included, what is extra, and the refund window.' ),
			),
			'proof'    => array(
				'quote'  => 'The fortnightly test sheets told us more in one month than a year of verbal updates. We knew exactly where our daughter stood.',
				'author' => 'Parent',
				'role'   => 'Class 10 batch, Kanpur',
			),
			'pricing'  => array(
				array( 'name' => 'Trial class', 'price' => 'Free', 'period' => 'one class', 'popular' => false, 'features' => array( 'Attend with the live batch', 'Meet the teacher', 'Sample study notes', 'No deposit' ) ),
				array( 'name' => 'Regular batch', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Small batch teaching', 'Fortnightly tests', 'Doubt slots', 'Monthly parent note' ) ),
				array( 'name' => 'Intensive', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Exam-focused plan', 'Weekly mock tests', 'One-to-one review', 'Recorded revision' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Can we attend before paying?', 'a' => 'Yes. The first class is free and there is no deposit or registration fee to book it.' ),
				array( 'q' => 'What if we miss a class?', 'a' => 'The recording and notes are shared the same evening, and the teacher is available in the weekly doubt slot.' ),
			),
		);
	}
	/**
	 * Retail, D2C and e-commerce.
	 *
	 * @return array<string,mixed>
	 */
	private static function retail() {
		return array(
			'label'    => 'Retail, D2C and e-commerce',
			'tagline'  => 'One stock count for the counter and the website',
			'headline' => 'A shop and an online store that agree on the stock',
			'subhead'  => '{company} keeps shelf stock and online orders on one list, so a shirt sold at the counter is never also promised to a delivery later the same day.',
			'cta'      => 'See a sample storefront',
			'badges'   => array(
				array( 'value' => 'Same day', 'label' => 'Dispatch cut-off' ),
				array( 'value' => 'One list', 'label' => 'Counter and online' ),
				array( 'value' => 'No', 'label' => 'Double-selling' ),
				array( 'value' => 'Local', 'label' => 'Delivery team' ),
			),
			'bento'    => array(
				array( 'badge' => 'Counter', 'title' => 'The till is part of the same system', 'desc' => 'A sale at the counter reduces the online count before the customer leaves the shop, not at midnight.' ),
				array( 'badge' => 'Online', 'title' => 'Orders arrive with the full context', 'desc' => 'Size, colour, address and payment status on one screen instead of three apps and a notebook.' ),
				array( 'badge' => 'Returns', 'title' => 'Returns go back into stock with a reason', 'desc' => 'Every returned item is logged with why it came back, so the same sizing mistake shows up in next week’s numbers.' ),
				array( 'badge' => 'Reorder', 'title' => 'Reorder points you can trust', 'desc' => 'Fast movers get a reorder date when the count drops, instead of an empty shelf on a Saturday.' ),
			),
			'process'  => array(
				array( 'title' => 'List the channels you sell on', 'desc' => 'Counter, WhatsApp catalogue, marketplace or your own website — each channel’s stock and pricing rules get written down first.' ),
				array( 'title' => 'Agree one SKU list', 'desc' => 'Size and colour variants are settled once, so the same shirt is one line with options, not four unrelated products.' ),
				array( 'title' => 'Connect the counter and the site', 'desc' => 'Your existing billing software keeps working; the stock list is what starts talking to the website.' ),
				array( 'title' => 'Run a month together', 'desc' => 'We watch the first month’s returns and stockouts with your team, then hand over the weekly routine in writing.' ),
			),
			'about'    => array(
				'title'  => 'Run by people who count the stock, not just the visits',
				'body'   => '{company} works with owner-run shops that sell across the counter and online. We start with what is on the shelf, then make the website read from the same list, so the shop and the storefront cannot disagree.',
				'tag'    => 'Who we are',
				'points' => array( 'Stock list settled before any integration', 'Your existing billing stays as it is', 'Written weekly routine for the staff' ),
			),
			'industries' => array(
				array( 'tag' => 'Apparel', 'title' => 'Clothing and footwear stores', 'desc' => 'Size and colour variants on one line, with returns counted against the right product.' ),
				array( 'tag' => 'Home', 'title' => 'Home and lifestyle shops', 'desc' => 'Fragile items get their own packing note, and the delivery team sees it before loading.' ),
				array( 'tag' => 'Grocery', 'title' => 'Grocery and essentials', 'desc' => 'Fast-moving lines with a reorder date, so the shop does not run dry between visits.' ),
			),
			'features' => array(
				array( 'title' => 'A stock count the staff actually update', 'desc' => 'One screen, one number per line, and a short list of what changed at close of day.' ),
				array( 'title' => 'Orders and counter sales in one daily total', 'desc' => 'The evening total includes both, so the day closes with one figure instead of two arguments.' ),
				array( 'title' => 'Returns that teach you something', 'desc' => 'Reason codes attached to every return, summarised weekly instead of left in a register.' ),
			),
			'proof'    => array(
				'quote'  => 'The Sunday stock count used to take the whole evening. Now we check the day’s list and know what to reorder before we open on Monday.',
				'author' => 'Store owner',
				'role'   => 'Apparel retail, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Counter', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'One shop', 'Stock list and reorder points', 'Daily sales total', 'Email support' ) ),
				array( 'name' => 'Omnichannel', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Website stock sync', 'Online order queue', 'Returns with reason codes', 'Onboarding workshop' ) ),
				array( 'name' => 'Multi-store', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Several counters, one list', 'Inter-store transfers', 'Marketplace orders', 'Named account manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do we have to change our billing software?', 'a' => 'No. The billing software keeps printing bills; the stock list is the part that connects to the website.' ),
				array( 'q' => 'What happens to old stock data?', 'a' => 'Your current SKU list is imported once and checked against a physical count before the website starts selling from it.' ),
			),
		);
	}

	/**
	 * Transport, logistics and warehousing.
	 *
	 * @return array<string,mixed>
	 */
	private static function logistics() {
		return array(
			'label'    => 'Transport, logistics and warehousing',
			'tagline'  => 'Dispatch, trip status and proof of delivery in one board',
			'headline' => 'A dispatch board that matches the invoice at the end of the day',
			'subhead'  => '{company} plans the day’s loads in the morning and knows by evening which consignments are delivered, delayed or still on the road — without calling three drivers.',
			'cta'      => 'Book a dispatch walkthrough',
			'badges'   => array(
				array( 'value' => 'Morning', 'label' => 'Dispatch plan' ),
				array( 'value' => 'Per stop', 'label' => 'Status updates' ),
				array( 'value' => 'POD', 'label' => 'On file' ),
				array( 'value' => 'Local', 'label' => 'Operations desk' ),
			),
			'bento'    => array(
				array( 'badge' => 'Planning', 'title' => 'Routes planned from today’s loads', 'desc' => 'Vehicles, drivers and consignments are matched each morning instead of carrying yesterday’s plan forward.' ),
				array( 'badge' => 'Updates', 'title' => 'One update per stop', 'desc' => 'Drivers send a short WhatsApp message at pickup and delivery; the board reads it into the consignment record.' ),
				array( 'badge' => 'Documents', 'title' => 'Proof of delivery attached to the trip', 'desc' => 'The signed slip or photo sits with the consignment, not in a cab folder that reaches the office next week.' ),
				array( 'badge' => 'Billing', 'title' => 'The invoice waits for the proof', 'desc' => 'A consignment cannot be billed until its delivery proof is on file, so disputes start with the document in hand.' ),
			),
			'process'  => array(
				array( 'title' => 'List the trips', 'desc' => 'Today’s loads, vehicles and drivers written on one board, with the customer’s promised window next to each consignment.' ),
				array( 'title' => 'Set the checkpoints', 'desc' => 'Two or three checkpoints per trip — loaded, in transit, delivered — because more than that nobody updates.' ),
				array( 'title' => 'Put drivers on WhatsApp', 'desc' => 'No new app for the driver: one short message per checkpoint, read into the trip record by the office.' ),
				array( 'title' => 'Close the day with proofs', 'desc' => 'The evening review lists delivered, delayed and undelivered consignments, each with its proof or its reason.' ),
			),
			'about'    => array(
				'title'  => 'A dispatch desk, not a call centre',
				'body'   => '{company} runs the board with your operations team, not instead of it. The people who speak to drivers stay the same; what changes is that every trip has a written status and a proof, so the evening reconciliation stops being a round of phone calls.',
				'tag'    => 'Our operations desk',
				'points' => array( 'Board built around your existing routes', 'Drivers keep using WhatsApp', 'Daily close with proofs attached' ),
			),
			'industries' => array(
				array( 'tag' => 'FTL', 'title' => 'Full-truck-load operators', 'desc' => 'One consignment per vehicle, with loading and unloading checkpoints and a proof for each end.' ),
				array( 'tag' => 'Last mile', 'title' => 'Last-mile delivery teams', 'desc' => 'Many small stops per route, with failed-delivery reasons captured at the door.' ),
				array( 'tag' => 'Warehousing', 'title' => 'Warehouses and 3PL', 'desc' => 'Inward, outward and stock movement per client, so a customer query is answered from a record.' ),
			),
			'features' => array(
				array( 'title' => 'A morning board that takes ten minutes', 'desc' => 'Vehicles, drivers and consignments in one view, printed or opened on a phone at the gate.' ),
				array( 'title' => 'Status that comes from the driver', 'desc' => 'Short WhatsApp messages update the trip, so the office does not chase every stop by call.' ),
				array( 'title' => 'Proof before invoice', 'desc' => 'Billing waits for the delivery proof, which shortens the argument when a customer disputes a consignment.' ),
			),
			'proof'    => array(
				'quote'  => 'The evening reconciliation used to be six phone calls. Now we open the board, see which proofs are missing and call only those drivers.',
				'author' => 'Transport manager',
				'role'   => 'Fleet operator, Kanpur',
			),
			'pricing'  => array(
				array( 'name' => 'Per trip', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Trip board', 'Checkpoint updates', 'Proof upload', 'Email support' ) ),
				array( 'name' => 'Monthly desk', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Unlimited trips', 'Driver WhatsApp updates', 'Daily close report', 'Onboarding for the desk' ) ),
				array( 'name' => 'Fleet', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Multiple branches', 'Customer tracking link', 'Billing from proofs', 'Named account manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do drivers need smartphones?', 'a' => 'Any phone that runs WhatsApp is enough. There is no app to install for the driver.' ),
				array( 'q' => 'Can customers see the status?', 'a' => 'A read-only tracking link can be shared per consignment, showing the checkpoints and the promised window.' ),
			),
		);
	}

	/**
	 * Construction, interiors and contracting.
	 *
	 * @return array<string,mixed>
	 */
	private static function construction() {
		return array(
			'label'    => 'Construction, interiors and contracting',
			'tagline'  => 'Site updates, material lists and handover in one file',
			'headline' => 'A site file the client and the mason can both follow',
			'subhead'  => '{company} shares progress, material lists and pending approvals in one place, so a week of work never waits on a phone call that nobody picks up.',
			'cta'      => 'Request a site walkthrough',
			'badges'   => array(
				array( 'value' => 'Weekly', 'label' => 'Progress note' ),
				array( 'value' => 'One', 'label' => 'Material list' ),
				array( 'value' => 'Photos', 'label' => 'With every update' ),
				array( 'value' => 'Written', 'label' => 'Handover' ),
			),
			'bento'    => array(
				array( 'badge' => 'Progress', 'title' => 'A photo and a paragraph per room', 'desc' => 'Dated updates, so a client who is out of town sees the same site the supervisor sees.' ),
				array( 'badge' => 'Materials', 'title' => 'One list per stage', 'desc' => 'What is ordered, what has arrived and what is short — before the mason reaches that stage, not after.' ),
				array( 'badge' => 'Approvals', 'title' => 'Decisions asked once, in writing', 'desc' => 'A tile or fitting choice is recorded with a date and a photo, so nothing is re-argued at handover.' ),
				array( 'badge' => 'Handover', 'title' => 'The snag list closes with photos', 'desc' => 'Every open item has an owner and a photo; the file closes when the photos match.' ),
			),
			'process'  => array(
				array( 'title' => 'Measure and quote', 'desc' => 'A room-by-room measurement and a written scope, so the quote and the site file start from the same numbers.' ),
				array( 'title' => 'Lock the stage plan', 'desc' => 'Carpentry, electrical, plumbing and paint in the order the site actually runs, with a date per stage.' ),
				array( 'title' => 'Send a weekly update', 'desc' => 'Photos, work done, work next week and anything the client must decide — one message every Friday.' ),
				array( 'title' => 'Close with a snag list', 'desc' => 'Open items are listed with an owner and a photo, and the file closes when the photos match the finish.' ),
			),
			'about'    => array(
				'title'  => 'Built on site, documented as it goes',
				'body'   => '{company} runs a small number of sites at a time so the supervisor is on site, not in traffic. The file is written during the work — measurements, material dates, client decisions — which is why the handover conversation is short.',
				'tag'    => 'Who we are',
				'points' => array( 'Room-by-room scope before work starts', 'One supervisor per site', 'Photos attached to every stage' ),
			),
			'industries' => array(
				array( 'tag' => 'Interiors', 'title' => 'Home interiors', 'desc' => 'Carpentry, electrical and paint in one stage plan, with client choices recorded as they are made.' ),
				array( 'tag' => 'Commercial', 'title' => 'Office and retail fit-outs', 'desc' => 'Work scheduled around trading hours, with nightly progress notes the manager can forward.' ),
				array( 'tag' => 'Civil', 'title' => 'Civil contracting', 'desc' => 'Measurement books, material slips and labour dates kept in the same file as the client updates.' ),
			),
			'features' => array(
				array( 'title' => 'A scope everyone signs once', 'desc' => 'Room-by-room inclusions and exclusions, so the extra charge conversation does not start on the last day.' ),
				array( 'title' => 'Material dates before the stage', 'desc' => 'Each stage lists what must arrive and when, which turns a delay into a visible date instead of a surprise.' ),
				array( 'title' => 'A handover file, not a handover speech', 'desc' => 'Photographs per room, warranty papers and the snag list in one folder the client keeps.' ),
			),
			'proof'    => array(
				'quote'  => 'We were in another city for the whole job. The Friday photos and the material list meant we never had to ask what was happening on site.',
				'author' => 'Homeowner',
				'role'   => '3BHK interiors, Barra, Kanpur',
			),
			'pricing'  => array(
				array( 'name' => 'Consultation', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Site visit', 'Room-by-room measurement', 'Written scope', 'Stage plan' ) ),
				array( 'name' => 'Full interiors', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Design and execution', 'Weekly photo updates', 'Material schedule', 'Snag list close-out' ) ),
				array( 'name' => 'Turnkey', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Civil plus interiors', 'Single point of contact', 'Labour and material tracking', 'Handover file' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'How often will we get updates?', 'a' => 'One written update every week with photographs, plus a message the same day if something needs your decision.' ),
				array( 'q' => 'Can we visit the site ourselves?', 'a' => 'Yes, and the same file is used on site, so what you see on the visit matches the record.' ),
			),
		);
	}

	/**
	 * Hotels, travel and hospitality.
	 *
	 * @return array<string,mixed>
	 */
	private static function hospitality() {
		return array(
			'label'    => 'Hotels, travel and hospitality',
			'tagline'  => 'Bookings, rooms and guest follow-up on one calendar',
			'headline' => 'A front desk that answers before the guest asks twice',
			'subhead'  => '{company} keeps room availability, booking notes and arrival details in one calendar, so check-in takes a minute instead of a phone call to the manager.',
			'cta'      => 'Request a walkthrough',
			'badges'   => array(
				array( 'value' => 'Direct', 'label' => 'Bookings' ),
				array( 'value' => 'One', 'label' => 'Availability calendar' ),
				array( 'value' => 'Walk-in', 'label' => 'Friendly' ),
				array( 'value' => 'Local', 'label' => 'Front desk' ),
			),
			'bento'    => array(
				array( 'badge' => 'Availability', 'title' => 'One calendar for every channel', 'desc' => 'Walk-ins, phone bookings and travel agents read the same room count, so a room is not sold twice in one evening.' ),
				array( 'badge' => 'Arrival', 'title' => 'Guest notes arrive with the booking', 'desc' => 'Late arrival, early check-in, a birthday or a Jain meal — written on the booking, visible at the desk.' ),
				array( 'badge' => 'Rooms', 'title' => 'Housekeeping knows the order', 'desc' => 'The day’s departures and arrivals are printed once, so rooms are cleaned in the order they are needed.' ),
				array( 'badge' => 'Follow-up', 'title' => 'Review requests after checkout', 'desc' => 'One message the next morning with a direct booking link, instead of a discount war with an aggregator.' ),
			),
			'process'  => array(
				array( 'title' => 'List the room types', 'desc' => 'Each type with its rate card and what is included, so the desk quotes the same price every time.' ),
				array( 'title' => 'Connect the channels', 'desc' => 'Travel agents, phone bookings and walk-ins feed one calendar instead of three registers.' ),
				array( 'title' => 'Write the arrival routine', 'desc' => 'A short checklist per arrival — room ready, note read, key and Wi-Fi slip — that the desk follows without asking.' ),
				array( 'title' => 'Close the loop', 'desc' => 'Departure, review request and any complaint recorded on the guest’s booking for the next stay.' ),
			),
			'about'    => array(
				'title'  => 'Run by people who host, not just manage',
				'body'   => '{company} keeps the property small enough that the desk knows the guest. The calendar and the booking notes exist to protect that — so a returning guest is recognised, and a special request is not lost between shifts.',
				'tag'    => 'Who we are',
				'points' => array( 'One calendar across every channel', 'Notes visible at check-in', 'Direct booking link for repeat guests' ),
			),
			'industries' => array(
				array( 'tag' => 'Stays', 'title' => 'Boutique hotels and homestays', 'desc' => 'Few rooms, high care: guest notes on the booking and a direct booking link after checkout.' ),
				array( 'tag' => 'Events', 'title' => 'Banquets and event venues', 'desc' => 'Halls, catering and decor dates in one calendar, so two events never fight for the same evening.' ),
				array( 'tag' => 'Travel', 'title' => 'Travel desks and tour operators', 'desc' => 'Itineraries, pickups and hotel confirmations attached to one trip file per guest.' ),
			),
			'features' => array(
				array( 'title' => 'Bookings that carry the details', 'desc' => 'Arrival time, meal preference and occasion stored on the booking, printed with the day sheet.' ),
				array( 'title' => 'A day sheet the desk actually uses', 'desc' => 'Arrivals, departures and rooms to clean in one page, refreshed each morning.' ),
				array( 'title' => 'Direct bookings from repeat guests', 'desc' => 'A checkout message with the direct link, so the second stay does not pay commission.' ),
			),
			'proof'    => array(
				'quote'  => 'The guest mentioned a Jain meal while booking, and the kitchen already knew at breakfast. That is the whole point of writing it down once.',
				'author' => 'Property owner',
				'role'   => 'Boutique stay, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Per room', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Availability calendar', 'Booking notes', 'Day sheet', 'Email support' ) ),
				array( 'name' => 'Full property', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'All room types', 'Channel sync', 'Review follow-up', 'Front desk training' ) ),
				array( 'name' => 'Group', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Multiple properties', 'Banquet and event calendar', 'Travel desk itineraries', 'Named account manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do we have to leave our booking channels?', 'a' => 'No. The calendar can read from the channels you already use; the aim is one room count, not one vendor.' ),
				array( 'q' => 'Can the desk use it on a phone?', 'a' => 'Yes. The day sheet and check-in notes are built for a phone first, because that is what the desk holds.' ),
			),
		);
	}

	/**
	 * CA, legal and professional consulting.
	 *
	 * @return array<string,mixed>
	 */
	private static function legal() {
		return array(
			'label'    => 'CA, legal and professional consulting',
			'tagline'  => 'Engagements, deadlines and documents in one file',
			'headline' => 'A practice file that never misses a compliance date',
			'subhead'  => '{company} keeps every engagement, deadline and document in one place, so a filing date does not depend on a reminder set on someone’s personal phone.',
			'cta'      => 'Request a consultation',
			'badges'   => array(
				array( 'value' => 'Fixed', 'label' => 'Engagement scope' ),
				array( 'value' => 'One', 'label' => 'File per client' ),
				array( 'value' => 'Deadline', 'label' => 'Reminders' ),
				array( 'value' => 'Quarterly', 'label' => 'Review' ),
			),
			'bento'    => array(
				array( 'badge' => 'Engagements', 'title' => 'Scope agreed before the work', 'desc' => 'What is included, what is billed separately and who at the client sends what — written before the first filing.' ),
				array( 'badge' => 'Deadlines', 'title' => 'One compliance calendar', 'desc' => 'Every client’s dates on one list, with the documents required and who is waiting on whom.' ),
				array( 'badge' => 'Documents', 'title' => 'Paper chased in one thread', 'desc' => 'A short list per filing, sent once, with the missing items named instead of a general request.' ),
				array( 'badge' => 'Review', 'title' => 'A quarterly note, not a surprise bill', 'desc' => 'What was filed, what is coming and what it costs, sent before the client has to ask.' ),
			),
			'process'  => array(
				array( 'title' => 'Share the engagement list', 'desc' => 'Every client, the service and the filing frequency written on one page, so nothing is remembered informally.' ),
				array( 'title' => 'Fix the compliance calendar', 'desc' => 'Dates for each client, with the documents required and the person responsible at both ends.' ),
				array( 'title' => 'Move documents into one folder', 'desc' => 'One folder per client per year, with a naming rule, so a notice or an old return is found in a minute.' ),
				array( 'title' => 'Review every quarter', 'desc' => 'A short written note per client: filed, pending and next quarter’s dates.' ),
			),
			'about'    => array(
				'title'  => 'A small practice, deliberately',
				'body'   => '{company} takes a limited number of clients so the person who understands the file is the person who answers the phone. The calendar and the folders exist so that small size is a promise about attention, not a risk to your filing dates.',
				'tag'    => 'Who we are',
				'points' => array( 'Engagement scope in writing', 'One folder per client per year', 'Quarterly note before the invoice' ),
			),
			'industries' => array(
				array( 'tag' => 'Tax', 'title' => 'GST and income tax', 'desc' => 'Monthly and quarterly filings on one calendar, with the documents named in advance.' ),
				array( 'tag' => 'Compliance', 'title' => 'Company and ROC compliance', 'desc' => 'Annual filings and board dates tracked per company, with a reminder before the deadline week.' ),
				array( 'tag' => 'Advisory', 'title' => 'Litigation and advisory support', 'desc' => 'Case papers, hearing dates and correspondence kept in the same file as the client’s accounts.' ),
			),
			'features' => array(
				array( 'title' => 'A calendar that names the pending item', 'desc' => 'Not “documents awaited” but the exact slip, invoice or signature that is missing.' ),
				array( 'title' => 'Folders a new assistant can follow', 'desc' => 'Client, year and filing in the path, so work does not stop when one person is on leave.' ),
				array( 'title' => 'A quarterly note the client reads', 'desc' => 'Filed, pending and next dates in plain language, sent before the client thinks to ask.' ),
			),
			'proof'    => array(
				'quote'  => 'We stopped finding out about a missing document on the last day. The list comes a fortnight early and names exactly what is needed.',
				'author' => 'Partner',
				'role'   => 'Chartered accountancy firm, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Compliance retainer', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Monthly filings', 'Document checklist', 'Deadline reminders', 'Email support' ) ),
				array( 'name' => 'Advisory', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Compliance plus advisory', 'Quarterly review note', 'Notice and query support', 'Named contact' ) ),
				array( 'name' => 'Full practice', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Multiple entities', 'ROC and board calendar', 'Litigation file tracking', 'Partner review meetings' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Can you take over an existing file?', 'a' => 'Yes. The handover starts with the last filed returns and the open notices, checked against the client’s own records.' ),
				array( 'q' => 'How are fees agreed?', 'a' => 'The scope is written before work starts, and anything outside it is quoted separately in writing.' ),
			),
		);
	}

	/**
	 * Fintech, payments and lending.
	 *
	 * @return array<string,mixed>
	 */
	private static function fintech() {
		return array(
			'label'    => 'Fintech, payments and lending',
			'tagline'  => 'Onboarding, repayments and compliance in one clear trail',
			'headline' => 'Every payment has a paper trail, not a spreadsheet',
			'subhead'  => '{company} keeps customer onboarding, repayment status and compliance checks in one workspace, so a missed follow-up is visible before it becomes a bad loan.',
			'cta'      => 'Request a product walkthrough',
			'badges'   => array(
				array( 'value' => 'Same day', 'label' => 'Onboarding reply' ),
				array( 'value' => 'Fixed', 'label' => 'Fee schedule' ),
				array( 'value' => 'Dated', 'label' => 'Audit trail' ),
				array( 'value' => 'Local', 'label' => 'Support in IST' ),
			),
			'bento'    => array(
				array( 'badge' => 'Onboarding', 'title' => 'A KYC checklist that does not lose a document', 'desc' => 'Every customer record shows what is received, what is pending and who owes the next item.' ),
				array( 'badge' => 'Repayment', 'title' => 'Reminders with a named owner', 'desc' => 'Due dates, grace periods and collection notes sit beside the customer record instead of in a separate spreadsheet.' ),
				array( 'badge' => 'Reconciliation', 'title' => 'A daily match that explains itself', 'desc' => 'Settlements are compared with the ledger, and a mismatch shows the transaction it belongs to.' ),
				array( 'badge' => 'Compliance', 'title' => 'Notes that cannot be quietly edited', 'desc' => 'Material decisions are dated and attributed, so a review can follow the reasoning rather than reconstruct it.' ),
			),
			'process'  => array(
				array( 'title' => 'Map the customer journey', 'desc' => 'From first enquiry to onboarding, draw and repayment — with the hand-offs that currently happen in WhatsApp.' ),
				array( 'title' => 'Connect the money side', 'desc' => 'Payment confirmations and settlement files are matched to customer records without double entry.' ),
				array( 'title' => 'Set the follow-up rules', 'desc' => 'A small number of dates and owners per customer, so collections does not depend on someone remembering.' ),
				array( 'title' => 'Review the exceptions', 'desc' => 'A weekly look at pending documents, overdue reminders and unmatched settlements.' ),
			),
			'about'    => array(
				'title'  => 'Built for regulated, small teams',
				'body'   => '{company} works with teams that would rather keep a clean record than explain a missing one. The workspace is designed around evidence — what was received, when it was checked and who decided — because in lending and payments the audit trail is the product.',
				'tag'    => 'Who we are',
				'points' => array( 'Document checks recorded against a date', 'Settlement matching without double entry', 'A weekly exception report, not a mystery' ),
			),
			'industries' => array(
				array( 'tag' => 'NBFCs', 'title' => 'Lending operations', 'desc' => 'Application documents, eligibility checks and drawdown dates on one timeline per customer.' ),
				array( 'tag' => 'Payments', 'title' => 'Merchant and gateway teams', 'desc' => 'Settlement status and dispute notes kept beside the merchant record.' ),
				array( 'tag' => 'Wealth', 'title' => 'Advisory and portfolio teams', 'desc' => 'Client documents, review dates and next actions in a single, private file.' ),
			),
			'features' => array(
				array( 'title' => 'A checklist that names the missing slip', 'desc' => 'Not “documents awaited” but the exact KYC page, invoice or signature that is outstanding.' ),
				array( 'title' => 'Repayment reminders with a clear owner', 'desc' => 'Each reminder is assigned, dated and closed, so a quiet week is visible before it becomes a loss.' ),
				array( 'title' => 'A reconciliation view that explains a mismatch', 'desc' => 'The settlement line and the ledger entry sit side by side, with the difference named.' ),
			),
			'proof'    => array(
				'quote'  => 'We used to find out about a missing document when the cheque was already due. The checklist now tells us a week earlier, and it names the exact page.',
				'author' => 'Operations lead',
				'role'   => 'Lending company, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Starter', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'One customer list', 'Document checklist', 'Payment reminders', 'Email support' ) ),
				array( 'name' => 'Growth', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Settlement matching', 'Role-based access', 'Weekly exception report', 'Onboarding workshop' ) ),
				array( 'name' => 'Custom', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Custom approval stages', 'Audit export', 'API access', 'Named account manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do you store sensitive customer data?', 'a' => 'Only what the workflow needs, with the access controls your team already uses. The demo shows the structure; production permissions are configured with your policies.' ),
				array( 'q' => 'Can we keep our existing payment provider?', 'a' => 'Yes. The workspace can sit beside the provider and reconcile its settlement files; it does not ask you to change processors.' ),
			),
		);
	}

	/**
	 * Manufacturing, industrial supply and OEM work.
	 *
	 * @return array<string,mixed>
	 */
	private static function manufacturing() {
		return array(
			'label'    => 'Manufacturing, industrial supply and OEM',
			'tagline'  => 'Quotes, orders and dispatch proof on one trail',
			'headline' => 'From quotation to dispatch without a paper chase',
			'subhead'  => '{company} tracks enquiries, approved quotations, material availability and dispatch proof in one place, so a customer asking for an update gets a straight answer.',
			'cta'      => 'Book a dispatch walkthrough',
			'badges'   => array(
				array( 'value' => 'One', 'label' => 'Quote version' ),
				array( 'value' => 'Dated', 'label' => 'Dispatch record' ),
				array( 'value' => 'Photo', 'label' => 'Proof of shipment' ),
				array( 'value' => 'Local', 'label' => 'Stock visibility' ),
			),
			'bento'    => array(
				array( 'badge' => 'Quotation', 'title' => 'A quote that cannot overwrite itself', 'desc' => 'Revisions are dated and attached, so a customer and a supplier are always discussing the same version.' ),
				array( 'badge' => 'Order board', 'title' => 'One order, every stage', 'desc' => 'Approved, in production, awaiting material and ready to dispatch — visible without a phone call to the floor.' ),
				array( 'badge' => 'Materials', 'title' => 'A shortage surfaced before the promise date', 'desc' => 'Lead times are attached to the order, so a shortfall becomes a conversation early instead of a missed dispatch.' ),
				array( 'badge' => 'Dispatch', 'title' => 'Proof that closes the order', 'desc' => 'A photograph of the loaded consignment and the signed note are stored against the order.' ),
			),
			'process'  => array(
				array( 'title' => 'Map the product lines', 'desc' => 'The three or four families that generate most enquiries, with the documents each one needs.' ),
				array( 'title' => 'Connect stock and production', 'desc' => 'A lightweight status feed from the shop floor, not a parallel spreadsheet maintained by hand.' ),
				array( 'title' => 'Set the dispatch record', 'desc' => 'A photo, a weight or pallet count and the customer’s acknowledgement attached to the order.' ),
				array( 'title' => 'Review exceptions weekly', 'desc' => 'Orders where a promise date is at risk, with the reason and the owner named.' ),
			),
			'about'    => array(
				'title'  => 'A small factory’s discipline, made visible',
				'body'   => '{company} runs production in batches, so the customer-facing record has to be as reliable as the shop-floor one. The workspace keeps the quotation, the material position and the dispatch proof together — the three things a buyer asks for first.',
				'tag'    => 'Who we are',
				'points' => array( 'Versioned quotations', 'Material status before dispatch', 'Photographic proof for every shipment' ),
			),
			'industries' => array(
				array( 'tag' => 'Fabrication', 'title' => 'Steel and component work', 'desc' => 'Cut-to-size orders with revision history and a dispatch photo against the job number.' ),
				array( 'tag' => 'Packaging', 'title' => 'Print and packaging suppliers', 'desc' => 'Proof approvals, print runs and dispatch dates on one order record.' ),
				array( 'tag' => 'Components', 'title' => 'OEM and replacement parts', 'desc' => 'Repeat orders, batch numbers and short-supply alerts before an order slips.' ),
			),
			'features' => array(
				array( 'title' => 'Quotations that keep their history', 'desc' => 'Every revision is dated and attached, so the customer and the production team see the same scope.' ),
				array( 'title' => 'A dispatch record with proof', 'desc' => 'Photo, pallet count and acknowledgement are stored against the order, not buried in an email thread.' ),
				array( 'title' => 'Shortage alerts before the promise date', 'desc' => 'A missing material becomes a visible risk while there is still time to re-sequence the job.' ),
			),
			'proof'    => array(
				'quote'  => 'The customer used to call three times a week to ask where the order was. Now the dispatch photo and the dated status answer it before the call.',
				'author' => 'Production manager',
				'role'   => 'Fabrication workshop, Kanpur',
			),
			'pricing'  => array(
				array( 'name' => 'Workshop', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Order board', 'Quotation history', 'Dispatch photos', 'Email support' ) ),
				array( 'name' => 'Production', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Material status', 'Shortage alerts', 'Customer tracking link', 'Named contact' ) ),
				array( 'name' => 'OEM', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Batch traceability', 'API feed', 'Custom approval stages', 'On-site training' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Will this replace our ERP?', 'a' => 'No. It is designed to sit beside the ERP and expose the customer-facing status that is otherwise buried in production reports.' ),
				array( 'q' => 'How do we handle partial dispatches?', 'a' => 'Each dispatch is recorded separately against the order, with the remaining quantity updated — so a split shipment does not lose its history.' ),
			),
		);
	}

	/**
	 * Wellness, fitness, spa and nutrition practices.
	 *
	 * @return array<string,mixed>
	 */
	private static function wellness() {
		return array(
			'label'    => 'Wellness, fitness, spa and nutrition',
			'tagline'  => 'Bookings, private notes and follow-ups that stay with the client',
			'headline' => 'A calm front desk that remembers every client',
			'subhead'  => '{company} keeps appointments, treatment notes and follow-ups in one place, so a returning client does not have to explain the last session again.',
			'cta'      => 'Book a studio walkthrough',
			'badges'   => array(
				array( 'value' => 'One', 'label' => 'Client record' ),
				array( 'value' => 'Private', 'label' => 'Treatment notes' ),
				array( 'value' => 'Gentle', 'label' => 'Follow-up' ),
				array( 'value' => 'Local', 'label' => 'Booking support' ),
			),
			'bento'    => array(
				array( 'badge' => 'Appointments', 'title' => 'A calendar that survives a busy week', 'desc' => 'Double-booking is blocked, cancellations free the slot and reminders go out before the appointment.' ),
				array( 'badge' => 'Client notes', 'title' => 'Private context, not a public diary', 'desc' => 'Treatment preferences and relevant history are visible to staff who need them, not pasted into a shared chat.' ),
				array( 'badge' => 'Packages', 'title' => 'Balances without a spreadsheet', 'desc' => 'Sessions purchased, used and expired are tracked against the client, with a clear renewal prompt.' ),
				array( 'badge' => 'Follow-up', 'title' => 'A check-in that does not feel pushy', 'desc' => 'A short, timed message after a missed or completed session, with the staff member named.' ),
			),
			'process'  => array(
				array( 'title' => 'Map the services', 'desc' => 'The treatments, packages and durations that matter, so the booking form asks only what is needed.' ),
				array( 'title' => 'Connect the calendar', 'desc' => 'Existing booking tools can stay; the workspace keeps the client context beside the appointment.' ),
				array( 'title' => 'Set the package rules', 'desc' => 'How sessions are deducted, expired or paused, so a balance is never a guess.' ),
				array( 'title' => 'Review the week', 'desc' => 'Upcoming appointments, unfilled slots and clients due for a follow-up.' ),
			),
			'about'    => array(
				'title'  => 'Care that continues after the session',
				'body'   => '{company} believes the best front desk is invisible: the client arrives, remembers the conversation from last time, and leaves with something booked. The workspace keeps that continuity without asking anyone to remember every detail.',
				'tag'    => 'Who we are',
				'points' => array( 'Private notes with clear access', 'Package balances in one view', 'Follow-up assigned to a named person' ),
			),
			'industries' => array(
				array( 'tag' => 'Fitness', 'title' => 'Studios and coaches', 'desc' => 'Class bookings, attendance and package balances in one place, without a second spreadsheet.' ),
				array( 'tag' => 'Spa', 'title' => 'Treatment rooms', 'desc' => 'Room schedules, client preferences and therapist notes kept private and close at hand.' ),
				array( 'tag' => 'Nutrition', 'title' => 'Consultations and plans', 'desc' => 'Follow-up dates and plan versions stored beside the client record, not in a separate document.' ),
			),
			'features' => array(
				array( 'title' => 'A client record that survives staff changes', 'desc' => 'Preferences, allergies and history are attached to the client, not trapped in one therapist’s notebook.' ),
				array( 'title' => 'Package balances without a spreadsheet', 'desc' => 'Sessions used, remaining and expiring are visible at booking, so there is no awkward conversation at the counter.' ),
				array( 'title' => 'Follow-up with a named owner', 'desc' => 'A missed session can generate a gentle check-in without becoming a generic blast.' ),
			),
			'proof'    => array(
				'quote'  => 'Clients stopped repeating their history. The note from last month was already there, and the therapist could start the conversation where it mattered.',
				'author' => 'Studio founder',
				'role'   => 'Pilates and wellness studio, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Practitioner', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'One client calendar', 'Private notes', 'Package tracking', 'Email support' ) ),
				array( 'name' => 'Studio', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Multiple staff', 'Room scheduling', 'Client reminders', 'Follow-up templates' ) ),
				array( 'name' => 'Multi-site', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Shared client records', 'Site-level reporting', 'Role-based access', 'Named account manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'How private are the notes?', 'a' => 'Notes are visible only to staff who need them for the appointment; access can be limited by role or site.' ),
				array( 'q' => 'Can clients book themselves?', 'a' => 'Yes. A booking link can show only the services and slots you choose, while staff keep the fuller client record.' ),
			),
		);
	}

	/**
	 * Automotive dealerships, workshops and fleet service.
	 *
	 * @return array<string,mixed>
	 */
	private static function automotive() {
		return array(
			'label'    => 'Automotive, dealerships and service',
			'tagline'  => 'Service history, reminders and enquiries in one bay',
			'headline' => 'Every vehicle’s history in one place',
			'subhead'  => '{company} keeps service bookings, parts notes and customer reminders together, so the next visit starts with the full history instead of a blank form.',
			'cta'      => 'Book a service walkthrough',
			'badges'   => array(
				array( 'value' => 'One', 'label' => 'Vehicle history' ),
				array( 'value' => 'Dated', 'label' => 'Service record' ),
				array( 'value' => 'Visible', 'label' => 'Parts status' ),
				array( 'value' => 'Local', 'label' => 'Collection reminder' ),
			),
			'bento'    => array(
				array( 'badge' => 'Booking', 'title' => 'A bay schedule that reflects reality', 'desc' => 'Appointments, duration and vehicle details are in one view, so a job is not double-booked or left waiting.' ),
				array( 'badge' => 'History', 'title' => 'Service notes that follow the car', 'desc' => 'Repairs, parts and previous concerns are attached to the vehicle, not scattered across paper tickets.' ),
				array( 'badge' => 'Parts', 'title' => 'Status the customer can see', 'desc' => 'Ordered, arriving and fitted are separate states, so an enquiry gets a precise answer.' ),
				array( 'badge' => 'Reminders', 'title' => 'A nudge before the next service', 'desc' => 'A timed reminder based on mileage or the last visit, with a clear call to action.' ),
			),
			'process'  => array(
				array( 'title' => 'Import the vehicle history', 'desc' => 'Existing service records are brought in once, so the next visit starts with context rather than a blank form.' ),
				array( 'title' => 'Connect the booking calendar', 'desc' => 'Appointments and bay availability stay in sync, including cancellations and overruns.' ),
				array( 'title' => 'Set the reminder rules', 'desc' => 'A small number of triggers — time, mileage or a failed appointment — rather than a single generic message.' ),
				array( 'title' => 'Review the week', 'desc' => 'Vehicles waiting on parts, jobs at risk and customers due for a reminder.' ),
			),
			'about'    => array(
				'title'  => 'A workshop that answers before the customer asks',
				'body'   => '{company} knows that a service visit is as much about trust as about the repair. The workspace keeps the vehicle’s history, the parts position and the next reminder together, so the customer hears the same answer from whoever picks up the phone.',
				'tag'    => 'Who we are',
				'points' => array( 'One vehicle history per customer', 'Parts status visible to the customer', 'Reminders tied to real service intervals' ),
			),
			'industries' => array(
				array( 'tag' => 'Dealerships', 'title' => 'Sales and service', 'desc' => 'Vehicle records, service bookings and follow-ups in one place across departments.' ),
				array( 'tag' => 'Workshops', 'title' => 'Independent garages', 'desc' => 'Repair history, parts notes and bay scheduling without a paper trail.' ),
				array( 'tag' => 'Fleet', 'title' => 'Fleet and leasing', 'desc' => 'Service intervals and vehicle status across a small number of vehicles.' ),
			),
			'features' => array(
				array( 'title' => 'A history that does not live in paper', 'desc' => 'Previous repairs, parts and customer concerns are attached to the vehicle, not re-typed at every visit.' ),
				array( 'title' => 'Service-due reminders that reduce no-shows', 'desc' => 'A short reminder before the due date, with the booking link and the vehicle’s last service attached.' ),
				array( 'title' => 'Parts status the customer can see', 'desc' => '“Ordered”, “arriving” and “fitted” are distinct, so an enquiry gets a precise answer instead of a guess.' ),
			),
			'proof'    => array(
				'quote'  => 'The customer came in asking about a noise we had already noted two visits ago. The history was on screen, so we could deal with the actual concern instead of starting over.',
				'author' => 'Service advisor',
				'role'   => 'Independent workshop, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Workshop', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Vehicle history', 'Booking calendar', 'Parts status', 'Email support' ) ),
				array( 'name' => 'Dealership', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Sales and service records', 'Reminder campaigns', 'Role-based access', 'Reporting' ) ),
				array( 'name' => 'Fleet', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Multi-vehicle dashboard', 'Interval-based reminders', 'Exportable service history', 'Named account manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Can we import history from another system?', 'a' => 'Yes. A one-time import of vehicle and repair records is possible; the format is agreed before the transfer.' ),
				array( 'q' => 'How do we handle warranty jobs?', 'a' => 'Warranty work is flagged on the vehicle record, with the claim reference and approval notes kept alongside the repair.' ),
			),
		);
	}
}

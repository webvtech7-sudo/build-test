<?php
/**
 * Industry blueprints for the generated demo.
 *
 * Copy is written for Indian SMEs, avoids invented numbers, and is returned as
 * plain data — the browser renders it with textContent, so nothing here can
 * inject markup. Filter `build4u_demo_blueprints` to add your own industries.
 *
 * @package Build4U_Demo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Blueprint library.
 */
final class B4U_Demo_Blueprints {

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
		);

		return apply_filters( 'build4u_demo_blueprints', $data );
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

		$replacer = static function ( $value ) use ( $name ) {
			if ( is_array( $value ) ) {
				return array_map( static function ( $item ) use ( $name ) {
					return is_string( $item ) ? str_replace( '{company}', $name, $item ) : $item;
				}, $value );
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
}

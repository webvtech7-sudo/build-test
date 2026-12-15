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
}

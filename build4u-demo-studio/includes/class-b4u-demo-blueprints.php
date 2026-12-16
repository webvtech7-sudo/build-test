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
	 * Short labels for the picker: the full label explains who the industry is
	 * for, but eleven of those in a form is a wall of text.
	 *
	 * @return array<string,string>
	 */
	public static function short_labels() {
		return array(
			'saas'          => 'SaaS & IT',
			'real_estate'   => 'Real estate',
			'restaurant'    => 'Restaurant',
			'medical'       => 'Medical',
			'education'     => 'Education',
			'construction'  => 'Construction',
			'manufacturing' => 'Manufacturing',
			'ecommerce'     => 'E-commerce',
			'hospitality'   => 'Hospitality',
			'fitness'       => 'Fitness',
			'finance'       => 'Finance & CA',
		);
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
			'construction' => self::construction(),
			'manufacturing' => self::manufacturing(),
			'ecommerce'   => self::ecommerce(),
			'hospitality' => self::hospitality(),
			'fitness'     => self::fitness(),
			'finance'     => self::finance(),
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

		$data        = self::enrich( $key, $data );
		$data['key'] = $key;
		foreach ( $data as $field => $value ) {
			$data[ $field ] = $replacer( $value );
		}
		$data['company'] = $name;

		return $data;
	}

	/**
	 * Extra copy added on top of the hand-written blueprints.
	 *
	 * Kept in one place so the eleven main blueprints stay readable: each entry
	 * adds two features, a fourth "who we serve" card, two more FAQs, one more
	 * about line and one extra line per price plan.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	private static function extras() {
		return array(
			'saas'          => array(
				'features'      => array(
					array( 'title' => 'Enquiries to proposals without retyping', 'desc' => 'A form entry becomes a scoped proposal on the same contact record, so the quote goes out the same day instead of after a spreadsheet round trip.' ),
					array( 'title' => 'Handover notes when a rep leaves', 'desc' => 'Call history, quotes and next steps stay in the workspace, so the next person picks up the account without phoning the last one.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Retail chains', 'title' => 'Multi-outlet businesses', 'desc' => 'Enquiries from each counter land in one queue with the outlet attached, so the owner sees the whole picture weekly.' ),
				),
				'faqs'          => array(
					array( 'q' => 'Do we have to change our phone numbers?', 'a' => 'No. Calls can stay on your existing numbers and be logged against the lead afterwards. Nothing about how customers reach you changes.' ),
					array( 'q' => 'Can we import our old spreadsheets?', 'a' => 'Yes. Contacts and open enquiries are cleaned and imported first, then the follow-up dates are rebuilt from the last conversation date.' ),
				),
				'about_points'  => array( 'One-page agreement, no annual lock-in' ),
				'plan_features' => array( 'Enquiry source tagging', 'Two-stage approval on quotes', 'Quarterly process review' ),
			),
			'real_estate'   => array(
				'features'      => array(
					array( 'title' => 'Rentals and resale on one desk', 'desc' => 'Tenant verification, agreement renewal and resale enquiries share one record, so past clients are not lost between departments.' ),
					array( 'title' => 'A locality note the buyer keeps', 'desc' => 'Schools, transport, water and known construction in the area written down at the visit — the part buyers ask about twice.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Rentals', 'title' => 'Landlords and tenants', 'desc' => 'Tenant checks, agreement dates and renewal reminders tracked so a vacant month never comes as a surprise.' ),
				),
				'faqs'          => array(
					array( 'q' => 'How are site visits scheduled?', 'a' => 'Visits are booked in slots with the document pack ready, so the owner or their representative is present and questions are answered on the spot.' ),
					array( 'q' => 'Do you help with registration and stamp duty?', 'a' => 'Yes, as coordination. The legal opinion and drafting stay with your advocate; we keep the dates, checklists and payments moving.' ),
				),
				'about_points'  => array( 'Visit notes shared with the buyer the same evening' ),
				'plan_features' => array( 'Locality note per property', 'Agreement renewal reminders', 'Resale valuation opinion' ),
			),
			'restaurant'    => array(
				'features'      => array(
					array( 'title' => 'One menu across every channel', 'desc' => 'Dine-in, delivery and takeaway read the same list, so an item marked unavailable disappears everywhere at once.' ),
					array( 'title' => 'Reservations without a paper diary', 'desc' => 'Table holds, party sizes and no-show history live in one place, so a busy Saturday is planned instead of improvised.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Cafés', 'title' => 'Cafés and bakeries', 'desc' => 'Counter sales, pre-orders and regulars tracked in one list, with waste noted against the day it happened.' ),
				),
				'faqs'          => array(
					array( 'q' => 'Do you take large party bookings?', 'a' => 'Yes. Parties above ten guests are handled with a set menu or a deposit, and the kitchen is told the count the day before.' ),
					array( 'q' => 'Is there a minimum order for delivery?', 'a' => 'Delivery radius and minimums are set per area so far-flung orders do not eat the margin. They are printed on the menu page.' ),
				),
				'about_points'  => array( 'Menu changes agreed with the kitchen, not imposed on it' ),
				'plan_features' => array( 'Table holds and waitlist', 'Waste log per service', 'Seasonal menu refresh' ),
			),
			'medical'       => array(
				'features'      => array(
					array( 'title' => 'Recalls that actually reach the patient', 'desc' => 'Cleaning, review and follow-up dates queue up with a reminder, so a six-month recall is not left to the patient’s memory.' ),
					array( 'title' => 'Notes written once, filed properly', 'desc' => 'Examination notes are typed at the chair and stay with the patient record instead of a paper slip in a drawer.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Diagnostics', 'title' => 'Labs and imaging centres', 'desc' => 'Collection slots, report readiness and doctor pickups tracked so nobody calls twice for the same report.' ),
				),
				'faqs'          => array(
					array( 'q' => 'Do you take walk-in patients?', 'a' => 'A few slots each day are kept for walk-ins. The rest are by appointment so waiting time stays predictable.' ),
					array( 'q' => 'How are reports shared?', 'a' => 'Reports go out through the channel the patient prefers — printed at the desk, email or a link — with the same consent recorded.' ),
				),
				'about_points'  => array( 'Estimates given before treatment, not after' ),
				'plan_features' => array( 'Recall and reminder queue', 'Second-opinion slot weekly', 'Sterilisation log' ),
			),
			'education'     => array(
				'features'      => array(
					array( 'title' => 'Attendance and fees in one register', 'desc' => 'A parent call about attendance or dues is answered from the same screen the teacher uses, so the version matches.' ),
					array( 'title' => 'A backup teacher for every batch', 'desc' => 'Each batch has a named substitute and shared notes, so a teacher’s leave does not become a cancelled class.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Vocational', 'title' => 'Skill and computer institutes', 'desc' => 'Certificate batches with fixed hours, practical logs and placement follow-up kept in one place.' ),
				),
				'faqs'          => array(
					array( 'q' => 'Can a student switch batches?', 'a' => 'Yes, subject to seat availability. The switch is recorded so fee adjustments and attendance stay correct.' ),
					array( 'q' => 'Are classes recorded?', 'a' => 'Where the batch agrees, sessions are recorded for revision and shared with enrolled students only.' ),
				),
				'about_points'  => array( 'Parent updates written by the teacher who taught the batch' ),
				'plan_features' => array( 'Attendance register export', 'Placement follow-up list', 'Teacher substitution plan' ),
			),
			'construction'  => array(
				'features'      => array(
					array( 'title' => 'A BOQ the client can actually read', 'desc' => 'Line items with quantity, rate and brand, so a question about the tile budget is answered from the sheet instead of a phone call.' ),
					array( 'title' => 'Dated site photos, every visit', 'desc' => 'Photos are filed against the room and the stage, which settles most disputes without a second site meeting.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Renovation', 'title' => 'Home renovation and repair', 'desc' => 'Single-room and kitchen work with a fixed scope, dust control plan and a completion date written down.' ),
				),
				'faqs'          => array(
					array( 'q' => 'How are material price changes handled?', 'a' => 'Rates are locked for the agreed period. Anything beyond that is shown as a line item before the material is ordered, never after.' ),
					array( 'q' => 'Do you take on single rooms or small jobs?', 'a' => 'Yes, when the scope is clear. Small jobs are quoted with a fixed supervision charge so both sides know the cost of coordination.' ),
				),
				'about_points'  => array( 'Snag list closed before the final bill' ),
				'plan_features' => array( 'Daily progress photo log', 'Client-approved material list', 'Snag closure report' ),
			),
			'manufacturing' => array(
				'features'      => array(
					array( 'title' => 'Revisions tracked by drawing number', 'desc' => 'Every revision is dated and approved, so a part is never machined to a superseded drawing.' ),
					array( 'title' => 'Delivery confirmed before the job starts', 'desc' => 'Material availability and machine slots are checked before the date is promised, instead of after the customer calls.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Fabrication', 'title' => 'Sheet metal and fabrication', 'desc' => 'Laser cutting, bending and welding with sample approval and a packing list with every dispatch.' ),
				),
				'faqs'          => array(
					array( 'q' => 'What is the minimum order quantity?', 'a' => 'One part for a sample, then production quantities. The sample is approved in writing before the batch is released.' ),
					array( 'q' => 'How are rejected parts handled?', 'a' => 'Rejections are recorded with the inspection report and reworked or replaced against the same drawing revision.' ),
				),
				'about_points'  => array( 'Inspection report with every dispatch' ),
				'plan_features' => array( 'Drawing revision register', 'First-article inspection', 'Dispatch photo and packing list' ),
			),
			'ecommerce'     => array(
				'features'      => array(
					array( 'title' => 'Stock counts that match the shelf', 'desc' => 'A physical count reconciles against the listing weekly, so an order is not accepted for something already sold out.' ),
					array( 'title' => 'Returns tracked to the refund', 'desc' => 'A pickup, a quality check and a refund are three steps on one record, so the customer is not told three different things.' ),
				),
				'industries'    => array(
					array( 'tag' => 'D2C', 'title' => 'Direct-to-consumer brands', 'desc' => 'Own storefront with a courier of choice, packaged to arrive undamaged and priced with shipping included.' ),
				),
				'faqs'          => array(
					array( 'q' => 'Can you work with our existing courier?', 'a' => 'Yes. Rates and serviceability are checked pin code by pin code, and the account stays in your name.' ),
					array( 'q' => 'What about cash-on-delivery reconciliation?', 'a' => 'COD orders are marked separately and the remittance is matched against the delivery report every week.' ),
				),
				'about_points'  => array( 'Weekly reconciliation of orders, returns and payouts' ),
				'plan_features' => array( 'Return and refund tracking', 'COD remittance match', 'Festive sale rehearsal' ),
			),
			'hospitality'   => array(
				'features'      => array(
					array( 'title' => 'Bookings synced across channels', 'desc' => 'Direct, OTA and walk-in bookings share one calendar, so a room is never sold twice on a long weekend.' ),
					array( 'title' => 'A housekeeping board staff use', 'desc' => 'Room status, linen changes and maintenance notes on one screen, updated from a phone between rooms.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Homestays', 'title' => 'Homestays and villas', 'desc' => 'Fewer rooms, more personal service: guest preferences, arrival times and local tips kept on the booking.' ),
				),
				'faqs'          => array(
					array( 'q' => 'Do you support walk-in guests?', 'a' => 'Yes. A walk-in is entered like any booking with the rate and identity captured at the desk.' ),
					array( 'q' => 'How are OTA commissions handled?', 'a' => 'Each channel carries its commission so the net rate per room night is visible before the month ends.' ),
				),
				'about_points'  => array( 'Guest preferences remembered between stays' ),
				'plan_features' => array( 'Housekeeping room status', 'Direct booking page', 'Corporate rate cards' ),
			),
			'fitness'       => array(
				'features'      => array(
					array( 'title' => 'Memberships, renewals and pauses on one board', 'desc' => 'A due renewal, a frozen month and a batch change are visible together, so the front desk is not hunting through a register.' ),
					array( 'title' => 'Trainer schedules agreed in advance', 'desc' => 'Sessions are assigned per trainer with a weekly view, so a personal training slot is not double-booked.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Studios', 'title' => 'Yoga and pilates studios', 'desc' => 'Small batches with mat space counted, attendance marked and trial classes followed up the same week.' ),
				),
				'faqs'          => array(
					array( 'q' => 'Can members freeze a membership?', 'a' => 'Yes, once a year for a stated period, and the return date is recorded so the next renewal is calculated correctly.' ),
					array( 'q' => 'Do you offer trial classes?', 'a' => 'One assessment and two trial classes are offered before a plan is chosen, with no deposit at that stage.' ),
				),
				'about_points'  => array( 'Trainers write the programme, not a template' ),
				'plan_features' => array( 'Attendance per batch', 'Renewal reminder list', 'Body measurement history' ),
			),
			'finance'       => array(
				'features'      => array(
					array( 'title' => 'A deadline calendar for every filing', 'desc' => 'GST, TDS and ROC dates sit on one calendar with the owner assigned, so nothing depends on someone’s diary.' ),
					array( 'title' => 'A document vault the client can open', 'desc' => 'Invoices, returns and acknowledgements are filed by month, so a notice can be answered from one folder.' ),
				),
				'industries'    => array(
					array( 'tag' => 'Startups', 'title' => 'Early-stage companies', 'desc' => 'Incorporation, monthly books and investor reporting kept in sequence, with a clean audit trail.' ),
				),
				'faqs'          => array(
					array( 'q' => 'Who signs the returns?', 'a' => 'The return is prepared by us and signed by the authorised person in your company. We do not sign on your behalf.' ),
					array( 'q' => 'How do you handle a notice?', 'a' => 'A notice is logged with its due date, the documents collected, and the reply drafted for your review before it is filed.' ),
				),
				'about_points'  => array( 'A named advisor, not a rotating desk' ),
				'plan_features' => array( 'Filing deadline calendar', 'Notice and reply log', 'Quarterly books review' ),
			),
		);
	}

	/**
	 * Merge the extra copy into a blueprint.
	 *
	 * @param string              $key  Industry key.
	 * @param array<string,mixed> $data Blueprint.
	 * @return array<string,mixed>
	 */
	private static function enrich( $key, array $data ) {
		$all = self::extras();
		if ( ! isset( $all[ $key ] ) ) {
			return $data;
		}
		$x = $all[ $key ];

		if ( ! empty( $x['features'] ) ) {
			$data['features'] = array_merge( isset( $data['features'] ) ? $data['features'] : array(), $x['features'] );
		}
		if ( ! empty( $x['industries'] ) ) {
			$data['industries'] = array_merge( isset( $data['industries'] ) ? $data['industries'] : array(), $x['industries'] );
		}
		if ( ! empty( $x['faqs'] ) ) {
			$data['faqs'] = array_merge( isset( $data['faqs'] ) ? $data['faqs'] : array(), $x['faqs'] );
		}
		if ( ! empty( $x['about_points'] ) && isset( $data['about']['points'] ) ) {
			$data['about']['points'] = array_merge( $data['about']['points'], $x['about_points'] );
		}
		if ( ! empty( $x['plan_features'] ) && ! empty( $data['pricing'] ) ) {
			foreach ( $data['pricing'] as $index => $plan ) {
				if ( isset( $x['plan_features'][ $index ] ) ) {
					$data['pricing'][ $index ]['features'][] = $x['plan_features'][ $index ];
				}
			}
		}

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
	 * Construction, interiors and turnkey projects.
	 *
	 * @return array<string,mixed>
	 */
	private static function construction() {
		return array(
			'label'    => 'Construction, interiors and turnkey projects',
			'tagline'  => 'Drawings, site visits and handover without the guesswork',
			'headline' => 'A site your clients can picture before the first brick',
			'subhead'  => '{company} handles design, material and execution in one contract, with a dated plan the client can hold you to — and a handover list that is signed, not promised.',
			'cta'      => 'Book a site visit',
			'badges'   => array(
				array( 'value' => 'Fixed BOQ', 'label' => 'No surprise add-ons' ),
				array( 'value' => 'Weekly', 'label' => 'Site photo report' ),
				array( 'value' => 'One team', 'label' => 'Design to handover' ),
				array( 'value' => '10-year', 'label' => 'Workmanship warranty' ),
			),
			'bento'    => array(
				array( 'badge' => 'Design', 'title' => 'Drawings before the quote', 'desc' => 'Layout, elevation and material board agreed in writing, so the budget is measured against a real design.' ),
				array( 'badge' => 'Estimate', 'title' => 'A BOQ you can compare', 'desc' => 'Line-by-line quantities and brands, not a lump sum. Change one line and the total moves with it.' ),
				array( 'badge' => 'Execution', 'title' => 'The same supervisor throughout', 'desc' => 'One named engineer owns the site, the labour and the weekly photo report you receive every Saturday.' ),
				array( 'badge' => 'Handover', 'title' => 'A snag list that gets closed', 'desc' => 'Every finishing item is tracked to done, photographed and signed before the final payment.' ),
			),
			'process'  => array(
				array( 'title' => 'Site measurement', 'desc' => 'We measure the actual site, note the services and take photos before promising any date.' ),
				array( 'title' => 'Design and BOQ', 'desc' => 'Drawings, material choices and a line-item estimate, revised until you approve it.' ),
				array( 'title' => 'Execution plan', 'desc' => 'Labour, material delivery and inspection dates on one calendar, shared with you.' ),
				array( 'title' => 'Handover', 'desc' => 'Snag list closed, warranties and drawings filed in one folder you keep.' ),
			),
			'about'    => array(
				'title'  => 'One contractor answerable for the whole job',
				'body'   => '{company} takes residential and commercial work as a single contract — design, material and labour — so there is no gap between the architect, the vendor and the site supervisor where cost and time usually disappear.',
				'tag'    => 'Who we are',
				'points' => array( 'Written BOQ before work starts', 'Weekly photographs from the site', 'Handover checklist signed by both sides' ),
			),
			'industries' => array(
				array( 'tag' => 'Homes', 'title' => 'Villas and apartments', 'desc' => 'Full interiors, modular kitchen and civil work under one schedule and one payment plan.' ),
				array( 'tag' => 'Commercial', 'title' => 'Offices and showrooms', 'desc' => 'Fit-outs that finish on a date, because the rent starts whether the site is ready or not.' ),
				array( 'tag' => 'Institutional', 'title' => 'Schools and clinics', 'desc' => 'Compliance, safety and phased handover for spaces that cannot stay closed for months.' ),
			),
			'features' => array(
				array( 'title' => 'Transparent measurement and billing', 'desc' => 'Quantities are measured on site and billed against the approved BOQ, with variations signed before work.' ),
				array( 'title' => 'Material brands written into the contract', 'desc' => 'Tile, ply, paint and fittings are named with grades, so a substitution needs your written approval.' ),
				array( 'title' => 'Weekly reporting you can forward', 'desc' => 'Photos, progress against plan and the next week of activity, sent every Saturday without asking.' ),
			),
			'proof'    => array(
				'quote'  => 'The estimate was line by line, so we could see exactly what we were paying for. Only two variations, both signed before the work.',
				'author' => 'Homeowner',
				'role'   => 'Independent villa, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Design only', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Site measurement', 'Layout and elevation', 'Material board', 'Working drawings' ) ),
				array( 'name' => 'Design + execution', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Everything in Design', 'Line-item BOQ', 'Labour and supervision', 'Weekly site report' ) ),
				array( 'name' => 'Turnkey', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Everything in Design + execution', 'Material procurement', 'Snag closure', 'Ten-year workmanship warranty' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'How is the estimate calculated?', 'a' => 'Measured quantities from the drawings, priced per line with the brand and grade named. The BOQ is the contract annexure.' ),
				array( 'q' => 'Do you work outside the city?', 'a' => 'Yes, with a named supervisor on site. Travel and stay are a separate line in the quote, not hidden in labour.' ),
				array( 'q' => 'What if we change our mind mid-way?', 'a' => 'A written variation with its own cost and date effect, signed before it is executed. No verbal changes.' ),
			),
		);
	}

	/**
	 * Manufacturing and industrial supply.
	 *
	 * @return array<string,mixed>
	 */
	private static function manufacturing() {
		return array(
			'label'    => 'Manufacturing and industrial supply',
			'tagline'  => 'Drawings, samples and dispatch dates in writing',
			'headline' => 'Parts that arrive to the drawing you approved',
			'subhead'  => '{company} quotes from your drawing, sends a sample before the batch and confirms dispatch in writing — so the argument about tolerance happens before production, not after delivery.',
			'cta'      => 'Send a drawing',
			'badges'   => array(
				array( 'value' => 'Sample first', 'label' => 'Before the batch' ),
				array( 'value' => 'GT/ISO', 'label' => 'Material traceability' ),
				array( 'value' => '24 hrs', 'label' => 'Quote on a drawing' ),
				array( 'value' => 'Batch-wise', 'label' => 'Inspection report' ),
			),
			'bento'    => array(
				array( 'badge' => 'Quote', 'title' => 'Priced from your drawing', 'desc' => 'Material, process, tolerance and quantity broken out per line, so you can compare vendors on the same sheet.' ),
				array( 'badge' => 'Sample', 'title' => 'A physical sample first', 'desc' => 'You hold the part before the batch runs. Fit, finish and marking are approved against it.' ),
				array( 'badge' => 'Production', 'title' => 'Batch traceability', 'desc' => 'Heat number, machine and operator recorded per lot, so a complaint can be traced to a batch.' ),
				array( 'badge' => 'Dispatch', 'title' => 'Packing and paperwork together', 'desc' => 'Invoice, packing list and inspection report travel with the truck, not after it.' ),
			),
			'process'  => array(
				array( 'title' => 'Drawing review', 'desc' => 'We mark feasibility, tolerance and the questions that must be answered before quoting.' ),
				array( 'title' => 'Quote and sample', 'desc' => 'Line-item price and a sample part, both approved by you in writing.' ),
				array( 'title' => 'Batch production', 'desc' => 'Schedule confirmed, with in-process checks and photographs at first-off and last-off.' ),
				array( 'title' => 'Inspection and dispatch', 'desc' => 'Inspection report, packing list and invoice issued together with the consignment.' ),
			),
			'about'    => array(
				'title'  => 'A job shop that answers on paper',
				'body'   => '{company} supplies machined and fabricated parts to OEMs and traders who cannot absorb a wrong batch. Every order has a drawing revision, an approved sample and a named person responsible for dispatch.',
				'tag'    => 'Who we are',
				'points' => array( 'Drawing revision recorded per order', 'Sample approved before production', 'Inspection report with every dispatch' ),
			),
			'industries' => array(
				array( 'tag' => 'OEM', 'title' => 'Machine builders', 'desc' => 'Repeat parts with tight tolerance, supplied on a schedule that matches your assembly line.' ),
				array( 'tag' => 'Traders', 'title' => 'Industrial suppliers', 'desc' => 'Mixed orders consolidated into one dispatch with a single packing list.' ),
				array( 'tag' => 'Projects', 'title' => 'Plant and fabrication', 'desc' => 'Site-specific structures measured, fabricated and delivered in numbered parts.' ),
			),
			'features' => array(
				array( 'title' => 'One drawing, one revision', 'desc' => 'The revision you approve is the one we manufacture. Any change gets a new number and a new quote line.' ),
				array( 'title' => 'Inspection you can file', 'desc' => 'Dimensional report and material certificate travel with the consignment, ready for your audit folder.' ),
				array( 'title' => 'Dispatch dates that hold', 'desc' => 'If a date slips, you hear it before the truck is due — not when the line stops.' ),
			),
			'proof'    => array(
				'quote'  => 'The sample saved us a whole batch. The tolerance was wrong on the drawing and we found it on the bench, not on the line.',
				'author' => 'Purchase head',
				'role'   => 'Auto component manufacturer, Pune',
			),
			'pricing'  => array(
				array( 'name' => 'Sample', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Drawing review', 'One-off part', 'Inspection report', 'Dimensional feedback' ) ),
				array( 'name' => 'Batch', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Approved sample first', 'Batch traceability', 'Packing list and invoice', 'Delivery on schedule' ) ),
				array( 'name' => 'Annual rate contract', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Fixed price per drawing', 'Monthly schedule', 'Priority production slot', 'Named coordinator' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Can you work from a sample instead of a drawing?', 'a' => 'Yes. We reverse-draw it, send the drawing back for your approval, then manufacture to that revision.' ),
				array( 'q' => 'What is the minimum order?', 'a' => 'One part for a sample, and a batch quantity agreed per drawing. There is no blanket minimum.' ),
				array( 'q' => 'How is a complaint handled?', 'a' => 'The lot number in your packing list identifies the heat number, machine and operator, so the cause is found instead of argued.' ),
			),
		);
	}

	/**
	 * E-commerce, D2C and retail brands.
	 *
	 * @return array<string,mixed>
	 */
	private static function ecommerce() {
		return array(
			'label'    => 'E-commerce, D2C and retail brands',
			'tagline'  => 'Catalogue, dispatch and returns in one place',
			'headline' => 'A store that survives a festival sale',
			'subhead'  => '{company} keeps catalogue, stock and dispatch on one screen, so a sold-out variant stops selling before the customer complains — and a return does not become a lost order.',
			'cta'      => 'Book a store review',
			'badges'   => array(
				array( 'value' => 'Same day', 'label' => 'Dispatch on stock items' ),
				array( 'value' => 'One screen', 'label' => 'Stock and orders' ),
				array( 'value' => '7 days', 'label' => 'Return window tracked' ),
				array( 'value' => 'COD + prepaid', 'label' => 'Both reconciled' ),
			),
			'bento'    => array(
				array( 'badge' => 'Catalogue', 'title' => 'Variants that cannot lie', 'desc' => 'Size, colour and pack size carry their own stock and price, so the website cannot sell what the shelf does not have.' ),
				array( 'badge' => 'Orders', 'title' => 'Marketplace and website together', 'desc' => 'One queue for every channel, with the channel written on the order for reconciliation and returns.' ),
				array( 'badge' => 'Dispatch', 'title' => 'Packing slips that match', 'desc' => 'Pick list, invoice and courier label generated together — one scan, one bag, no mixed-up shipments.' ),
				array( 'badge' => 'Returns', 'title' => 'A return is not a lost sale', 'desc' => 'Every return is tied to its original order, with the reason recorded and the stock put back where it belongs.' ),
			),
			'process'  => array(
				array( 'title' => 'Catalogue audit', 'desc' => 'We check the products, variants and photos that actually convert, and merge the duplicates.' ),
				array( 'title' => 'Stock rules', 'desc' => 'Decide what reserves stock, what oversells and what needs prepaid only.' ),
				array( 'title' => 'Channel setup', 'desc' => 'Website, marketplace and WhatsApp orders land in one queue with the source attached.' ),
				array( 'title' => 'Sale rehearsal', 'desc' => 'A dry run of a high-volume day, so the bottleneck is found before the discount goes live.' ),
			),
			'about'    => array(
				'title'  => 'Built for the week before Diwali',
				'body'   => '{company} works with brands that sell on their own site and on marketplaces at the same time. The system is judged on one question: when orders triple for three days, does dispatch still happen on the promised date?',
				'tag'    => 'Who we are',
				'points' => array( 'One order queue for every channel', 'Stock reserved at checkout, not after', 'Return reasons recorded, not guessed' ),
			),
			'industries' => array(
				array( 'tag' => 'D2C', 'title' => 'Own-website brands', 'desc' => 'Catalogue, payments and shipping on one dashboard with the ad spend attached to the order.' ),
				array( 'tag' => 'Marketplace', 'title' => 'Multi-channel sellers', 'desc' => 'Amazon, Flipkart and website orders in one place, with the channel and fee visible per order.' ),
				array( 'tag' => 'Retail', 'title' => 'Stores with a website', 'desc' => 'Counter sales and online orders drawn from the same stock, so the shelf and the site agree.' ),
			),
			'features' => array(
				array( 'title' => 'Stock that stops overselling', 'desc' => 'Variants hold their own quantity, and the store stops accepting orders the moment the shelf is empty.' ),
				array( 'title' => 'Dispatch in one scan', 'desc' => 'Pick list, invoice and label printed together, so a two-item order does not become two shipments.' ),
				array( 'title' => 'Returns with a reason', 'desc' => 'Every return records size, quality or delay — the three numbers that actually reduce returns.' ),
			),
			'proof'    => array(
				'quote'  => 'Last sale season we shipped every order the same day. Two years ago the same volume took us a week and a lot of apologies.',
				'author' => 'Founder',
				'role'   => 'Home fragrance brand, Jaipur',
			),
			'pricing'  => array(
				array( 'name' => 'Launch', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Catalogue setup', 'Website orders', 'Stock sync', 'Email support' ) ),
				array( 'name' => 'Growth', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Marketplace channels', 'Courier integration', 'Return tracking', 'Sale-day rehearsal' ) ),
				array( 'name' => 'Multi-brand', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Several storefronts', 'Warehouse locations', 'Role-based access', 'Named account manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do we have to move off our current store?', 'a' => 'No. We connect to what you run and fix the stock and dispatch layer around it.' ),
				array( 'q' => 'Can you handle COD and prepaid together?', 'a' => 'Yes, both are reconciled per order, with the courier remittance matched to the orders in that lot.' ),
				array( 'q' => 'What about returns?', 'a' => 'Each return is linked to its order and reason, and the stock returns to the right variant automatically.' ),
			),
		);
	}

	/**
	 * Hotels, resorts and travel.
	 *
	 * @return array<string,mixed>
	 */
	private static function hospitality() {
		return array(
			'label'    => 'Hotels, resorts and travel',
			'tagline'  => 'Bookings, housekeeping and reviews in one rhythm',
			'headline' => 'Rooms filled without double bookings',
			'subhead'  => '{company} keeps the calendar, the rate card and the housekeeping board in step, so a phone booking and a website booking cannot take the same room twice.',
			'cta'      => 'Check availability',
			'badges'   => array(
				array( 'value' => 'Live', 'label' => 'Room calendar' ),
				array( 'value' => 'Direct', 'label' => 'Commission-free bookings' ),
				array( 'value' => 'Same day', 'label' => 'Confirmation' ),
				array( 'value' => '4.5★', 'label' => 'Guest rating target' ),
			),
			'bento'    => array(
				array( 'badge' => 'Bookings', 'title' => 'One calendar, every channel', 'desc' => 'Walk-in, phone, website and travel agent reservations on the same board, with the source written on each.' ),
				array( 'badge' => 'Rates', 'title' => 'Season pricing that applies itself', 'desc' => 'Weekend, festival and long-stay rates set once, applied automatically when a date is picked.' ),
				array( 'badge' => 'Housekeeping', 'title' => 'The room is ready when the guest arrives', 'desc' => 'Checkout triggers cleaning, cleaning frees the room, and the front desk sees the status without a phone call.' ),
				array( 'badge' => 'Reviews', 'title' => 'Feedback while the guest is still here', 'desc' => 'A short check-in message during the stay catches a problem before it becomes a public review.' ),
			),
			'process'  => array(
				array( 'title' => 'Room and rate audit', 'desc' => 'We list every room type, its real capacity and the rates you actually charge in each season.' ),
				array( 'title' => 'Calendar connection', 'desc' => 'Website, OTA and phone bookings feed one calendar, with buffer rules for same-day turnover.' ),
				array( 'title' => 'Front desk workflow', 'desc' => 'Check-in, upgrade, extension and early checkout written as steps the staff can follow at 2 a.m.' ),
				array( 'title' => 'Review loop', 'desc' => 'Guest feedback during the stay, with an owner for every complaint before checkout.' ),
			),
			'about'    => array(
				'title'  => 'Small properties, run properly',
				'body'   => '{company} works with independent hotels, resorts and homestays that do not have a revenue manager. The system does the arithmetic, the staff do the hospitality, and the guest never sees the seam.',
				'tag'    => 'Who we are',
				'points' => array( 'Direct bookings without commission', 'Housekeeping status live for the desk', 'Guest feedback before checkout' ),
			),
			'industries' => array(
				array( 'tag' => 'Hotels', 'title' => 'City and business hotels', 'desc' => 'Corporate rates, repeated guests and late checkouts handled without a paper register.' ),
				array( 'tag' => 'Resorts', 'title' => 'Weekend and leisure properties', 'desc' => 'Season pricing, packages and activity slots on the same booking.' ),
				array( 'tag' => 'Homestays', 'title' => 'Small owner-run stays', 'desc' => 'A simple calendar the owner can run from a phone, with no double bookings.' ),
			),
			'features' => array(
				array( 'title' => 'No double bookings', 'desc' => 'Every channel writes to one calendar, and the room is blocked the moment a booking is confirmed.' ),
				array( 'title' => 'Direct booking page', 'desc' => 'A page with real availability and your rate card, so a guest can book without paying a marketplace commission.' ),
				array( 'title' => 'Housekeeping you can see', 'desc' => 'Room status changes as the staff mark it, and the front desk stops guessing which rooms are ready.' ),
			),
			'proof'    => array(
				'quote'  => 'Double bookings stopped in the first week. The front desk finally trusts the screen instead of calling housekeeping every hour.',
				'author' => 'General manager',
				'role'   => 'Boutique resort, Rishikesh',
			),
			'pricing'  => array(
				array( 'name' => 'Essentials', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Room calendar', 'Direct booking page', 'Rate seasons', 'Email support' ) ),
				array( 'name' => 'Full house', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'OTA sync', 'Housekeeping board', 'Guest messaging', 'Staff roles' ) ),
				array( 'name' => 'Group', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Multiple properties', 'Central rate control', 'Corporate accounts', 'Named manager' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do we lose our OTA listings?', 'a' => 'No. The OTA keeps the listing; the calendar sync stops it from selling a room you already gave away.' ),
				array( 'q' => 'Can staff use it on a phone?', 'a' => 'Yes, the front desk and housekeeping screens are built for a phone first.' ),
				array( 'q' => 'How are group bookings handled?', 'a' => 'Rooms are held as a block with a cut-off date, then released automatically if the block is not confirmed.' ),
			),
		);
	}

	/**
	 * Gyms, fitness and wellness studios.
	 *
	 * @return array<string,mixed>
	 */
	private static function fitness() {
		return array(
			'label'    => 'Gyms, fitness and wellness studios',
			'tagline'  => 'Memberships, batches and renewals without chasing',
			'headline' => 'Members who renew because the routine holds',
			'subhead'  => '{company} keeps batches, trainers and renewal dates on one board, so a member who stops coming is noticed in week two — not at expiry.',
			'cta'      => 'Book a trial class',
			'badges'   => array(
				array( 'value' => 'Fixed', 'label' => 'Batch sizes' ),
				array( 'value' => 'Certified', 'label' => 'Trainers on floor' ),
				array( 'value' => 'Monthly', 'label' => 'Body composition check' ),
				array( 'value' => 'No lock-in', 'label' => 'Pause or cancel' ),
			),
			'bento'    => array(
				array( 'badge' => 'Members', 'title' => 'Renewal dates you can see', 'desc' => 'Every membership carries its expiry on the board, with a reminder that goes out a week before.' ),
				array( 'badge' => 'Batches', 'title' => 'A batch size that stays fixed', 'desc' => 'When a slot is full, the website says so — no member arrives to find sixteen people in a twelve-person class.' ),
				array( 'badge' => 'Attendance', 'title' => 'Silence is a signal', 'desc' => 'Two missed weeks triggers a call from the trainer, while the habit can still be saved.' ),
				array( 'badge' => 'Progress', 'title' => 'Numbers the member can feel', 'desc' => 'Monthly measurements and strength logs stored per member, so progress is shown, not claimed.' ),
			),
			'process'  => array(
				array( 'title' => 'Trial and assessment', 'desc' => 'A trial class plus a short assessment, so the plan matches the body in front of you.' ),
				array( 'title' => 'Batch and trainer', 'desc' => 'One batch, one trainer, a fixed time — the routine survives the first busy week.' ),
				array( 'title' => 'Monthly review', 'desc' => 'Measurements, strength and attendance reviewed with the member, and the plan adjusted.' ),
				array( 'title' => 'Renewal', 'desc' => 'A week before expiry the member gets the next plan, not a payment reminder.' ),
			),
			'about'    => array(
				'title'  => 'Coaching, not just equipment',
				'body'   => '{company} is built around small batches and trainers who know each member by name. The programme is written down, reviewed monthly, and adjusted when the body changes — that is why people stay.',
				'tag'    => 'Who we are',
				'points' => array( 'Small fixed batches', 'Trainer assigned per member', 'Monthly measured review' ),
			),
			'industries' => array(
				array( 'tag' => 'Strength', 'title' => 'Gyms and functional studios', 'desc' => 'Strength and conditioning batches with progression written per member.' ),
				array( 'tag' => 'Yoga', 'title' => 'Yoga and mobility studios', 'desc' => 'Class passes, batch timings and makeup classes without a paper register.' ),
				array( 'tag' => 'Wellness', 'title' => 'Physio and rehab', 'desc' => 'Session packages with progress notes, so the next therapist knows what was done.' ),
			),
			'features' => array(
				array( 'title' => 'Renewals that happen on time', 'desc' => 'Expiry dates and reminders are automatic, so the front desk stops calling the same twenty numbers every month.' ),
				array( 'title' => 'Attendance you can act on', 'desc' => 'A member missing two weeks shows up on the trainer’s list before the membership lapses.' ),
				array( 'title' => 'Progress kept per person', 'desc' => 'Measurements, lift numbers and notes in one record, reviewable at every monthly check.' ),
			),
			'proof'    => array(
				'quote'  => 'The attendance list changed how we coach. We call people in week two now, and renewals stopped being a surprise.',
				'author' => 'Head coach',
				'role'   => 'Strength studio, Kanpur',
			),
			'pricing'  => array(
				array( 'name' => 'Trial', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'One assessment', 'Two trial classes', 'Batch suggestion', 'No commitment' ) ),
				array( 'name' => 'Monthly', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Fixed batch and trainer', 'Monthly measurement', 'Attendance tracking', 'Pause once a year' ) ),
				array( 'name' => 'Personal', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'One-to-one sessions', 'Written programme', 'Nutrition guidance', 'Weekly check-in' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Can I change my batch?', 'a' => 'Yes, subject to space. The website shows which batches have room before you ask.' ),
				array( 'q' => 'What if I travel for work?', 'a' => 'Memberships can be paused once a year for up to a month, with the expiry moved accordingly.' ),
				array( 'q' => 'Is there a joining fee?', 'a' => 'No. The price you see is the price you pay, monthly, with no lock-in.' ),
			),
		);
	}

	/**
	 * Finance, CA and insurance services.
	 *
	 * @return array<string,mixed>
	 */
	private static function finance() {
		return array(
			'label'    => 'Finance, CA and insurance services',
			'tagline'  => 'Filing dates, documents and follow-ups in one file',
			'headline' => 'Compliance that does not wait for a reminder call',
			'subhead'  => '{company} keeps every client’s filing calendar, documents and pending queries in one place, so a due date is a scheduled task — not something remembered at the last minute.',
			'cta'      => 'Book a consultation',
			'badges'   => array(
				array( 'value' => 'Fixed', 'label' => 'Monthly retainer' ),
				array( 'value' => 'Checklist', 'label' => 'Per filing' ),
				array( 'value' => 'Same day', 'label' => 'Query response' ),
				array( 'value' => 'Encrypted', 'label' => 'Document vault' ),
			),
			'bento'    => array(
				array( 'badge' => 'Calendar', 'title' => 'Every due date, one board', 'desc' => 'GST, TDS, ROC and income-tax dates per client, assigned to a person with a reminder before the deadline.' ),
				array( 'badge' => 'Documents', 'title' => 'A vault, not a WhatsApp folder', 'desc' => 'Invoices, bank statements and acknowledgements stored per client and per month, searchable when a notice arrives.' ),
				array( 'badge' => 'Queries', 'title' => 'One queue for client questions', 'desc' => 'Each query has an owner and an age, so nothing sits unanswered for a week.' ),
				array( 'badge' => 'Notices', 'title' => 'A notice is traced, not panicked', 'desc' => 'The filing, the acknowledgement and the working papers for that period in one view.' ),
			),
			'process'  => array(
				array( 'title' => 'Client onboarding', 'desc' => 'Entity type, registrations and past filings recorded once, so the calendar builds itself.' ),
				array( 'title' => 'Monthly checklist', 'desc' => 'A per-client list of documents and filings, with the person responsible named.' ),
				array( 'title' => 'Filing and acknowledgement', 'desc' => 'Every filing stores its acknowledgement and working papers against that period.' ),
				array( 'title' => 'Review call', 'desc' => 'A short monthly call on what was filed, what is pending and what the client must send next.' ),
			),
			'about'    => array(
				'title'  => 'A practice that runs on a checklist',
				'body'   => '{company} handles compliance for owner-led businesses where the promoter is also the finance department. The work is scheduled, documented and acknowledged — which is what makes a notice answerable months later.',
				'tag'    => 'Who we are',
				'points' => array( 'Filing calendar per client', 'Acknowledgements stored per period', 'One named person per client' ),
			),
			'industries' => array(
				array( 'tag' => 'Traders', 'title' => 'Trading and distribution', 'desc' => 'GST returns, reconciliations and stock statements on a monthly rhythm.' ),
				array( 'tag' => 'Services', 'title' => 'Agencies and consultants', 'desc' => 'TDS, invoices and advance tax tracked without a full-time accountant.' ),
				array( 'tag' => 'Startups', 'title' => 'Early-stage companies', 'desc' => 'Incorporation, ROC filings and investor-ready books from the first month.' ),
			),
			'features' => array(
				array( 'title' => 'Deadlines assigned to a person', 'desc' => 'Each filing has an owner and a reminder. Nothing depends on someone remembering the 20th.' ),
				array( 'title' => 'Documents that are found again', 'desc' => 'Stored per client and period, so a notice for FY 2023 does not need a search through email.' ),
				array( 'title' => 'A monthly call, not a surprise', 'desc' => 'Filed, pending and required documents in one short review you can plan around.' ),
			),
			'proof'    => array(
				'quote'  => 'When the notice came, the acknowledgement and working papers were in one folder. It took an hour to reply, not a week.',
				'author' => 'Managing partner',
				'role'   => 'Chartered accountancy firm, Lucknow',
			),
			'pricing'  => array(
				array( 'name' => 'Compliance', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'GST returns', 'TDS filings', 'Document vault', 'Monthly checklist' ) ),
				array( 'name' => 'Books + compliance', 'price' => '₹—', 'period' => 'sample', 'popular' => true, 'features' => array( 'Everything in Compliance', 'Monthly bookkeeping', 'Reconciliations', 'Review call' ) ),
				array( 'name' => 'CFO support', 'price' => '₹—', 'period' => 'sample', 'popular' => false, 'features' => array( 'Everything in Books + compliance', 'MIS and budgets', 'Investor reporting', 'Named advisor' ) ),
			),
			'faqs'     => array(
				array( 'q' => 'Do you work with our existing accountant?', 'a' => 'Yes. Many clients keep their bookkeeper and use us for filings, review and notices.' ),
				array( 'q' => 'How do we send documents?', 'a' => 'Upload to the client folder or email them; each file is filed against the client and the month.' ),
				array( 'q' => 'What if a deadline is missed?', 'a' => 'It is rare, and when it happens you hear it from us the same day with the remedy and the cost, before the notice arrives.' ),
			),
		);
	}
}

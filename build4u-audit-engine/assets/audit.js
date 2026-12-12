/**
 * Build4U Digital Audit & Lead Engine — wizard.
 *
 * Same six adaptive trees (Website4U, CRM4U, SEO4U, WhatsApp4U, SMO4U,
 * Marketing4U), the same 16-point scoring model, the same Zoho mapping.
 * Presentation lives entirely in audit.css and reads the theme tokens.
 *
 * No dependencies. Markup is built with DOM nodes so nothing user typed is
 * ever injected as HTML.
 */
(function () {
	'use strict';

	var root = document.getElementById('b4u-audit');
	if (!root) {
		return;
	}

	var cfg = window.B4U_AUDIT_CONFIG || {};
	var cap = cfg.captcha || {};
	var TOTAL = 16;
	var LEAD = 'b4u_lead_step';

	var ICON = {
		check: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 6L9 17l-5-5"></path></svg>',
		back: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>',
		arrow: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14"></path><path d="M13 6l6 6-6 6"></path></svg>',
		edit: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>',
		clock: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>',
		seal: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"></path><path d="M22 4L12 14l-3-3"></path></svg>'
	};

	/* ------------------------------------------------------------ trees */

	var TREES = {
		website: {
			service: 'Website4U',
			root: 'web_1',
			nodes: {
				web_1: {
					step: 1,
					cat: 'Digital footprint',
					q: 'What is the current status of your official business website?',
					hint: 'Choose your real situation to unlock the exact diagnosis.',
					opts: [
						{ title: 'Active website, but low conversions or outdated', desc: 'Traffic visits but rarely turns into phone calls or inquiries.', points: 2, next: 'web_has_issues' },
						{ title: 'No official website yet (starting from scratch)', desc: 'We currently rely on word-of-mouth or offline channels.', points: 0, next: 'web_no_site_blocker' },
						{ title: 'Only selling via WhatsApp or social media (Instagram, Facebook)', desc: 'Orders and inquiries are handled directly in manual chats.', points: 1, next: 'web_social_only' },
						{ title: 'Website exists but broken or abandoned by a past developer', desc: 'Errors, slow load times, or unable to edit text and products.', points: 1, next: 'web_has_issues' }
					]
				},
				web_no_site_blocker: {
					step: 2,
					cat: 'Expansion roadblock',
					q: 'What has been the biggest obstacle holding back your website launch?',
					hint: 'This helps us structure the right development scope for you.',
					opts: [
						{ title: 'Could not find a dependable SME tech partner', desc: 'Past freelancers were unreliable or demanded enterprise rates.', points: 0, next: 'web_new_goals' },
						{ title: 'Believed social media or referrals were sufficient', desc: 'Now realising customers search Google before doing business.', points: 1, next: 'web_new_goals' },
						{ title: 'Worried about ongoing technical maintenance', desc: 'Need a system that runs smoothly without coding knowledge.', points: 1, next: 'web_new_goals' },
						{ title: 'Budget uncertainty or unclear return on investment', desc: 'Need transparent, fixed pricing with tangible lead outcomes.', points: 0, next: 'web_new_goals' }
					]
				},
				web_has_issues: {
					step: 2,
					cat: 'Conversion architecture',
					q: 'Where does your current website lose the most potential clients?',
					hint: 'Identify your main drop-off bottleneck.',
					opts: [
						{ title: 'Generic brochure layout', desc: 'Dense walls of text with zero clear WhatsApp or call buttons.', points: 1, next: 'web_opt_goals' },
						{ title: 'Slow load speed and broken on mobile phones', desc: 'Takes more than 3 seconds to load on 4G connections.', points: 1, next: 'web_opt_goals' },
						{ title: 'Broken enquiry forms and zero instant notifications', desc: 'Leads get lost or land in spam without alerts.', points: 0, next: 'web_opt_goals' },
						{ title: 'Lacks trust badges, case studies and social proof', desc: 'Looks generic so buyers compare on price alone.', points: 2, next: 'web_opt_goals' }
					]
				},
				web_social_only: {
					step: 2,
					cat: 'Platform bottleneck',
					q: 'What is your biggest limitation relying only on Instagram and WhatsApp?',
					hint: 'Social media reaches people, but a website closes transactions.',
					opts: [
						{ title: 'Zero visibility when customers search on Google', desc: 'Competitors capture all the ready-to-buy local search traffic.', points: 1, next: 'web_new_goals' },
						{ title: 'Exhausted answering basic pricing and catalogue questions', desc: 'Spending hours manually sharing pictures and repetitive FAQs.', points: 1, next: 'web_new_goals' },
						{ title: 'Customer hesitation on brand authenticity', desc: 'High-value clients demand an official .com or .in domain.', points: 1, next: 'web_new_goals' },
						{ title: 'No automated checkout or lead reservation system', desc: 'Drop-offs occur when responses are delayed past 5 minutes.', points: 0, next: 'web_new_goals' }
					]
				},
				web_new_goals: {
					step: 3,
					cat: 'Feature blueprint',
					q: 'What must your new website accomplish on day one of launch?',
					hint: 'Select the primary conversion driver for your new build.',
					opts: [
						{ title: 'One-tap WhatsApp chat and instant callback button', desc: 'Connect buyers with sales reps in under 30 seconds.', points: 4, next: LEAD },
						{ title: 'SEO architecture for local keyword rankings', desc: 'Show up when buyers search for your products in your city.', points: 4, next: LEAD },
						{ title: 'Clean showcase portfolio and verified client reviews', desc: 'Establish market authority before the sales call.', points: 3, next: LEAD },
						{ title: 'Self-manageable dashboard without touching code', desc: 'Update blogs, banners and enquiries effortlessly.', points: 3, next: LEAD }
					]
				},
				web_opt_goals: {
					step: 3,
					cat: 'Revamp strategy',
					q: 'What is your number one upgrade for the website overhaul?',
					hint: 'This becomes the core KPI of the redesigned system.',
					opts: [
						{ title: 'Triple form submissions with sticky mobile CTAs', desc: 'Turn existing traffic into qualified business inquiries.', points: 4, next: LEAD },
						{ title: 'Lightning speed (under 1.5s load times)', desc: 'High-speed hosting with image CDN caching.', points: 4, next: LEAD },
						{ title: 'Direct CRM sync and instant WhatsApp lead alerts', desc: 'Never miss a contact notification outside office hours.', points: 4, next: LEAD },
						{ title: 'Complete UI redesign matching modern SaaS aesthetics', desc: 'Clean typography, responsive grid and custom vectors.', points: 3, next: LEAD }
					]
				}
			}
		},

		crm: {
			service: 'CRM4U',
			root: 'crm_1',
			nodes: {
				crm_1: {
					step: 1,
					cat: 'Pipeline audit',
					q: 'How does your sales team currently manage customer leads?',
					hint: 'Select the operational tool your reps use daily.',
					opts: [
						{ title: 'Manual Excel or Google Sheets', desc: 'Reps update sheets manually at the end of the day.', points: 1, next: 'crm_issues' },
						{ title: 'Personal WhatsApp chats and call logs', desc: 'Inquiries sit on individual reps\u2019 personal phones.', points: 0, next: 'crm_issues' },
						{ title: 'Existing CRM (Zoho, HubSpot) but poor adoption', desc: 'Too complex; reps find excuses to avoid entering details.', points: 2, next: 'crm_issues' },
						{ title: 'Paper diaries or no structured pipeline at all', desc: 'Leads are remembered from memory or lost entirely.', points: 0, next: 'crm_issues' }
					]
				},
				crm_issues: {
					step: 2,
					cat: 'Lead leakage risk',
					q: 'What is the biggest operational pain point with your current process?',
					hint: 'Where do potential deals slip through the cracks?',
					opts: [
						{ title: 'Follow-ups get forgotten or delayed by days', desc: 'No automated calendar alerts or WhatsApp nudges.', points: 1, next: 'crm_goals' },
						{ title: 'Hot leads get pushed down the list and ignored', desc: 'Customers who asked for a quote never get a response.', points: 0, next: 'crm_goals' },
						{ title: 'Management has zero visibility on deal stages', desc: 'Endless manual meetings just to find pipeline health.', points: 1, next: 'crm_goals' },
						{ title: 'Data leaves the company when a rep resigns', desc: 'Customer contact history stays on personal phones.', points: 0, next: 'crm_goals' }
					]
				},
				crm_goals: {
					step: 3,
					cat: 'Pipeline architecture',
					q: 'What is the number one outcome you expect from CRM4U?',
					hint: 'We calibrate your customised pipeline around this result.',
					opts: [
						{ title: 'Zero lead leakage', desc: 'Every phone inquiry and web form captured instantly.', points: 4, next: LEAD },
						{ title: 'One-click WhatsApp follow-ups with official templates', desc: 'Reps send quotations and follow-ups in two seconds.', points: 4, next: LEAD },
						{ title: 'Automated round-robin lead distribution', desc: 'Evenly distribute inquiries across reps with timer alerts.', points: 4, next: LEAD },
						{ title: 'Visual sales funnel dashboard for review', desc: 'Real-time metrics on conversion, revenue and rep speed.', points: 3, next: LEAD }
					]
				}
			}
		},

		seo: {
			service: 'SEO4U',
			root: 'seo_1',
			nodes: {
				seo_1: {
					step: 1,
					cat: 'Search visibility',
					q: 'How does your business rank on Google search today?',
					hint: 'Select the reality of your current Google ranking.',
					opts: [
						{ title: 'Completely invisible, not ranking for core services', desc: 'Searching for your service returns competitors only.', points: 0, next: 'seo_issues' },
						{ title: 'Stuck on page 2 to page 5 for commercial keywords', desc: 'Some impressions in Search Console, but zero calls.', points: 2, next: 'seo_issues' },
						{ title: 'Rank on Google Maps, but not organically', desc: 'Local profile gets calls, the website brings no organic traffic.', points: 2, next: 'seo_issues' },
						{ title: 'Rank for our company name only, nothing else', desc: 'Existing clients find us, new strangers never do.', points: 1, next: 'seo_issues' }
					]
				},
				seo_issues: {
					step: 2,
					cat: 'Search bottleneck',
					q: 'What is stopping you from breaking into the top three positions?',
					hint: 'The top three organic results capture most of the clicks.',
					opts: [
						{ title: 'Competitors have higher domain authority and backlinks', desc: 'They are mentioned on trusted industry blogs and directories.', points: 2, next: 'seo_goals' },
						{ title: 'No optimised service pages, all content on one page', desc: 'Google cannot tell which keyword belongs to which page.', points: 1, next: 'seo_goals' },
						{ title: 'Missing Google Business Profile reviews and geotags', desc: 'Competitors have 100+ reviews and dominate the local pack.', points: 1, next: 'seo_goals' },
						{ title: 'Slow server response and missing technical SEO', desc: 'Technical health scores hold the ranking back.', points: 1, next: 'seo_goals' }
					]
				},
				seo_goals: {
					step: 3,
					cat: 'Search dominance',
					q: 'What would SEO success look like for you in 90 days?',
					hint: 'Pick the organic milestone that moves revenue.',
					opts: [
						{ title: 'Daily qualified inbound calls from Google search', desc: 'Stop depending on paid Meta and Google ads.', points: 4, next: LEAD },
						{ title: 'Top three for 15+ high-intent regional keywords', desc: 'Push local competitors off the first screen.', points: 4, next: LEAD },
						{ title: 'Full Google Business Profile map-pack optimisation', desc: 'Capture 5-star reviews and rank first within 15 km.', points: 4, next: LEAD },
						{ title: 'Technical SEO cleanup and Core Web Vitals audit', desc: 'A clean foundation for long-term search stability.', points: 3, next: LEAD }
					]
				}
			}
		},

		whatsapp: {
			service: 'WhatsApp4U',
			root: 'wa_1',
			nodes: {
				wa_1: {
					step: 1,
					cat: 'Messaging engine',
					q: 'How does your company currently manage WhatsApp communication?',
					hint: 'Choose your existing messaging setup.',
					opts: [
						{ title: 'Standard personal WhatsApp on a single phone', desc: 'One person holds the phone; no team collaboration.', points: 0, next: 'wa_issues' },
						{ title: 'WhatsApp Business app, but no API automation', desc: 'Basic quick replies, everything sent manually.', points: 1, next: 'wa_issues' },
						{ title: 'Tried an API tool, but got banned or faced high costs', desc: 'Poor delivery, template rejections or heavy markup.', points: 2, next: 'wa_issues' },
						{ title: 'Do not use WhatsApp formally for sales yet', desc: 'Still on phone calls and unread emails.', points: 0, next: 'wa_issues' }
					]
				},
				wa_issues: {
					step: 2,
					cat: 'Communication limits',
					q: 'What is the biggest operational headache with your messaging?',
					hint: 'Where does your team waste the most time?',
					opts: [
						{ title: 'High risk of a number ban when broadcasting', desc: 'Losing the primary business number would be catastrophic.', points: 0, next: 'wa_goals' },
						{ title: 'Only one person can reply at a time', desc: 'Support stops when the phone owner is busy or away.', points: 0, next: 'wa_goals' },
						{ title: 'No chatbot flow to qualify leads before routing', desc: 'Reps answer the same five questions all day.', points: 1, next: 'wa_goals' },
						{ title: 'Zero auto-reply for after-hours inquiries', desc: 'Night-time buyers go to whoever answers instantly.', points: 1, next: 'wa_goals' }
					]
				},
				wa_goals: {
					step: 3,
					cat: 'Automation blueprint',
					q: 'Which capability must WhatsApp4U implement first?',
					hint: 'This gets configured first during implementation.',
					opts: [
						{ title: 'Official Meta green tick and multi-agent dashboard', desc: 'Shared inbox, assignment rules and company branding.', points: 4, next: LEAD },
						{ title: 'Smart chatbot with clickable quick replies', desc: 'Let clients pick service, city and request a quote.', points: 4, next: LEAD },
						{ title: 'Triggered CRM drip follow-ups (day 1, 3 and 7)', desc: 'Automated nurture that revives cold prospects.', points: 4, next: LEAD },
						{ title: 'Verified Meta Cloud API connection, zero ban risk', desc: 'Direct official API with high delivery speeds.', points: 3, next: LEAD }
					]
				}
			}
		},

		smo: {
			service: 'SMO4U',
			root: 'smo_1',
			nodes: {
				smo_1: {
					step: 1,
					cat: 'Social engine',
					q: 'What is the current state of your social media profiles?',
					hint: 'Instagram, LinkedIn and Facebook pages.',
					opts: [
						{ title: 'Inactive or dormant profiles', desc: 'Accounts exist but look abandoned to prospects.', points: 0, next: 'smo_issues' },
						{ title: 'Post regularly, but engagement and inquiries are zero', desc: 'Consistent graphics, nobody likes or DMs.', points: 1, next: 'smo_issues' },
						{ title: 'Lots of followers, but zero paying customers', desc: 'Vanity metrics that never turn into orders.', points: 2, next: 'smo_issues' },
						{ title: 'No formal company pages set up yet', desc: 'Need profile creation and visual branding.', points: 0, next: 'smo_issues' }
					]
				},
				smo_issues: {
					step: 2,
					cat: 'Content bottleneck',
					q: 'Why has consistent posting taken a backseat in your business?',
					hint: 'We solve the exact production bottleneck slowing you down.',
					opts: [
						{ title: 'No internal designer or video editor', desc: 'Professional graphics take too much time.', points: 0, next: 'smo_goals' },
						{ title: 'Zero short-form video Reels or founder clips', desc: 'Static image reach has dropped across platforms.', points: 1, next: 'smo_goals' },
						{ title: 'DMs and comments go unreplied for hours', desc: 'Hot inquiries cool down before a rep replies.', points: 1, next: 'smo_goals' },
						{ title: 'Founder is too busy with daily operations', desc: 'Need a hands-off, automated posting engine.', points: 1, next: 'smo_goals' }
					]
				},
				smo_goals: {
					step: 3,
					cat: 'Growth blueprint',
					q: 'What is your primary commercial goal for SMO4U?',
					hint: 'This decides your content calendar and creative output.',
					opts: [
						{ title: 'Weekly verified inbound DMs and WhatsApp leads', desc: 'Content built to make prospects ask for pricing.', points: 4, next: LEAD },
						{ title: 'High-trust brand authority before sales calls', desc: 'Make prospects confident paying upfront.', points: 4, next: LEAD },
						{ title: 'Fully managed monthly posting engine', desc: 'Design, copy, hashtags and scheduling handled for you.', points: 3, next: LEAD },
						{ title: 'Short-form Reels production with professional hooks', desc: 'Video formats that break through algorithm reach.', points: 4, next: LEAD }
					]
				}
			}
		},

		marketing: {
			service: 'Marketing4U',
			root: 'mkt_1',
			nodes: {
				mkt_1: {
					step: 1,
					cat: 'Nurture engine',
					q: 'How do you currently re-engage old inquiries and past quotes?',
					hint: 'Your secondary sales follow-up.',
					opts: [
						{ title: 'We do not, if they do not buy now they are lost', desc: 'Most sales need several touches; we stop at one.', points: 0, next: 'mkt_issues' },
						{ title: 'Manual calls whenever reps have free time', desc: 'Inconsistent follow-ups reps dread doing.', points: 1, next: 'mkt_issues' },
						{ title: 'Occasional bulk SMS or email blast, low open rates', desc: 'Generic blasts get flagged as spam or ignored.', points: 1, next: 'mkt_issues' },
						{ title: 'Automated drip exists, but conversion is low', desc: 'Emails send automatically, buyers do not respond.', points: 2, next: 'mkt_issues' }
					]
				},
				mkt_issues: {
					step: 2,
					cat: 'Unrealised revenue',
					q: 'How many past contacts sit dormant in your records?',
					hint: 'Your dormant database is untapped revenue.',
					opts: [
						{ title: '100 to 500 past leads and customer contacts', desc: 'Ideal for an immediate WhatsApp reactivation offer.', points: 1, next: 'mkt_goals' },
						{ title: '500 to 2,500 qualified past inquiries', desc: 'Significant revenue with automated segmentation.', points: 1, next: 'mkt_goals' },
						{ title: '2,500+ dormant contacts', desc: 'Needs phased warming to protect domain reputation.', points: 2, next: 'mkt_goals' },
						{ title: 'Never organised contacts into a single clean list', desc: 'Needs cleaning, de-duplication and consolidation.', points: 0, next: 'mkt_goals' }
					]
				},
				mkt_goals: {
					step: 3,
					cat: 'Automation strategy',
					q: 'What is your primary re-engagement objective?',
					hint: 'This becomes your core automated sequence.',
					opts: [
						{ title: 'WhatsApp + SMS + email omni-drip campaign', desc: 'No qualified prospect is ever abandoned.', points: 4, next: LEAD },
						{ title: 'Reactivate 15%+ of cold inquiries in 30 days', desc: 'Cash flow without spending on ads.', points: 4, next: LEAD },
						{ title: 'Automated Google review and referral collection', desc: 'Happy clients become 5-star reviews on autopilot.', points: 4, next: LEAD },
						{ title: 'Anniversary, birthday and renewal alerts', desc: 'Keep clients tied to your service year after year.', points: 3, next: LEAD }
					]
				}
			}
		}
	};

	/* ------------------------------------------------------------ state */

	var state = {
		service: 'website',
		node: TREES.website.root,
		history: [],
		answers: {},
		custom: '',
		sending: false,
		done: false,
		captchaWidget: null
	};

	var els = {
		fill: root.querySelector('#b4u-fill'),
		bar: root.querySelector('.b4u-bar'),
		step: root.querySelector('#b4u-step'),
		q: root.querySelector('#b4u-q'),
		hint: root.querySelector('#b4u-hint'),
		content: root.querySelector('#b4u-content'),
		score: root.querySelector('#b4u-score'),
		inplace: root.querySelector('#b4u-inplace'),
		left: root.querySelector('#b4u-left'),
		pct: root.querySelector('#b4u-pct'),
		line: root.querySelector('#b4u-graph-line'),
		fillPath: root.querySelector('#b4u-graph-fill'),
		tabs: Array.prototype.slice.call(root.querySelectorAll('.b4u-tab')),
		checks: [
			root.querySelector('#b4u-chk-1'),
			root.querySelector('#b4u-chk-2'),
			root.querySelector('#b4u-chk-3'),
			root.querySelector('#b4u-chk-4')
		]
	};

	function node() {
		return TREES[state.service].nodes[state.node] || null;
	}

	function optionCount() {
		var n = 0;
		Object.keys(state.answers).forEach(function (k) {
			if (state.answers[k]) {
				n++;
			}
		});
		return n;
	}

	function scoreOf() {
		var pts = 0;
		Object.keys(state.answers).forEach(function (k) {
			var a = state.answers[k];
			if (a) {
				pts += a.points || 0;
			}
		});
		return Math.min(pts, TOTAL);
	}

	/* ------------------------------------------------------------ render */

	function setTabs() {
		els.tabs.forEach(function (tab) {
			var on = tab.getAttribute('data-service') === state.service;
			tab.classList.toggle('is-active', on);
			tab.setAttribute('aria-selected', on ? 'true' : 'false');
			tab.setAttribute('tabindex', on ? '0' : '-1');
		});
	}

	function setStep(label, percent) {
		els.step.textContent = label;
		els.fill.style.width = percent + '%';
		if (els.bar) {
			els.bar.setAttribute('aria-valuenow', String(Math.round(percent)));
		}
	}

	function renderQuestion() {
		var n = node();
		if (!n) {
			return;
		}

		var tree = TREES[state.service];
		setStep('Step ' + n.step + ' of 4 \u00b7 ' + n.cat.toLowerCase() + ' (' + tree.service + ')', n.step * 25);
		els.q.textContent = n.q;
		els.hint.textContent = n.hint;

		var wrap = document.createElement('div');
		var opts = document.createElement('div');
		opts.className = 'b4u-opts';
		opts.setAttribute('role', 'radiogroup');
		opts.setAttribute('aria-label', n.q);

		n.opts.forEach(function (opt, i) {
			var selected = state.answers[state.node] && state.answers[state.node].index === i;
			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'b4u-opt';
			btn.setAttribute('role', 'radio');
			btn.setAttribute('aria-checked', selected ? 'true' : 'false');

			var top = document.createElement('span');
			top.className = 'b4u-opt-top';

			var ico = document.createElement('span');
			ico.className = 'b4u-opt-ico';
			ico.innerHTML = ICON.check;

			var radio = document.createElement('span');
			radio.className = 'b4u-radio';
			radio.setAttribute('aria-hidden', 'true');

			top.appendChild(ico);
			top.appendChild(radio);

			var name = document.createElement('span');
			name.className = 'b4u-opt-name';
			name.textContent = opt.title;

			var desc = document.createElement('span');
			desc.className = 'b4u-opt-desc';
			desc.textContent = opt.desc;

			btn.appendChild(top);
			btn.appendChild(name);
			btn.appendChild(desc);
			btn.addEventListener('click', function () {
				choose(i);
			});

			opts.appendChild(btn);
		});

		var custom = document.createElement('label');
		custom.className = 'b4u-custom';
		custom.innerHTML = ICON.edit;

		var input = document.createElement('input');
		input.type = 'text';
		input.value = state.custom;
		input.placeholder = 'Or describe your own situation and press Enter';
		input.addEventListener('input', function () {
			state.custom = input.value;
		});
		input.addEventListener('keydown', function (ev) {
			if (ev.key === 'Enter') {
				ev.preventDefault();
				chooseCustom();
			}
		});
		custom.appendChild(input);

		opts.appendChild(custom);
		wrap.appendChild(opts);

		var nav = document.createElement('div');
		nav.className = 'b4u-nav';

		if (state.history.length) {
			var back = document.createElement('button');
			back.type = 'button';
			back.className = 'b4u-back';
			back.innerHTML = ICON.back + '<span>Back</span>';
			back.addEventListener('click', goBack);
			nav.appendChild(back);
		} else {
			nav.appendChild(document.createElement('span'));
		}

		var skip = document.createElement('button');
		skip.type = 'button';
		skip.className = 'b4u-skip';
		skip.textContent = 'Skip this step';
		skip.addEventListener('click', skipStep);
		nav.appendChild(skip);

		wrap.appendChild(nav);

		els.content.replaceChildren(wrap);
		updateDashboard();
	}

	function renderLead() {
		setStep('Final step \u00b7 where should we send it', 100);
		els.q.textContent = 'Where should we send your audit breakdown?';
		els.hint.textContent = 'We send the scored report and call you about the gaps. No spam, no cold sequences.';

		var form = document.createElement('form');
		form.className = 'b4u-form';
		form.noValidate = false;

		var fields = document.createElement('div');
		fields.className = 'b4u-fields';

		var defs = [
			{ id: 'b4u-first', key: 'firstName', label: 'First name', type: 'text', placeholder: 'Rahul', required: true },
			{ id: 'b4u-last', key: 'lastName', label: 'Last name', type: 'text', placeholder: 'Verma', required: true },
			{ id: 'b4u-phone', key: 'phone', label: 'WhatsApp or phone', type: 'tel', placeholder: '+91 98765 43210', required: true },
			{ id: 'b4u-email', key: 'email', label: 'Work email', type: 'email', placeholder: 'rahul@company.com', required: true },
			{ id: 'b4u-company', key: 'company', label: 'Company', type: 'text', placeholder: 'Verma Logistics', required: true },
			{ id: 'b4u-notes', key: 'notes', label: 'Anything specific for our team (optional)', type: 'text', placeholder: 'Need a revamp within three weeks', required: false, full: true }
		];

		defs.forEach(function (d) {
			var field = document.createElement('div');
			field.className = 'b4u-field' + (d.full ? ' is-full' : '');

			var label = document.createElement('label');
			label.setAttribute('for', d.id);
			label.textContent = d.label;

			var input = document.createElement('input');
			input.className = 'b4u-input';
			input.id = d.id;
			input.name = d.key;
			input.type = d.type;
			input.placeholder = d.placeholder;
			input.required = !!d.required;
			input.autocomplete = d.type === 'email' ? 'email' : (d.type === 'tel' ? 'tel' : 'off');

			field.appendChild(label);
			field.appendChild(input);
			fields.appendChild(field);
		});

		var nav = document.createElement('div');
		nav.className = 'b4u-nav';

		var back = document.createElement('button');
		back.type = 'button';
		back.className = 'b4u-back';
		back.innerHTML = ICON.back + '<span>Back</span>';
		back.addEventListener('click', goBack);

		var submit = document.createElement('button');
		submit.type = 'submit';
		submit.className = 'b4u-submit';
		submit.innerHTML = '<span>Get my audit</span>' + ICON.arrow;

		nav.appendChild(back);
		nav.appendChild(submit);

		form.appendChild(fields);

		if (cap.enabled && cap.version === 'v2' && cap.siteKey) {
			var capBox = document.createElement('div');
			capBox.className = 'b4u-captcha';
			form.appendChild(capBox);
			mountV2(capBox);
		}

		form.appendChild(nav);
		form.addEventListener('submit', submitLead);

		els.content.replaceChildren(form);
		updateDashboard();
	}

	function renderSuccess(data) {
		setStep('Audit dispatched', 100);
		els.q.textContent = 'Assessment confirmed';
		els.hint.textContent = '';

		var box = document.createElement('div');
		box.className = 'b4u-success';

		var ico = document.createElement('div');
		ico.className = 'b4u-success-ico';
		ico.innerHTML = ICON.seal;

		var h = document.createElement('h4');
		h.textContent = 'Audit generated for ' + data.company;

		var p = document.createElement('p');
		p.textContent = 'Thank you, ' + data.firstName + '. Your baseline is ' + data.score + ' of 16 and has been logged with our team. We will reach out on ' + data.phone + ' with the breakdown.';

		var pill = document.createElement('div');
		pill.className = 'b4u-pill';
		pill.innerHTML = ICON.clock;
		var pillText = document.createElement('span');
		var synced = ['api', 'webhook', 'webform'].indexOf(data.mode) !== -1;
		pillText.textContent = synced ? 'Synced with the Build4U CRM pipeline' : 'Saved in preview mode';
		pill.appendChild(pillText);

		box.appendChild(ico);
		box.appendChild(h);
		box.appendChild(p);
		box.appendChild(pill);

		if (cfg.whatsapp) {
			var wa = document.createElement('a');
			wa.className = 'b4u-submit';
			wa.href = 'https://api.whatsapp.com/send?phone=' + encodeURIComponent(cfg.whatsapp) +
				'&text=' + encodeURIComponent('Hi Build4U, I just completed the ' + data.service + ' audit for ' + data.company + '. Let us discuss the plan.');
			wa.target = '_blank';
			wa.rel = 'noopener noreferrer';
			wa.innerHTML = '<span>Chat on WhatsApp</span>' + ICON.arrow;
			wa.style.textDecoration = 'none';
			box.appendChild(wa);
		}

		els.content.replaceChildren(box);
		updateDashboard(true);
	}

	/* ------------------------------------------------------------ actions */

	function choose(index) {
		var n = node();
		if (!n) {
			return;
		}
		var opt = n.opts[index];
		state.answers[state.node] = { index: index, title: opt.title, points: opt.points };
		state.history.push(state.node);
		state.custom = '';
		goTo(opt.next);
	}

	function chooseCustom() {
		var text = state.custom.trim();
		var n = node();
		if (!text || !n) {
			return;
		}
		state.answers[state.node] = { index: 99, title: 'Custom: ' + text, points: 2 };
		state.history.push(state.node);
		state.custom = '';
		goTo(n.opts[0].next);
	}

	function skipStep() {
		var n = node();
		if (!n) {
			return;
		}
		state.history.push(state.node);
		goTo(n.opts[0].next);
	}

	function goBack() {
		if (!state.history.length) {
			return;
		}
		state.node = state.history.pop();
		delete state.answers[state.node];
		state.custom = '';
		render();
	}

	function goTo(next) {
		if (next === LEAD) {
			state.node = LEAD;
			renderLead();
			return;
		}
		state.node = next;
		renderQuestion();
		scrollToCard();
	}

	function scrollToCard() {
		if (window.matchMedia && window.matchMedia('(max-width: 1024px)').matches) {
			var card = root.querySelector('.b4u-card');
			if (card && card.getBoundingClientRect().top < 0) {
				card.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		}
	}

	function render() {
		setTabs();
		if (state.node === LEAD) {
			renderLead();
		} else {
			renderQuestion();
		}
	}

	function serviceName() {
		return TREES[state.service].service;
	}

	function updateDashboard(done) {
		var score = scoreOf();
		var left = Math.max(TOTAL - score, 0);
		var pct = Math.round((score / TOTAL) * 100);

		els.score.textContent = score + ' of ' + TOTAL;
		els.inplace.textContent = String(score);
		els.left.textContent = String(left);
		els.pct.textContent = pct + '% ready';

		var yPeak = 65 - Math.round((score / TOTAL) * 48);
		var yMid = 65 - Math.round((score / TOTAL) * 32);
		var line = 'M0,65 Q85,' + yPeak + ' 170,' + yMid + ' T340,' + yPeak;
		els.line.setAttribute('d', line);
		els.fillPath.setAttribute('d', line + ' L340,70 L0,70 Z');

		var answered = optionCount();
		els.checks.forEach(function (li, i) {
			if (!li) {
				return;
			}
			var on = i < 3 ? answered >= i + 1 : (done || state.node === LEAD);
			li.classList.toggle('is-done', !!on);
		});
	}

	/* --------------------------------------------------------------- lead */

	function collect(form) {
		var get = function (key) {
			var field = form ? form.elements[key] : null;
			return field && field.value ? field.value.trim() : '';
		};

		var answers = [];
		state.history.forEach(function (nodeId, i) {
			var n = TREES[state.service].nodes[nodeId];
			var a = state.answers[nodeId];
			if (n && a) {
				answers.push({
					step: i + 1,
					category: n.cat,
					question: n.q,
					answer: a.title,
					points: a.points
				});
			}
		});

		return {
			firstName: get('firstName'),
			lastName: get('lastName'),
			phone: get('phone'),
			email: get('email'),
			company: get('company'),
			notes: get('notes'),
			service: serviceName(),
			score: scoreOf(),
			readiness: els.pct.textContent,
			answers: answers
		};
	}

	function submitLead(ev) {
		ev.preventDefault();
		if (state.sending) {
			return;
		}

		var form = ev.target;
		var button = form.querySelector('.b4u-submit');
		var original = button.innerHTML;

		clearError(form);
		state.sending = true;
		button.disabled = true;
		button.innerHTML = '<span>Verifying\u2026</span>';

		getCaptcha().then(function (token) {
			if (cap.enabled && cap.required && !token) {
				throw new Error('captcha');
			}

			var data = collect(form);
			data.captchaToken = token;
			button.innerHTML = '<span>Sending\u2026</span>';

			return send(data).then(function (res) {
				if (res && res.ok === false && res.mode === 'captcha') {
					throw new Error('captcha');
				}
				return res;
			}).then(function (res) {
				state.sending = false;
				data.mode = (res && res.mode) || 'preview';
				renderSuccess(data);
			});
		}).catch(function (err) {
			state.sending = false;
			button.disabled = false;
			button.innerHTML = original;

			showError(
				form,
				(err && err.message === 'captcha')
					? 'Please complete the reCAPTCHA check and try again.'
					: 'We could not send that. Please check the details or WhatsApp us directly.'
			);

			if (cap.version === 'v2' && state.captchaWidget !== null && window.grecaptcha) {
				try {
					window.grecaptcha.reset(state.captchaWidget);
				} catch (e) {}
			}
		});
	}

	function showError(form, message) {
		var err = document.createElement('p');
		err.className = 'b4u-hint b4u-error';
		err.setAttribute('role', 'alert');
		err.textContent = message;
		form.appendChild(err);
	}

	function clearError(form) {
		var old = form.querySelector('.b4u-error');
		if (old && old.parentNode) {
			old.parentNode.removeChild(old);
		}
	}

	/* -------------------------------------------------------------- captcha */

	function mountV2(container) {
		var tried = false;

		var render = function () {
			if (tried || !window.grecaptcha || !window.grecaptcha.render) {
				return false;
			}
			tried = true;
			try {
				state.captchaWidget = window.grecaptcha.render(container, {
					sitekey: cap.siteKey,
					theme: (document.documentElement.getAttribute('data-theme') === 'dark') ? 'dark' : 'light'
				});
			} catch (e) {
				state.captchaWidget = null;
			}
			return true;
		};

		if (render()) {
			return;
		}

		// The script loads async: Google calls this once it is ready.
		window.b4uCaptchaOnload = render;

		var tries = 0;
		var timer = window.setInterval(function () {
			tries++;
			if (render() || tries > 40) {
				window.clearInterval(timer);
			}
		}, 250);
	}

	function getCaptcha() {
		return new Promise(function (resolve) {
			if (!cap.enabled || !cap.siteKey) {
				resolve('');
				return;
			}

			if (cap.version === 'v2') {
				if (window.grecaptcha && window.grecaptcha.getResponse && state.captchaWidget !== null) {
					resolve(window.grecaptcha.getResponse(state.captchaWidget) || '');
					return;
				}
				resolve('');
				return;
			}

			// v3: a fresh token right before submit, they expire after two minutes.
			if (!window.grecaptcha || !window.grecaptcha.execute || !window.grecaptcha.ready) {
				resolve('');
				return;
			}
			window.grecaptcha.ready(function () {
				window.grecaptcha.execute(cap.siteKey, { action: cap.action || 'b4u_audit' })
					.then(function (token) {
						resolve(token || '');
					})
					.catch(function () {
						resolve('');
					});
			});
		});
	}

	/* --------------------------------------------------------------- send */

	/**
	 * REST first, admin-ajax second. Both keep the Zoho credentials on the
	 * server; the browser only ever sends the audit payload.
	 */
	function send(data) {
		var json = function (res) {
			return res.json().catch(function () {
				return null;
			}).then(function (body) {
				if (body && typeof body.ok === 'boolean') {
					return body;
				}
				throw new Error('bad response');
			});
		};

		var viaRest = function () {
			if (!cfg.restUrl) {
				throw new Error('no rest');
			}
			return fetch(cfg.restUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify(data)
			}).then(json);
		};

		var viaAjax = function () {
			if (!cfg.ajaxUrl) {
				throw new Error('no ajax');
			}
			var body = new window.FormData();
			body.append('action', 'b4u_lead');
			body.append('payload', JSON.stringify(data));
			return fetch(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			}).then(json);
		};

		return viaRest()
			.catch(function () {
				return viaAjax();
			})
			.catch(function () {
				if (window.console && console.info) {
					console.info('[Build4U Audit] No server endpoint reachable; nothing was sent.');
				}
				return { ok: true, mode: 'preview', message: 'preview' };
			});
	}

	/* ---------------------------------------------------------------- wiring */

	els.tabs.forEach(function (tab) {
		tab.addEventListener('click', function () {
			var svc = tab.getAttribute('data-service');
			if (!TREES[svc] || svc === state.service) {
				return;
			}
			state.service = svc;
			state.node = TREES[svc].root;
			state.history = [];
			state.answers = {};
			state.custom = '';
			state.done = false;
			render();
		});
	});

	render();
})();

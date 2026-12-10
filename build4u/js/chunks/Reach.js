import { j as e, b as Head, R as Reveal, I as Icon, A as Cta, f as Consult } from "./client.js";

/* Content for the CRM-first positioning: problem statements, the CRM connection,
   the "no plugin bloat" argument, the SEO reality check and automation.
   Shared by the home page and the service pages. */

const PROBLEMS = [
  {
    tag: "Lost leads",
    title: "Enquiries arrive and then vanish",
    text: "A form lands in an inbox, a chat arrives on a staff phone, a call request is written on paper. By Friday nobody can say which enquiries were answered.",
    fix: "Every enquiry becomes a CRM lead with its source attached.",
  },
  {
    tag: "CRM branded forms",
    title: "The CRM sends customers to its own page",
    text: "Most CRMs give you a hosted form with their URL and their branding. A visitor who was ready to enquire now has to leave your website to fill it in.",
    fix: "Forms are built in your theme. The CRM receives the lead behind the scenes.",
  },
  {
    tag: "Plugin bloat",
    title: "One plugin, twenty features, three used",
    text: "A single marketplace plugin can ship sliders, pop-ups, forms, analytics and a builder. You use a fraction, but every visitor downloads all of it.",
    fix: "A small plugin we write for your exact requirement.",
  },
  {
    tag: "WooCommerce",
    title: "A whole store just to take a payment",
    text: "You wanted one gateway for a deposit or a subscription, and the answer was WooCommerce: products, carts, checkout templates and add-ons to maintain.",
    fix: "The gateway is connected to your page. No store required.",
  },
  {
    tag: "SEO promises",
    title: "\u201cPage one in fifteen days\u201d",
    text: "Rankings that appear that fast are borrowed or bought. They fade quickly, and the domain carries the damage long after the invoice is paid.",
    fix: "Research first, then content, with honest timelines.",
  },
  {
    tag: "No follow-up",
    title: "Marketing spends, memory forgets",
    text: "There is no reminder, no owner and no stage. The lead that was not closed this week is quietly forgotten next week, and the campaign gets blamed.",
    fix: "CRM automation owns the follow-up, not a person's memory.",
  },
];

const CONNECT_STEPS = [
  { n: "01", title: "Visitor sends the form", text: "A form, quote request or pop-up on your own page, in your own design, on your own domain." },
  { n: "02", title: "A lead is created", text: "The CRM gets the lead with source, page, campaign and time attached. No email digging, no retyping." },
  { n: "03", title: "Automation takes over", text: "Scoring, owner assignment, an instant acknowledgement and the first follow-up task, sent within seconds." },
  { n: "04", title: "Your team sells", text: "Calls, notes, quotes and stages live on one record, so reporting reflects what really happened." },
];

const CONNECT_LEFT = [
  "Website forms and landing pages",
  "WhatsApp chats and enquiry buttons",
  "Call requests and brochure downloads",
  "Campaign replies from email and social",
  "Existing leads imported from Excel or an old CRM",
];

const CONNECT_RIGHT = [
  "Your fonts, colours, spacing and buttons",
  "No CRM-branded form page or redirect",
  "No iframe, no login wall, no third-party widget",
  "Consent text and privacy links you control",
  "Fast pages: the connection adds no heavy scripts",
];

const PLUGIN_ROWS = [
  ["Features shipped", "20+ features, most switched off", "Only the features your business uses"],
  ["Page weight", "Every visitor downloads all of it", "A few KB, loaded only where it is needed"],
  ["Security", "Public code, a known target, patched on the vendor's schedule", "Small, purpose-built code, ours to patch immediately"],
  ["Cost", "A licence per site, renewed every year", "One build you own, with the source"],
  ["Dependencies", "Must match a theme, builder or plugin version", "Written for your website only"],
];

const SEO_PHASES = [
  { phase: "Weeks 1\u20132", title: "Analysis", text: "Your website, competitors and the queries that already bring impressions. Nothing is written before this." },
  { phase: "Weeks 3\u20136", title: "Structure and content", text: "Technical fixes, page structure, titles, internal links and the first content cluster published." },
  { phase: "Months 2\u20134", title: "Traction", text: "Pages start earning impressions and clicks for lower-competition, high-intent searches." },
  { phase: "Month 4 onward", title: "Compounding", text: "Content and links accumulate, competitive terms move, and pages are refreshed rather than abandoned." },
];

const KEYWORDS = [
  "crm software for small business",
  "crm integration with website",
  "wordpress plugin development company",
  "payment gateway integration without woocommerce",
  "whatsapp business api provider",
  "seo agency for manufacturers",
  "google business profile optimisation",
  "how to get more leads from website",
];

const AUTOMATIONS = [
  { icon: "share", title: "Social posting on schedule", text: "One approved calendar, published automatically across your channels, so the profile never goes quiet in a busy month." },
  { icon: "message", title: "Replies and DM capture", text: "Common questions answered instantly, and real enquiries captured as CRM leads with the channel attached." },
  { icon: "send", title: "Email journeys", text: "Welcome, quote follow-up, reminder and re-engagement sequences triggered by the CRM stage, not by memory." },
  { icon: "users", title: "Lead routing and tasks", text: "New leads assigned to the right person with a first-response task, so nobody waits for a Monday meeting." },
  { icon: "chart", title: "Reporting digests", text: "A weekly summary of leads by source, unanswered conversations and campaigns worth repeating." },
  { icon: "shield", title: "Backups and update routine", text: "Scheduled backups, monitored updates and a security review on a fixed cycle, not when something breaks." },
];

function Section({ id, className, eyebrow, title, text, children }) {
  return e.jsx("section", {
    id,
    className: className || "section",
    children: e.jsx("div", {
      className: "container",
      children: e.jsxs(e.Fragment, {
        children: [
          e.jsx(Head, { eyebrow, title, children: text }),
          children,
        ],
      }),
    }),
  });
}

export function Problems() {
  return e.jsx(Section, {
    id: "problems",
    eyebrow: "The real problems",
    title: "The problems we are called in to fix",
    text: "These are not hypothetical. They are the requests that arrive every week from businesses that already have a website, a CRM or an agency.",
    children: e.jsx("div", {
      className: "problem-grid",
      children: PROBLEMS.map(function (p, i) {
        return e.jsx(
          Reveal,
          {
            delay: i * 60,
            className: "col",
            children: e.jsxs("article", {
              className: "problem-card",
              children: [
                e.jsx("span", { className: "problem-tag", children: p.tag }),
                e.jsx("h3", { className: "h3", children: p.title }),
                e.jsx("p", { children: p.text }),
                e.jsxs("p", {
                  className: "problem-fix",
                  children: [e.jsx(Icon, { name: "check", size: 16 }), e.jsx("span", { children: p.fix })],
                }),
              ],
            }),
          },
          p.title
        );
      }),
    }),
  });
}

export function CrmFlow() {
  return e.jsx(Section, {
    id: "crm-connection",
    className: "section alt",
    eyebrow: "CRM connection",
    title: "Your website keeps its theme. Your leads go to the CRM.",
    text: "We do not give you a CRM form page. We connect your website to the CRM, so the form looks like your business and the lead still lands where your team works.",
    children: e.jsxs(e.Fragment, {
      children: [
        e.jsx("ol", {
          className: "flow",
          children: CONNECT_STEPS.map(function (s, i) {
            return e.jsx(
              Reveal,
              {
                as: "li",
                delay: i * 70,
                className: "flow-step",
                children: e.jsxs(e.Fragment, {
                  children: [
                    e.jsx("span", { className: "flow-num", children: s.n }),
                    e.jsx("h3", { children: s.title }),
                    e.jsx("p", { children: s.text }),
                  ],
                }),
              },
              s.n
            );
          }),
        }),
        e.jsxs("div", {
          className: "crm-split",
          children: [
            e.jsxs("article", {
              className: "crm-panel",
              children: [
                e.jsx("span", { className: "crm-panel-label", children: "What we connect" }),
                e.jsx("h3", { className: "h3", children: "Everything that produces a lead" }),
                e.jsx("ul", {
                  className: "tick-list",
                  children: CONNECT_LEFT.map(function (t) {
                    return e.jsxs("li", { children: [e.jsx(Icon, { name: "check", size: 16 }), t] }, t);
                  }),
                }),
              ],
            }),
            e.jsxs("article", {
              className: "crm-panel is-accent",
              children: [
                e.jsx("span", { className: "crm-panel-label", children: "What stays yours" }),
                e.jsx("h3", { className: "h3", children: "Your design, your domain, your data" }),
                e.jsx("ul", {
                  className: "tick-list",
                  children: CONNECT_RIGHT.map(function (t) {
                    return e.jsxs("li", { children: [e.jsx(Icon, { name: "check", size: 16 }), t] }, t);
                  }),
                }),
              ],
            }),
          ],
        }),
      ],
    }),
  });
}

export function NoPlugins() {
  return e.jsx(Section, {
    id: "no-plugins",
    eyebrow: "No plugin bloat",
    title: "We write our own plugins. You load only what you use.",
    text: "Market plugins are built for everybody's requirements, which is why they arrive with features you will never switch on. Every one of those features is code that runs, slows the site and can be exploited.",
    children: e.jsxs(e.Fragment, {
      children: [
        e.jsx(Reveal, {
          className: "cmp-wrap table-wrap",
          children: e.jsxs("table", {
            children: [
              e.jsx("caption", { className: "sr-only", children: "A market plugin compared with a plugin we develop" }),
              e.jsxs("thead", {
                children: e.jsxs("tr", {
                  children: [
                    e.jsx("th", { scope: "col", children: "What it means for your site" }),
                    e.jsx("th", { scope: "col", className: "col-old", children: "A market plugin" }),
                    e.jsx("th", { scope: "col", className: "col-new", children: "Our own plugin" }),
                  ],
                }),
              }),
              e.jsx("tbody", {
                children: PLUGIN_ROWS.map(function (r) {
                  return e.jsxs(
                    "tr",
                    {
                      children: [
                        e.jsx("td", { className: "first", children: r[0] }),
                        e.jsx("td", { className: "bad", children: r[1] }),
                        e.jsx("td", { className: "new good", children: r[2] }),
                      ],
                    },
                    r[0]
                  );
                }),
              }),
            ],
          }),
        }),
        e.jsxs("div", {
          className: "pay-grid",
          children: [
            e.jsxs("article", {
              className: "pay-card",
              children: [
                e.jsx("span", { className: "pay-flag", children: "The usual answer" }),
                e.jsx("h3", { className: "h3", children: "You want a payment gateway, so install WooCommerce" }),
                e.jsxs("ul", {
                  className: "minus-list",
                  children: [
                    "A product catalogue, cart and checkout you did not ask for",
                    "Checkout templates and tax rules to configure",
                    "Add-ons for the things the store does not do",
                    "Another platform to update, back up and monitor",
                  ].map(function (t) {
                    return e.jsx("li", { children: t }, t);
                  }),
                }),
              ],
            }),
            e.jsxs("article", {
              className: "pay-card is-accent",
              children: [
                e.jsx("span", { className: "pay-flag", children: "Our answer" }),
                e.jsx("h3", { className: "h3", children: "We connect the gateway directly to your website" }),
                e.jsxs("ul", {
                  className: "tick-list",
                  children: [
                    "Payments, deposits and subscriptions on your own page",
                    "The gateway confirms by webhook, so orders and CRM records are created automatically",
                    "No store platform, no cart, no checkout plugin",
                    "WooCommerce only if you genuinely sell a catalogue",
                  ].map(function (t) {
                    return e.jsxs("li", { children: [e.jsx(Icon, { name: "check", size: 16 }), t] }, t);
                  }),
                }),
              ],
            }),
          ],
        }),
      ],
    }),
  });
}

export function SeoReality() {
  return e.jsx(Section, {
    id: "seo-reality",
    className: "section alt",
    eyebrow: "Organic search",
    title: "SEO is research, not a one-day magic trick",
    text: "It is not a fifteen-day fix and it is not a monthly switch. We analyse the website, study the searches your buyers actually type, and then earn the ranking with pages and content.",
    children: e.jsxs(e.Fragment, {
      children: [
        e.jsxs("div", {
          className: "seo-split",
          children: [
            e.jsx("ol", {
              className: "track",
              children: SEO_PHASES.map(function (p, i) {
                return e.jsx(
                  Reveal,
                  {
                    as: "li",
                    delay: i * 70,
                    className: "track-row",
                    children: e.jsxs(e.Fragment, {
                      children: [
                        e.jsx("span", { className: "track-phase", children: p.phase }),
                        e.jsxs("div", {
                          className: "track-body",
                          children: [
                            e.jsx("h3", { children: p.title }),
                            e.jsx("p", { children: p.text }),
                          ],
                        }),
                      ],
                    }),
                  },
                  p.phase
                );
              }),
            }),
            e.jsx(Reveal, {
              className: "kw-card",
              children: e.jsxs(e.Fragment, {
                children: [
                  e.jsx("span", { className: "eyebrow", children: "What we research" }),
                  e.jsx("h3", { className: "h3", children: "The queries your buyers type" }),
                  e.jsx("div", {
                    className: "kw-cloud",
                    children: KEYWORDS.map(function (k) {
                      return e.jsx("span", { className: "kw-chip", children: k }, k);
                    }),
                  }),
                  e.jsx("p", {
                    className: "fine",
                    children:
                      "Sample research themes. Your own list is built from your market, your Search Console data and the questions your sales team answers.",
                  }),
                ],
              }),
            }),
          ],
        }),
        e.jsx(Reveal, {
          className: "seo-note",
          children: e.jsxs(e.Fragment, {
            children: [
              e.jsx(Icon, { name: "clock", size: 20 }),
              e.jsxs("p", {
                children: [
                  e.jsx("strong", { children: "Honest expectation:" }),
                  " first movement usually appears after six to twelve weeks of consistent work, and compounds for months after that. Anyone promising page one in fifteen days is selling a trick you will pay for twice.",
                ],
              }),
            ],
          }),
        }),
      ],
    }),
  });
}

export function Automation() {
  return e.jsx(Section, {
    id: "automation",
    eyebrow: "Automation",
    title: "The repetitive work runs itself",
    text: "Social posting, replies, follow-ups and reminders can be automated. Judgement, pricing and closing a deal cannot, so we automate the first and leave the second to your team.",
    children: e.jsx("div", {
      className: "auto-grid",
      children: AUTOMATIONS.map(function (a, i) {
        return e.jsx(
          Reveal,
          {
            delay: i * 50,
            className: "col",
            children: e.jsxs("article", {
              className: "auto-card",
              children: [
                e.jsx("span", { className: "auto-ico", children: e.jsx(Icon, { name: a.icon, size: 20 }) }),
                e.jsx("h3", { className: "h3", children: a.title }),
                e.jsx("p", { children: a.text }),
              ],
            }),
          },
          a.title
        );
      }),
    }),
  });
}

/* Service page extras: rendered from the service data in client.js. */
export function ServiceProblems({ s }) {
  if (!s.problems) return null;
  return e.jsx(Section, {
    id: "problems",
    className: "section",
    eyebrow: "Problems we fix",
    title: "What " + s.name + " is actually for",
    text: "The situations we are asked to solve, and what changes once they are solved.",
    children: e.jsx("div", {
      className: "problem-grid",
      children: s.problems.map(function (p, i) {
        return e.jsx(
          Reveal,
          {
            delay: i * 50,
            className: "col",
            children: e.jsxs("article", {
              className: "problem-card",
              children: [
                e.jsx("h3", { className: "h3", children: p.title }),
                e.jsx("p", { children: p.text }),
              ],
            }),
          },
          p.title
        );
      }),
    }),
  });
}

export function ServiceUsps({ s }) {
  if (!s.usps) return null;
  return e.jsx(Section, {
    id: "usp",
    className: "section",
    eyebrow: "Why us",
    title: "What makes our " + s.name + " different",
    children: e.jsx("div", {
      className: "usp-grid",
      children: s.usps.map(function (u, i) {
        return e.jsx(
          Reveal,
          {
            delay: i * 60,
            className: "col",
            children: e.jsxs("article", {
              className: "usp-card",
              children: [
                e.jsx("span", { className: "usp-ico", children: e.jsx(Icon, { name: "shield", size: 18 }) }),
                e.jsxs("div", {
                  children: [e.jsx("h3", { className: "h3", children: u.title }), e.jsx("p", { children: u.text })],
                }),
              ],
            }),
          },
          u.title
        );
      }),
    }),
  });
}

export function ServiceDetails({ s }) {
  if (!s.details) return null;
  return e.jsx(e.Fragment, {
    children: s.details.map(function (d, i) {
      return e.jsx(
        "section",
        {
          className: i % 2 === 0 ? "section" : "section alt",
          children: e.jsx("div", {
            className: "container",
            children: e.jsxs(Reveal, {
              className: "detail-block",
              children: [
                e.jsx("span", { className: "eyebrow", children: d.eyebrow }),
                e.jsx("h2", { className: "h2 sm", children: d.title }),
                e.jsx("p", { className: "detail-lead", children: d.text }),
                e.jsx("ul", {
                  className: "detail-points",
                  children: d.points.map(function (p) {
                    return e.jsxs("li", { children: [e.jsx(Icon, { name: "check", size: 16 }), p] }, p);
                  }),
                }),
                i === 0
                  ? e.jsx("div", {
                      className: "detail-cta",
                      children: e.jsx(Consult, { context: s.name + ": " + d.title, children: "Talk to us about this" }),
                    })
                  : e.jsx(Cta, { href: s.path === "/services/crm4u/" ? "/contact/" : "/services/", variant: "line", children: "See how we work" }),
              ],
            }),
          }),
        },
        d.title
      );
    }),
  });
}

#!/usr/bin/env python3
"""Generate services-en-rewrite.json from services-slug-map.json."""

from __future__ import annotations

import json
from collections import Counter
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
slug_map = {
    r["source_key"]: r
    for r in json.loads((ROOT / "database/seeders/data/services-slug-map.json").read_text())
}

LANDING_NICHES = {
    "crm-service-50": ("dental clinics", "appointment booking", "treatment packages", "patient trust", "hygiene & care credentials"),
    "crm-service-51": ("auto service workshops", "service booking", "repair packages", "trust signals for drivers", "parts & warranty clarity"),
    "crm-service-52": ("plumbing services", "emergency call-outs", "service areas", "before/after proof", "quote request flows"),
    "crm-service-53": ("cleaning companies", "recurring plans", "home & office packages", "booking calendars", "trust and insurance cues"),
    "crm-service-54": ("cosmetology clinics", "treatment menus", "consultation booking", "before/after galleries", "clinician profiles"),
    "crm-service-55": ("hospitals & clinics", "department pages", "appointment CTAs", "patient information", "care pathway clarity"),
    "crm-service-56": ("veterinary clinics", "pet owner booking", "service menus", "emergency notices", "vet team profiles"),
    "crm-service-57": ("construction firms", "project galleries", "estimate requests", "capability statements", "site-visit CTAs"),
    "crm-service-58": ("fishing tackle shops", "seasonal collections", "gear guides", "product highlights", "store/online CTA"),
    "crm-service-59": ("home appliance retailers", "category highlights", "delivery promises", "warranty messaging", "promo landings"),
    "crm-service-60": ("home goods stores", "collection stories", "gift & seasonal pushes", "product storytelling", "checkout nudge"),
    "crm-service-61": ("clothing brands", "lookbooks", "size guidance", "drop campaigns", "collection CTAs"),
    "crm-service-62": ("toy stores", "age filters", "gift finders", "safety messaging", "seasonal campaigns"),
    "crm-service-63": ("electronics retailers", "spec comparison", "bundle offers", "support reassurance", "fast-buy paths"),
    "crm-service-64": ("children's clothing stores", "size guides", "seasonal drops", "parent-friendly UX", "collection CTAs"),
    "crm-service-65": ("bedding & linen shops", "material stories", "set builders", "care guides", "comfort-focused CTAs"),
    "crm-service-66": ("beverage retailers", "assortment storytelling", "age-gate patterns where needed", "gift sets", "local delivery cues"),
    "crm-service-67": ("pet stores", "pet type journeys", "subscription hints", "care content", "product highlights"),
    "crm-service-68": ("furniture stores", "room inspiration", "configurators lite", "delivery timelines", "showroom CTAs"),
    "crm-service-69": ("personal care retailers", "routine builders", "ingredient stories", "bundle offers", "trust & safety"),
    "crm-service-70": ("tableware & kitchen stores", "set building", "occasion gifting", "material guides", "catalog CTAs"),
}

TECH = {
    "crm-service-71": ("Laravel", "PHP APIs", "queues & jobs", "Eloquent models", "secure admin areas"),
    "crm-service-72": ("Node.js", "API services", "real-time features", "background workers", "TypeScript-friendly stacks"),
    "crm-service-73": ("Vue.js", "SPA interfaces", "Pinia/Vuex state", "component libraries", "Vite tooling"),
    "crm-service-74": ("React", "component architecture", "hooks patterns", "design systems", "Vite/Next-ready UIs"),
    "crm-service-75": ("Next.js and Nuxt.js", "SSR/SSG", "routing & data fetching", "SEO-friendly pages", "edge-ready deployments"),
    "crm-service-76": ("Tailwind CSS", "utility-first UI", "design tokens", "responsive layouts", "maintainable component styles"),
    "crm-service-77": ("LESS and SCSS", "design systems in CSS", "variables & mixins", "legacy stylesheet modernization", "build pipeline hygiene"),
}

PORTAL = {
    "crm-service-20": ("user management", "profiles, invites, and account lifecycle", "directory sync options", "self-service account updates"),
    "crm-service-21": ("roles and access control", "permission matrices", "admin vs member scopes", "audit-friendly access changes"),
    "crm-service-22": ("content systems inside portals", "structured pages & media", "editorial workflows", "multilingual-ready fields"),
    "crm-service-23": ("service modules", "booking, tickets, or catalogs", "feature flags for phased rollout", "domain-specific widgets"),
    "crm-service-24": ("API integrations", "ERP/CRM/payment connectors", "webhooks & retries", "documented contracts"),
    "crm-service-25": ("information portals", "searchable knowledge bases", "topic hubs", "publish schedules"),
    "crm-service-26": ("corporate portals", "internal news & docs", "employee self-service", "department spaces"),
    "crm-service-27": ("B2B portals", "account pricing", "order history", "partner onboarding"),
    "crm-service-28": ("education portals", "courses & resources", "learner progress", "instructor tools"),
    "crm-service-29": ("service portals", "request intake", "status tracking", "customer notifications"),
}

ECOM_FAQ = {
    "crm-service-35": (
        "Why choose Laravel over ready-made e-commerce CMS platforms?",
        "Ready-made CMS platforms ship quickly for standard catalogs, but custom pricing, B2B rules, marketplace logic, and complex integrations often hit plugin walls. Laravel gives you a maintainable application core: clear domain models, testable checkout flows, and integrations that match how your business actually sells—without fighting theme constraints.",
    ),
    "crm-service-36": (
        "Can you scale an e-commerce store built on Laravel?",
        "Yes. Laravel stores scale with careful architecture: queue-backed order processing, cached catalog reads, horizontal app servers, and database indexing tuned for search and filters. We plan for growth from the first release so seasonal traffic and catalog expansion do not force a rewrite.",
    ),
    "crm-service-37": (
        "Will the e-commerce store be SEO-optimised?",
        "We treat SEO as part of the store architecture: clean URLs, crawlable category trees, structured product data, performance budgets, and editable meta fields. Technical SEO is paired with content templates so merchandising teams can publish without breaking search foundations.",
    ),
    "crm-service-38": (
        "Can you integrate payment systems and delivery providers?",
        "Yes. We connect card gateways, local payment methods, and carriers or locker networks that matter in your markets. Integrations cover checkout, refunds, shipping rates, tracking events, and operational exceptions—designed so finance and warehouse teams stay in sync.",
    ),
    "crm-service-39": (
        "Can you build a mobile app on top of the online store?",
        "When the store exposes a clean API (or headless commerce layer), native or cross-platform apps can reuse catalog, cart, and account logic. We advise when an app adds real value versus a refined mobile web experience first.",
    ),
}

PORTAL_FAQ = {
    "crm-service-30": (
        "How long does web portal development take?",
        "Timelines depend on modules, integrations, and compliance needs. A focused MVP with authentication, core content, and one key workflow often lands in a phased release; larger multi-role portals expand after the first production cut. We scope milestones so stakeholders see working software early.",
    ),
    "crm-service-31": (
        "Can you scale a web portal?",
        "Portals scale when roles, modules, and data access are designed for growth. We use queue workers for heavy jobs, caching for hot reads, and modular features so new departments or partners can be onboarded without destabilising the core.",
    ),
    "crm-service-32": (
        "Can you integrate the portal with other systems?",
        "Yes—CRM, ERP, identity providers, payment tools, and internal APIs. We map data ownership, error handling, and sync direction so the portal becomes a reliable hub rather than a brittle spreadsheet mirror.",
    ),
    "crm-service-33": (
        "Can you create a mobile app for the portal?",
        "If field teams or customers need offline-friendly or push-driven workflows, we can extend the portal via API into a mobile client. Many portals start with a responsive web shell and add apps once usage patterns justify them.",
    ),
    "crm-service-34": (
        "Can you launch the portal in phases?",
        "Phased launches are our default for portals: authenticate and publish core content first, then add service modules, integrations, and role expansions. Each phase ships measurable value without waiting for a perfect big-bang release.",
    ),
}

ROOTS = {
    "crm-service-86": "Digital services for hospitals and clinics that need clearer patient journeys, appointment flows, and department information—without inventing medical claims.",
    "crm-service-78": "A coordinated website, brand system, and launch plan so your European audience meets one coherent digital presence from day one.",
    "crm-service-9": "Custom websites for European companies that need more than a theme: clear information architecture, performant front ends, and CMS workflows your team can own.",
    "crm-service-49": "Conversion-focused landing pages for campaigns, services, and product launches—structured for clarity, speed, and measurable next steps.",
    "crm-service-11": "E-commerce development for brands that need catalogs, checkout, and operations tailored to European markets—not boxed templates that break under real rules.",
    "crm-service-15": "Web portals that bring users, content, and services into one authenticated experience—built for roles, integrations, and phased growth.",
    "crm-service-18": "CMS development so editors ship pages safely: structured content, permissions, and front ends that stay fast as the site grows.",
    "crm-service-79": "Paid social campaigns supported by landing experiences and tracking that make ad spend accountable—creative and conversion working together.",
    "crm-service-80": "Google Shopping readiness: product feeds, landing quality, and storefront structure that help shopping ads convert without fighting your catalog.",
    "crm-service-81": "Technical and content SEO for European sites: crawlable architecture, performance, and editorial patterns that compound organic growth.",
    "crm-service-82": "Brand systems for digital products and sites—visual identity, messaging, and UI foundations your website and campaigns can actually use.",
    "crm-service-83": "Content marketing systems: topic maps, templates, and publishing workflows that keep European audiences informed without burning the team out.",
    "crm-service-84": "Promotion support on Prom.ua for brands that still sell on the CIS marketplace while building European channels—listings, structure, and campaign hygiene.",
    "crm-service-85": "App Store Optimisation so your listing metadata, creatives, and store presence match how people actually search and evaluate apps.",
}

ROOT_ANGLE = {
    "crm-service-86": "healthcare digital presence, booking UX, department structure, accessibility, and content governance for clinical teams",
    "crm-service-78": "brand + site + launch operations as one delivery, not disconnected freelancers",
    "crm-service-9": "corporate sites, product marketing sites, and long-lived content platforms",
    "crm-service-49": "campaign landings with strong CTA hierarchy and editable content blocks",
    "crm-service-11": "Laravel and modern stacks for B2C, B2B, and marketplace patterns",
    "crm-service-15": "B2B, corporate, education, and service portals",
    "crm-service-18": "WordPress and custom CMS setups matched to editorial reality",
    "crm-service-79": "Meta/LinkedIn campaign support with landing and measurement hygiene",
    "crm-service-80": "feed quality, product pages, and shopping-friendly site architecture",
    "crm-service-81": "technical SEO + content systems, not keyword spam",
    "crm-service-82": "branding tied to digital delivery, not slide decks alone",
    "crm-service-83": "editorial calendars, SEO-aligned content, measurable distribution",
    "crm-service-84": "marketplace listing quality and promotion ops for Prom.ua alongside EU expansion",
    "crm-service-85": "ASO research, creatives, and iteration loops—no fake rankings promised",
}

WEBSITE_CHILDREN = {
    "crm-service-10": ("corporate website development", "multi-section company narratives, services, and trust pages for established organisations"),
    "crm-service-17": ("company website development", "clear company story, offers, and contact paths for growing businesses"),
    "crm-service-44": ("corporate website", "brand-led corporate presence with navigation that scales as departments publish"),
    "crm-service-45": ("website landing page", "focused single-offer pages that sit alongside your main site"),
    "crm-service-46": ("e-commerce stores", "storefronts nested in a broader website programme when commerce is one channel among many"),
    "crm-service-47": ("web applications", "authenticated tools and product UIs beyond brochure pages"),
    "crm-service-48": ("portals and online services", "service hubs, dashboards, and customer self-service experiences"),
}

ECOM_CHILDREN = {
    "crm-service-12": ("Laravel online store", "catalog, cart, checkout, and admin on a Laravel foundation"),
    "crm-service-13": ("headless e-commerce", "API-first commerce with a front end chosen for your UX goals"),
    "crm-service-14": ("marketplace development", "multi-vendor catalogs, commissions, and seller tooling"),
    "crm-service-16": ("B2B online store", "account pricing, quote flows, and company-level purchasing"),
    "crm-service-40": ("fashion store on Laravel", "variants, lookbooks, and seasonal merchandising for apparel"),
    "crm-service-41": ("electronics store development", "specs, comparisons, and support-heavy product pages"),
    "crm-service-42": ("specialty goods store on Laravel", "complex attributes and guided buying for niche catalogs"),
    "crm-service-43": ("marketplace on Laravel", "Laravel-built marketplace cores with seller and buyer spaces"),
}


def meta_title(title: str) -> str:
    return f"{title} | MEOWMATRIX"[:60]


def meta_desc(lead: str) -> str:
    s = lead.replace("\n", " ").strip()
    if len(s) > 155:
        s = s[:152].rsplit(" ", 1)[0] + "…"
    return s


def steps(*pairs):
    return [{"title": a, "body": b} for a, b in pairs]


def pack(title, slug, lead, content, benefits, features, process, audience):
    return {
        "title": title,
        "slug": slug,
        "lead": lead,
        "description": f"<p>{lead}</p>",
        "content": content,
        "benefits": benefits,
        "features": features,
        "process_steps": process,
        "target_audience": audience,
        "meta_title": meta_title(title),
        "meta_description": meta_desc(lead),
        "cta_title": "Talk through your brief",
        "cta_subtitle": "Share goals and constraints—we will reply with a practical next step.",
    }


def main() -> None:
    out: dict = {}
    for sk, row in slug_map.items():
        title, slug = row["title"], row["new_slug"]
        if sk in ROOTS:
            lead = ROOTS[sk]
            angle = ROOT_ANGLE[sk]
            content = f"""<h2>What we deliver</h2>
<p>{lead}</p>
<p>MEOWMATRIX focuses on {angle}. Work is scoped around outcomes your team can operate: editable content, measurable journeys, and engineering that does not collapse under the first change request.</p>
<h2>How engagement usually runs</h2>
<p>We start with discovery—audience, markets, constraints, and success metrics—then design and build in reviewable slices. European context matters: languages, payments, delivery expectations, and accessibility baselines are part of the conversation, not an afterthought.</p>
<p>Pricing is project-specific; we do not publish package rates here. Reach us at <a href="mailto:office@honbadger.com">office@honbadger.com</a> or through the feedback form on this site.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                ["Outcome-led scoping", "European market awareness", "Editable systems after launch", "Clear engineering handover"],
                ["Discovery & IA", "Design & front-end", "Back-end & integrations as needed", "Launch support"],
                steps(
                    ("Discover", "Goals, audience, constraints, and success metrics."),
                    ("Design", "Structure, UX, and content model."),
                    ("Build", "Iterative delivery with demos."),
                    ("Launch", "Go-live checklist, training, and early support."),
                ),
                "European teams evaluating a serious partner for this service line.",
            )
        elif sk in LANDING_NICHES:
            niche, booking, packages, trust, extra = LANDING_NICHES[sk]
            lead = f"Landing pages for {niche} that turn interest into {booking}—clear offers, fast load, and proof that builds confidence before the call."
            content = f"""<h2>Built for {niche}</h2>
<p>Campaign traffic wastes budget when the page is vague. We design landings around one primary action—usually {booking}—with sections that answer objections early: what you offer, who it is for, how it works, and why visitors should trust you.</p>
<p>Copy and layout highlight {packages} without burying the CTA. Visual hierarchy keeps mobile users oriented, and forms ask only for what sales or reception actually need.</p>
<h2>Trust and clarity</h2>
<p>We weave in {trust} and {extra} so the page feels specific to your trade, not a generic template with swapped headlines. Analytics-friendly event hooks help you see which blocks support conversions.</p>
<p>Editors can update offers and seasonal messages later without breaking the structure that makes the page convert.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                [
                    f"Offer-first structure tailored to {niche}",
                    f"Primary CTA centred on {booking}",
                    "Mobile-first speed and readable sections",
                    "Editable blocks for campaigns without redesigns",
                ],
                [
                    f"Hero and proof sections for {niche}",
                    f"Blocks for {packages}",
                    "Form UX tuned for lead quality",
                    "Tracking-ready CTA and form events",
                ],
                steps(
                    ("Offer & audience", "Clarify the campaign promise, geography, and who should convert."),
                    ("Structure & copy", "Wireframe sections around objections and the primary CTA."),
                    ("Design & build", "Ship a fast page with editable content and form handling."),
                    ("Launch & iterate", "Connect analytics, review first leads, refine messaging."),
                ),
                f"Owners and marketers of {niche} running paid or organic campaigns.",
            )
        elif sk in TECH:
            name, a, b, c, d = TECH[sk]
            lead = f"{name} development for European product and marketing teams that need maintainable code, clear delivery, and interfaces users actually finish using."
            content = f"""<h2>{name} that fits the product</h2>
<p>We use {name} when it matches your roadmap: {a}, {b}, and delivery practices that keep releases boring in the best way. The goal is software your team can extend—not a demo that stalls after launch.</p>
<p>Engagements cover discovery, architecture choices, implementation, and handover documentation so internal developers or partners can continue confidently.</p>
<h2>Quality in the details</h2>
<p>Expect attention to {c} and {d}, plus performance and accessibility baselines appropriate for public European audiences. We integrate with your design system or help establish one when UI work is in scope.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                [f"Pragmatic {name} architecture", "Readable code and handover docs", "Performance-aware front ends", "Integration-ready APIs where needed"],
                [a, b, c, d],
                steps(
                    ("Scope & stack fit", f"Confirm {name} is the right tool and map constraints."),
                    ("Architecture", "Define modules, data flow, and environments."),
                    ("Build", "Iterate in vertical slices with reviewable demos."),
                    ("Handover", "Document, train, and support the first production window."),
                ),
                f"Product owners and CTOs choosing {name} for web products or marketing platforms.",
            )
        elif sk in PORTAL:
            name, focus, f2, f3 = PORTAL[sk]
            lead = f"{name[0].upper() + name[1:]} for web portals—so the right people see the right tools, content, and workflows without turning the product into a maze."
            content = f"""<h2>{name.title()}</h2>
<p>Portals succeed when {focus}. We design this module as part of a coherent portal: consistent navigation, clear empty states, and admin tools that operations teams can run day to day.</p>
<p>Implementation covers {f2} and {f3}, with audit trails where access or content changes matter. Integrations hook into identity or business systems when required.</p>
<p>We prefer phased delivery: ship the module that unblocks users first, then deepen automation.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                ["Role-aware UX", "Admin tools operators can use", "Integration-ready contracts", "Phased rollout friendly"],
                [focus, f2, f3, "Reporting hooks where useful"],
                steps(
                    ("Map roles", "List who needs what, and which data is sensitive."),
                    ("Design flows", "Prototype the critical path before heavy build."),
                    ("Implement", "Build module + admin with tests on critical paths."),
                    ("Pilot", "Roll out to a user cohort, then expand."),
                ),
                f"Organisations building portals that need solid {name}.",
            )
        elif sk in ECOM_FAQ:
            q, a = ECOM_FAQ[sk]
            lead = f"{title} — {a.split('.')[0]}."
            content = f"""<h2>{q}</h2>
<p>{a}</p>
<p>We answer this with architecture and delivery practice, not slogans. Discovery clarifies constraints—markets, peak load, compliance, and who operates the system after launch—so recommendations stay grounded.</p>
<p>If you are comparing approaches, we can outline trade-offs and a phased plan. For a scoped conversation, email <a href="mailto:office@honbadger.com">office@honbadger.com</a> or use the site form.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                ["Direct answer grounded in delivery practice", "Trade-offs made explicit", "Phased options when useful", "No invented pricing"],
                ["Architecture guidance", "Integration considerations", "SEO/performance where relevant", "Handover mindset"],
                steps(
                    ("Clarify goals", "What success looks like in the first 90 days."),
                    ("Assess constraints", "Stack, markets, peak traffic, operators."),
                    ("Recommend path", "MVP vs phased vs rebuild-in-place."),
                    ("Delivery plan", "Milestones and ownership after launch."),
                ),
                "Founders and e-commerce leads evaluating Laravel commerce.",
            )
        elif sk in PORTAL_FAQ:
            q, a = PORTAL_FAQ[sk]
            lead = f"{title} — {a.split('.')[0]}."
            content = f"""<h2>{q}</h2>
<p>{a}</p>
<p>We answer this with architecture and delivery practice, not slogans. Discovery clarifies constraints—markets, peak load, compliance, and who operates the system after launch—so recommendations stay grounded.</p>
<p>If you are comparing approaches, we can outline trade-offs and a phased plan. For a scoped conversation, email <a href="mailto:office@honbadger.com">office@honbadger.com</a> or use the site form.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                ["Direct answer grounded in delivery practice", "Trade-offs made explicit", "Phased options when useful", "No invented pricing"],
                ["Architecture guidance", "Integration considerations", "SEO/performance where relevant", "Handover mindset"],
                steps(
                    ("Clarify goals", "What success looks like in the first 90 days."),
                    ("Assess constraints", "Stack, markets, peak traffic, operators."),
                    ("Recommend path", "MVP vs phased vs rebuild-in-place."),
                    ("Delivery plan", "Milestones and ownership after launch."),
                ),
                "Stakeholders planning portal delivery and growth.",
            )
        elif sk in WEBSITE_CHILDREN:
            name, angle = WEBSITE_CHILDREN[sk]
            lead = (
                f"{name[0].upper() + name[1:]} for European organisations that need clarity, speed, "
                f"and a content model their team can maintain—centred on {angle.split(',')[0]}."
            )
            content = f"""<h2>{title}</h2>
<p>We build {name} with {angle}. Navigation, messaging, and CTAs are designed so visitors understand what you do and how to start a conversation—without clutter.</p>
<p>Technical choices favour long-term ownership: sensible CMS fields, performance budgets, and components that stay consistent as pages multiply.</p>
<p>Share your context via the site form or <a href="mailto:office@honbadger.com">office@honbadger.com</a>—we reply with a practical next step, not a generic brochure.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                ["Clear information architecture", "Maintainable CMS model", "Performance-aware front end", "Conversion paths that match sales"],
                ["Structured page types", "Responsive UI", "SEO foundations", "Form / contact integration"],
                steps(
                    ("Brief", "Audience, offers, languages, must-have pages."),
                    ("IA & design", "Map structure and key templates."),
                    ("Build", "Implement and connect CMS."),
                    ("Launch", "QA, redirects if needed, handover."),
                ),
                f"Companies needing {name}.",
            )
        elif sk in ECOM_CHILDREN:
            name, angle = ECOM_CHILDREN[sk]
            lead = (
                f"{name[0].upper() + name[1:]} shaped around how you sell—{angle.split(',')[0]}, "
                "with checkout and operations that match European buyer expectations."
            )
            content = f"""<h2>{title}</h2>
<p>This service covers {angle}. We model products, pricing, and fulfilment to match your markets, including European payment and delivery patterns when in scope.</p>
<p>Admin tools are designed for merchandisers and ops: stock visibility, order states, and content updates without developer tickets for every change.</p>
<p>No public price list—scope drives estimate. Contact <a href="mailto:office@honbadger.com">office@honbadger.com</a> or use the form.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                ["Commerce logic that matches operations", "Checkout UX for European buyers", "Admin tools for merchandising", "Integration-ready payments & shipping"],
                ["Catalog & variants", "Cart & checkout", "Order management", "SEO-friendly product pages"],
                steps(
                    ("Commerce discovery", "Catalog, channels, payments, delivery."),
                    ("UX & architecture", "Flows and data model."),
                    ("Build & integrate", "Storefront + ops tools."),
                    ("Launch", "Feed/SEO checks, training, hypercare."),
                ),
                f"Retail and D2C teams needing {name}.",
            )
        elif sk == "crm-service-19":
            lead = "WordPress websites built with structure and restraint—fast editorial workflows without the fragility of unmanaged plugin stacks."
            content = """<h2>WordPress website development</h2>
<p>WordPress when editorial speed and plugin ecosystem fit—hardened and structured, not plugin soup.</p>
<p>We configure themes or block patterns intentionally, lock down what editors should not break, and keep performance and security in the baseline. When WordPress is the wrong tool, we say so and propose alternatives.</p>"""
            out[sk] = pack(
                title,
                slug,
                lead,
                content,
                ["Editorial speed with guardrails", "Hardened baseline", "Clear content model", "Honest stack advice"],
                ["Custom blocks / templates", "Role-aware editing", "SEO fields", "Backup & update discipline"],
                steps(
                    ("Fit check", "Confirm WordPress is appropriate."),
                    ("Content model", "Define types and permissions."),
                    ("Build", "Theme/blocks + integrations."),
                    ("Handover", "Editor training and update plan."),
                ),
                "Teams that want WordPress done carefully.",
            )
        else:
            raise SystemExit(f"missing generator for {sk}")

    leads = [v["lead"] for v in out.values()]
    dups = [lead for lead, n in Counter(leads).items() if n > 1]
    if dups:
        for d in dups:
            keys = [k for k, v in out.items() if v["lead"] == d]
            print("DUP", keys, d[:100])
        raise SystemExit(1)

    assert len(out) == 78
    avg = sum(len(v["content"]) for v in out.values()) / 78
    path = ROOT / "database/seeders/data/services-en-rewrite.json"
    path.write_text(json.dumps(out, indent=2, ensure_ascii=False) + "\n")
    print(f"OK rewritten={len(out)} avg_content_chars={int(avg)} -> {path}")


if __name__ == "__main__":
    main()

import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import ServicesPageView from '../views/ServicesPageView.vue'
import HowWeWorkView from '../views/HowWeWorkView.vue'
import BriefView from '../views/BriefView.vue'
import PrivacyPolicyView from '../views/PrivacyPolicyView.vue'
import TermsOfServiceView from '../views/TermsOfServiceView.vue'
import CookiePolicyView from '../views/CookiePolicyView.vue'
import ServiceCanonicalView from '../views/ServiceCanonicalView.vue'
import { serviceCanonicalPages } from '../data/serviceCanonicalPages'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: HomeView,
    meta: {
      title: 'Web Development Agency in Europe | Meowmatrix EU',
      description:
        'Meowmatrix EU is a European web and product studio building e-commerce websites, web platforms, and scalable applications with Laravel, Vue, React, Next.js, and Nuxt.',
      keywords:
        'web development agency europe, ecommerce development, laravel development, vue js development, next js agency, nuxt development, custom web platform',
      canonical: '/',
    },
  },
  {
    path: '/services',
    name: 'Services',
    component: ServicesPageView,
    meta: {
      title: 'Web Development Services | E-commerce, Platforms, Laravel + Vue',
      description:
        'Explore Meowmatrix EU services: custom e-commerce development, web platforms, UI/UX, full-stack development, technical SEO, and ongoing support.',
      keywords:
        'web development services, ecommerce development services, laravel vue agency, custom web app development, technical seo services',
      canonical: '/services',
    },
  },
  ...serviceCanonicalPages.map((page) => ({
    path: `/services/${page.slug}`,
    name: `ServiceCanonical-${page.slug}`,
    component: ServiceCanonicalView,
    props: () => ({ slug: page.slug }),
    meta: page.meta,
  })),
  {
    path: '/how-we-work',
    name: 'HowWeWork',
    component: HowWeWorkView,
    meta: {
      title: 'How We Work | Discovery, Scope, Delivery',
      description:
        'See how Meowmatrix EU plans, designs, and develops digital products: discovery, architecture, implementation, QA, launch, and growth support.',
      keywords:
        'web development process, product discovery, technical specification, project estimation, agile web development',
      canonical: '/how-we-work',
    },
  },
  {
    path: '/brief',
    name: 'Brief',
    component: BriefView,
    meta: {
      title: 'Project Brief Form | Technical Specification Intake',
      description:
        'Fill out the Meowmatrix EU project brief to start your technical specification, analysis, and delivery plan for your web product.',
      keywords:
        'project brief form, technical specification brief, website project questionnaire, software requirements gathering',
      canonical: '/brief',
    },
  },
  {
    path: '/privacy-policy',
    name: 'PrivacyPolicy',
    component: PrivacyPolicyView,
    meta: {
      title: 'Privacy Policy | Meowmatrix EU',
      description:
        'Read how Meowmatrix EU collects, uses, and protects personal data in accordance with GDPR principles.',
      keywords: 'privacy policy, gdpr, data protection',
      canonical: '/privacy-policy',
    },
  },
  {
    path: '/terms-of-service',
    name: 'TermsOfService',
    component: TermsOfServiceView,
    meta: {
      title: 'Terms of Service | Meowmatrix EU',
      description:
        'Website terms of service for using Meowmatrix EU web resources and communication channels.',
      keywords: 'terms of service, website terms',
      canonical: '/terms-of-service',
    },
  },
  {
    path: '/cookie-policy',
    name: 'CookiePolicy',
    component: CookiePolicyView,
    meta: {
      title: 'Cookie Policy | Meowmatrix EU',
      description:
        'Learn how Meowmatrix EU uses cookies and how you can manage cookie preferences.',
      keywords: 'cookie policy, website cookies',
      canonical: '/cookie-policy',
    },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, _from, savedPosition) {
    if (savedPosition) return savedPosition
    if (to.hash) return { el: to.hash, behavior: 'smooth' }
    return { top: 0 }
  },
})

const SITE_URL = 'https://meowmatrix.eu'
const DEFAULT_TITLE = 'Meowmatrix EU — European web & product studio'
const DEFAULT_DESCRIPTION =
  'European web and product studio focused on e-commerce, web platforms, and conversion-driven digital experiences.'

function setOrCreateMeta(name, content, attr = 'name') {
  let el = document.head.querySelector(`meta[${attr}="${name}"]`)
  if (!el) {
    el = document.createElement('meta')
    el.setAttribute(attr, name)
    document.head.appendChild(el)
  }
  el.setAttribute('content', content)
}

function setCanonical(pathname) {
  let el = document.head.querySelector('link[rel="canonical"]')
  if (!el) {
    el = document.createElement('link')
    el.setAttribute('rel', 'canonical')
    document.head.appendChild(el)
  }
  el.setAttribute('href', `${SITE_URL}${pathname}`)
}

router.afterEach((to) => {
  const title = to.meta?.title || DEFAULT_TITLE
  const description = to.meta?.description || DEFAULT_DESCRIPTION
  const keywords = to.meta?.keywords || ''
  const canonical = to.meta?.canonical || to.path

  document.title = title
  setOrCreateMeta('description', description)
  setOrCreateMeta('keywords', keywords)
  setOrCreateMeta('robots', 'index, follow, max-image-preview:large')

  setOrCreateMeta('og:type', 'website', 'property')
  setOrCreateMeta('og:site_name', 'Meowmatrix EU', 'property')
  setOrCreateMeta('og:title', title, 'property')
  setOrCreateMeta('og:description', description, 'property')
  setOrCreateMeta('og:url', `${SITE_URL}${to.fullPath}`, 'property')
  setOrCreateMeta('og:image', `${SITE_URL}/og-image.svg`, 'property')

  setOrCreateMeta('twitter:card', 'summary_large_image')
  setOrCreateMeta('twitter:title', title)
  setOrCreateMeta('twitter:description', description)
  setOrCreateMeta('twitter:image', `${SITE_URL}/og-image.svg`)

  setCanonical(canonical)
})

export default router

<script setup>
import { computed } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { getServiceCanonicalBySlug } from '../data/serviceCanonicalPages'

const props = defineProps({
  slug: { type: String, default: '' },
})

const route = useRoute()
const servicePage = computed(() => {
  const routeSlug = typeof route.params.slug === 'string' ? route.params.slug : ''
  return getServiceCanonicalBySlug(props.slug || routeSlug)
})
</script>

<template>
  <main class="py-10 sm:py-14">
    <div v-if="servicePage" class="container-page">
      <section class="rounded-3xl bg-white ">
        <p class="section-eyebrow text-slate-500">Canonical service page</p>
        <h1 class="mt-3 font-display text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
          {{ servicePage.title }}
        </h1>
        <p class="mt-6 max-w-4xl text-lg leading-relaxed text-slate-700">
          {{ servicePage.hero }}
        </p>
        <p class="mt-4 max-w-3xl text-slate-600">
          {{ servicePage.summary }}
        </p>
        <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
          <article
            v-for="point in servicePage.valuePoints"
            :key="point"
            class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-medium text-slate-700"
          >
            {{ point }}
          </article>
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
          <RouterLink to="/brief" class="btn-primary">Start project brief</RouterLink>
          <RouterLink to="/services" class="btn-ghost">Back to services</RouterLink>
        </div>
      </section>

      <div class="mt-10 grid gap-10 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-12">
        <section class="space-y-10">
          <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
            <h2 class="font-display text-2xl font-bold text-slate-900">What is included</h2>
            <ul class="mt-5 space-y-3 text-slate-700">
              <li
                v-for="item in servicePage.deliverables"
                :key="item"
                class="flex gap-3"
              >
                <span class="mt-1 inline-block h-2 w-2 rounded-full bg-violet-500" />
                <span>{{ item }}</span>
              </li>
            </ul>
          </article>

          <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
            <h2 class="font-display text-2xl font-bold text-slate-900">How we deliver</h2>
            <div class="mt-6 space-y-4">
              <div
                v-for="(step, idx) in servicePage.process"
                :key="step.step"
                class="rounded-xl border border-slate-200 bg-slate-50 p-4"
              >
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                  Step {{ idx + 1 }}
                </p>
                <h3 class="mt-1 font-display text-lg font-bold text-slate-900">{{ step.step }}</h3>
                <p class="mt-1 text-slate-700">{{ step.text }}</p>
              </div>
            </div>
          </article>

          <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
            <h2 class="font-display text-2xl font-bold text-slate-900">FAQ</h2>
            <div class="mt-5 space-y-4">
              <details
                v-for="item in servicePage.faq"
                :key="item.q"
                class="rounded-xl border border-slate-200 bg-slate-50 p-4"
              >
                <summary class="cursor-pointer font-semibold text-slate-900">
                  {{ item.q }}
                </summary>
                <p class="mt-3 text-slate-700">{{ item.a }}</p>
              </details>
            </div>
          </article>
        </section>

        <aside class="space-y-6 lg:sticky lg:top-24 lg:self-start">
          <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-bold text-slate-900">Tech stack</h2>
            <div class="mt-4 flex flex-wrap gap-2">
              <span
                v-for="tech in servicePage.stack"
                :key="tech"
                class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700"
              >
                {{ tech }}
              </span>
            </div>
          </section>

          <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-bold text-slate-900">Semantic intent map</h2>
            <p class="mt-2 text-sm text-slate-600">
              Query clusters used for this canonical page.
            </p>
            <div class="mt-5 space-y-4">
              <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Commercial</p>
                <ul class="mt-2 space-y-1 text-sm text-slate-700">
                  <li v-for="q in servicePage.semantic.transactional" :key="q">- {{ q }}</li>
                </ul>
              </div>
              <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Informational</p>
                <ul class="mt-2 space-y-1 text-sm text-slate-700">
                  <li v-for="q in servicePage.semantic.informational" :key="q">- {{ q }}</li>
                </ul>
              </div>
              <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Supporting</p>
                <ul class="mt-2 space-y-1 text-sm text-slate-700">
                  <li v-for="q in servicePage.semantic.supporting" :key="q">- {{ q }}</li>
                </ul>
              </div>
            </div>
          </section>

          <section class="rounded-2xl border border-slate-900 bg-slate-900 p-6 text-slate-100 shadow-sm">
            <h3 class="font-display text-xl font-bold">Ready to discuss scope?</h3>
            <p class="mt-2 text-sm text-slate-300">
              Share your goals and constraints - we will prepare scope, timeline, and delivery approach.
            </p>
            <RouterLink to="/brief" class="btn-primary mt-5">Fill project brief</RouterLink>
          </section>
        </aside>
      </div>
    </div>

    <div v-else class="container-page">
      <section class="rounded-2xl border border-slate-200 bg-white p-8 text-center">
        <h1 class="font-display text-3xl font-bold text-slate-900">Service page not found</h1>
        <p class="mt-3 text-slate-600">This canonical service page does not exist.</p>
        <RouterLink to="/services" class="btn-primary mt-6">Go to services</RouterLink>
      </section>
    </div>
  </main>
</template>

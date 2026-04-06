<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
  <footer class="border-t border-slate-200 pt-10 text-sm text-slate-500">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <p>© {{ new Date().getFullYear() }} Meowmatrix Digital Studio. Crafted in Europe.</p>
      <div class="flex gap-4">
        <a href="#" class="hover:text-slate-700">Behance</a>
        <a href="#" class="hover:text-slate-700">Dribbble</a>
        <a href="#" class="hover:text-slate-700">LinkedIn</a>
      </div>
    </div>
    <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-xs text-slate-500">
      <RouterLink to="/privacy-policy" class="hover:text-slate-700">Privacy Policy</RouterLink>
      <RouterLink to="/terms-of-service" class="hover:text-slate-700">Terms of Service</RouterLink>
      <RouterLink to="/cookie-policy" class="hover:text-slate-700">Cookie Policy</RouterLink>
    </div>
  </footer>
</template>

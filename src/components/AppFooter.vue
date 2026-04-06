<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
  <footer class="border-t border-slate-200 pt-10 text-sm text-slate-500">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <p>© {{ new Date().getFullYear() }} Meowmatrix Digital Architecture. Crafted in Ukraine for Europe.</p>
      <div class="flex gap-4">
        <a href="https://www.instagram.com/meowmatrix.digital/" target="_blank" class="hover:text-slate-700">Instagram</a>
        <a href="https://t.me/meowmatrix_manager" target="_blank" class="hover:text-slate-700">Telegram</a>
        <a href="https://meowmatrix.com.ua" target="_blank" class="hover:text-slate-700">MEOWMATRIX UA</a>
      </div>
    </div>
    <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-xs text-slate-500">
      <RouterLink to="/privacy-policy" class="hover:text-slate-700">Privacy Policy</RouterLink>
      <RouterLink to="/terms-of-service" class="hover:text-slate-700">Terms of Service</RouterLink>
      <RouterLink to="/cookie-policy" class="hover:text-slate-700">Cookie Policy</RouterLink>
    </div>
    <div class="bg-black text-white text-center py-2 mt-6">
      <p>MEOWMATRIX is a registered trademark of Meowmatrix Digital Architecture. All rights reserved. <a href="https://meowmatrix.digital" class="hover:text-slate-700 block text-center mt-4 text-xl uppercase tracking-wide">Created by Meowmatrix.digital</a></p>
    </div>
  </footer>
</template>

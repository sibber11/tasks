<script setup lang="ts">
import { inject, Ref } from 'vue'
import LogoIcon from '@/assets/LogoIcon.vue'
import SidebarItem from './components/SidebarItem.vue'
import { items } from '@/configs/sidebar'

const isMobile = inject<Ref<boolean>>('isMobile');
const isSidebarOpen = inject<Ref<boolean>>('isSidebarOpen');
const isSidebarCollapsed = inject<Ref<boolean>>('isSidebarCollapsed');

const emit = defineEmits<{
  (e: 'close'): void
}>()
</script>

<template>
  <div
    class="fixed inset-y-0 left-0 z-40 w-[290px] transform transition-transform duration-200 ease-in-out bg-white border-r gray-border md:flex md:flex-col"
    id="sidebar" :class="[
      ((isMobile && isSidebarOpen) || (!isMobile && !isSidebarCollapsed) ? 'translate-x-0' : '-translate-x-full'),
    ]" >
    <div class="flex items-center gap-2 px-4 py-7">
      <LogoIcon />
      <div class="text-2xl font-bold">TailAdmin</div>
    </div>
    <div class="flex-1 overflow-y-auto py-2 no-scrollbar">
      <nav class="px-3 space-y-1 gray-text">
        <template v-for="(item, idx) in items" :key="idx">
          <SidebarItem :item="item" />
        </template>
      </nav>
    </div>
  </div>

  <!-- Mobile overlay backdrop -->
  <div v-if="isMobile && isSidebarOpen" class="fixed inset-0 z-30 bg-black/40 backdrop-blur-[1px] md:hidden"
    role="dialog" aria-modal="true" @click="emit('close')" />
</template>

<style scoped>
.backdrop-blur\[1px\] {
  backdrop-filter: blur(1px);
}
</style>

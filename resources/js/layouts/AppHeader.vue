<script setup lang="ts">
import { computed, inject, Ref, ref, watch } from 'vue'
import { Icon } from "@iconify/vue";
import { usePage } from '@inertiajs/vue3';
import { AppPageProps } from '@/types';
import avatar from '@/assets/avatar.png';

const isMobile = inject<Ref<boolean>>('isMobile');
const isSidebarOpen = inject<Ref<boolean>>('isSidebarOpen');
const isSidebarCollapsed = inject<Ref<boolean>>('isSidebarCollapsed');


// Auth/user from Inertia page props with fallbacks
// Avoid constraining PageProps generics; cast to unknown to read optional auth safely
const pageAny = usePage<AppPageProps>();
const userName = computed(() => pageAny.props.auth?.user?.name || 'User')

const emit = defineEmits<{
  (e: 'toggleSidebar'): void
}>()

const searchQuery = ref('')

</script>

<template>
  <header
    class="sticky top-0 z-20 border-b border-gray-200 bg-white/80 backdrop-blur supports-[backdrop-filter]:bg-white/60">
    <div class="h-19 flex items-center gap-3 px-4">
      <!-- Left: toggle + search -->
      <div class="flex items-center gap-5 min-w-0 flex-1">
        <button type="button"
          class="inline-flex size-11 items-center justify-center rounded-md border border-gray-200 hover:bg-gray-100"
          :aria-expanded="isMobile ? isSidebarOpen : !isSidebarCollapsed" aria-controls="sidebar"
          @click="emit('toggleSidebar')">
          <Icon icon="ri:menu-2-line" class="size-6" />
          <span class="sr-only">Toggle sidebar</span>
        </button>

        <div class="relative max-w-md w-full">
          <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
            <Icon icon="lucide:search" class="h-5 w-5" />
          </span>
          <input v-model="searchQuery" type="search" placeholder="Search or type command..."
            class="h-11 w-full rounded-lg border bg-[#F9FAFB] border-[#E4E7EC] pl-9 pr-3 text-sm placeholder:text-gray-400 placeholder:text-sm" />
        </div>
      </div>

      <button type="button" class="size-11 border border-[#E4E7EC] flex items-center justify-center rounded-full hover:bg-gray-100">
        <Icon icon="stash:moon-light" class="size-7" />
      </button>
      <button type="button" class="size-11 border border-[#E4E7EC] flex items-center justify-center rounded-full hover:bg-gray-100 relative">
        <Icon icon="ep:bell" class="size-5" />
        <div class="absolute top-0 right-1 bg-red-600 rounded-full size-2">
        </div>
      </button>

      <!-- Right: profile button -->
      <button type="button" class="flex items-center gap-3 px-2 py-1 rounded-md hover:bg-gray-100">
        <div class="size-11 rounded-full bg-gray-200 overflow-hidden flex items-center justify-center">
          <img :src="avatar" alt="Avatar" class="h-full w-full object-cover" />
        </div>
        <span class="text-sm font-medium hidden sm:inline">{{ userName || 'User' }}</span>
        <Icon icon="mdi:chevron-down" class="size-5 hidden sm:inline" />
      </button>
    </div>
  </header>
</template>

<style scoped></style>

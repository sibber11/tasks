<script setup lang="ts">
import { computed, inject, Ref, ref } from 'vue';
import { Icon } from '@iconify/vue';
import { router, usePage } from '@inertiajs/vue3';
import { AppPageProps } from '@/types';
import avatar from '@/assets/avatar.png';
import { logout } from '@/routes';
import LogoIcon from '@/assets/LogoIcon.vue';

const isMobile = inject<Ref<boolean>>('isMobile');
const isSidebarOpen = inject<Ref<boolean>>('isSidebarOpen');
const isSidebarCollapsed = inject<Ref<boolean>>('isSidebarCollapsed');

// Auth/user from Inertia page props with fallbacks
// Avoid constraining PageProps generics; cast to unknown to read optional auth safely
const pageAny = usePage<AppPageProps>();
const userName = computed(() => pageAny.props.auth?.user?.name || 'User');

const emit = defineEmits<{
  (e: 'toggleSidebar'): void;
}>();

const searchQuery = ref('');

function logoutHandler(){
  router.post(logout.url())
}
</script>

<template>
  <header class="sticky top-0 z-20 border-b gray-border bg-white/80 backdrop-blur supports-[backdrop-filter]:bg-white/60">
    <div class="flex h-19 items-center gap-3 px-4 shadow-sm">
      <div class="flex flex-1 md:hidden justify-between items-center">
        <button
          type="button"
          class="inline-flex size-11 items-center justify-center"
          :aria-expanded="isMobile ? isSidebarOpen : !isSidebarCollapsed"
          aria-controls="sidebar"
          @click="emit('toggleSidebar')"
        >
          <Icon icon="ri:menu-2-line" class="size-7" />
          <span class="sr-only">Toggle sidebar</span>
        </button>
        <div class="flex items-center gap-2 px-4 py-7">
          <LogoIcon />
          <div class="text-2xl font-bold">TailAdmin</div>
        </div>
        <button
          type="button"
          class="inline-flex size-11 items-center justify-center"
          :aria-expanded="isMobile ? isSidebarOpen : !isSidebarCollapsed"
          aria-controls="sidebar"
          @click="emit('toggleSidebar')"
        >
          <Icon icon="mdi:dots-horizontal" class="size-7" />
          <span class="sr-only">Toggle Manu</span>
        </button>

      </div>
      <!-- Left: toggle + search -->
      <div class="hidden md:flex min-w-0 flex-1 items-center gap-5">
        <button
          type="button"
          class="inline-flex size-11 items-center justify-center rounded-lg border gray-border hover:bg-gray-100"
          :aria-expanded="isMobile ? isSidebarOpen : !isSidebarCollapsed"
          aria-controls="sidebar"
          @click="emit('toggleSidebar')"
        >
          <Icon icon="ri:menu-2-line" class="size-5" />
          <span class="sr-only">Toggle sidebar</span>
        </button>

        <div class="relative w-full max-w-md">
          <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
            <Icon icon="lucide:search" class="h-5 w-5" />
          </span>
          <input
            v-model="searchQuery"
            type="search"
            placeholder="Search or type command..."
            class="h-11 w-full rounded-lg border gray-border bg-[#F9FAFB] pr-3 pl-9 text-sm placeholder:text-sm placeholder:text-gray-400"
          />
        </div>
      </div>

      <div class="hidden md:block">
        <button type="button" class="flex size-11 items-center justify-center rounded-full border gray-border hover:bg-gray-100">
          <Icon icon="stash:moon-light" class="size-7" />
        </button>
        <button type="button" class="relative flex size-11 items-center justify-center rounded-full border gray-border hover:bg-gray-100">
          <Icon icon="ep:bell" class="size-5" />
          <span class="absolute top-0 right-1 size-2 rounded-full bg-red-600"></span>
        </button>

        <!-- Right: profile button -->
        <button @click="logoutHandler" type="button" class="flex items-center gap-3 rounded-md px-2 py-1 hover:bg-gray-100">
        <span class="flex size-11 items-center justify-center overflow-hidden rounded-full bg-gray-200">
          <img :src="avatar" alt="Avatar" class="h-full w-full object-cover" />
        </span>
          <span class="hidden text-sm font-medium sm:inline">{{ userName || 'User' }}</span>
          <Icon icon="mdi:chevron-down" class="hidden size-5 sm:inline" />
        </button>
      </div>
    </div>
  </header>
</template>

<style scoped></style>

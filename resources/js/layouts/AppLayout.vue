<script setup lang="ts">
import { onBeforeUnmount, onMounted, provide, ref} from 'vue'
import AppHeader from './AppHeader.vue'
import AppSidebar from './AppSidebar.vue'

const props = withDefaults(defineProps<{
  title?: string
  initialCollapsed?: boolean
}>(), {
  initialCollapsed: false,
})

// Responsive breakpoint helper (md: 768px)
const isMobile = ref(true)
const handleResize = () => {
  isMobile.value = typeof window !== 'undefined' ? window.innerWidth < 768 : true
}

// Sidebar state
const isSidebarOpen = ref(false) // for mobile overlay
const isSidebarCollapsed = ref(props.initialCollapsed) // for desktop collapse

provide('isSidebarCollapsed', isSidebarCollapsed);
provide('isSidebarOpen', isSidebarOpen);
provide('isMobile', isMobile);


// Accessibility: close on Escape when overlay is open
const handleKeydown = (e: KeyboardEvent) => {
  if (e.key === 'Escape' && isMobile.value && isSidebarOpen.value) {
    isSidebarOpen.value = false
  }
}

onMounted(() => {
  handleResize()
  window.addEventListener('resize', handleResize)
  window.addEventListener('keydown', handleKeydown)
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', handleResize)
  window.removeEventListener('keydown', handleKeydown)
})

const toggleSidebar = () => {
  if (isMobile.value) {
    isSidebarOpen.value = !isSidebarOpen.value
  } else {
    isSidebarCollapsed.value = !isSidebarCollapsed.value
  }
}

const closeSidebar = () => {
  if (isMobile.value) {
    isSidebarOpen.value = false
  }
}
</script>

<template>
  <div class="h-screen w-full flex bg-white text-gray-900 font-poppins">
    <AppSidebar @close="closeSidebar">
      <template #default>
        <slot name="sidebar" />
      </template>
    </AppSidebar>

    <div class="flex-1 flex flex-col min-w-0 transition-all duration-200 ease-in-out" :class="isSidebarCollapsed && !isMobile ? 'md:ml-0' : 'md:ml-[290px]'">
      <AppHeader :title="props.title" @toggle-sidebar="toggleSidebar" />

      <!-- Content -->
      <main class="flex-1 overflow-auto p-4 md:p-6 bg-[#F9FAFB]">
        <slot />
      </main>
    </div>
  </div>
</template>

<style scoped>
/* No local styles; handled in subcomponents */
</style>

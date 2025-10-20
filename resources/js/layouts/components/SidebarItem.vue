<script setup lang="ts">
import { MenuItem } from '@/types';
import { Icon } from '@iconify/vue';
import { ref } from 'vue';

const { item } = defineProps<{
  item: MenuItem;
}>();

const isOpen = ref(false);

function toggleOpen() {
  if (item.children) {
    isOpen.value = !isOpen.value;
  }
}
</script>
<template>
  <div v-if="item.isHeader" class="px-3 py-2 text-xs text-[#98A2B3]">{{ item.label }}</div>
  <button
    v-else
    @click="toggleOpen"
    type="button"
    class="sidebar-item my-2 ml-3 flex w-full items-center gap-3 rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-100"
    :data-active="item.isActive"
  >
    <Icon :icon="item.icon" class="h-5 w-5" v-if="item.icon" />
    <span>{{ item.label }}</span>
    <span v-if="item.badge" class="ml-auto rounded-full px-2 py-1 text-xs" :class="item.badge.class">
      {{ item.badge.text }}
    </span>
    <Icon icon="mdi:chevron-down" class="ml-auto h-4 w-4 transition-transform duration-200" v-if="item.children" :class="{ 'rotate-180': isOpen }" />
  </button>
  <template v-if="item.children && isOpen">
    <!-- Nested items could go here -->
    <div class="ml-8">
      <template v-for="(child, childIdx) in item.children" :key="childIdx">
        <SidebarItem :item="child" />
      </template>
    </div>
  </template>
</template>
<style>
.sidebar-item[data-active='true'] {
  background-color: #ecf3ff;
  color: #465fff;
}
</style>

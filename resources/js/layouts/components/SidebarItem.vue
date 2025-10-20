<script setup lang="ts">
import { MenuItem } from '@/types';
import { Icon } from '@iconify/vue'
import { ref } from 'vue';

const { item } = defineProps<{
  item: MenuItem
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
  <button v-else
    @click="toggleOpen"
    type="button"
    class="flex items-center gap-3 px-3 py-2 my-2 rounded-md text-sm font-medium ml-3 hover:bg-gray-100 sidebar-item w-full"
    :data-active="item.isActive" :href="item.to || '#'">
    <Icon :icon="item.icon" class="w-5 h-5" v-if="item.icon" />
    <span>{{ item.label }}</span>
    <span v-if="item.badge" class="ml-auto text-xs px-2 py-1 rounded-full" :class="item.badge.class">
      {{ item.badge.text }}
    </span>
    <Icon icon="mdi:chevron-down" class="w-4 h-4 ml-auto" v-if="item.children" />
  </button>
  <template v-if="item.children && isOpen">
    <!-- Nested items could go here -->
    <div class="ml-11">
      <template v-for="(child, childIdx) in item.children" :key="childIdx">
        <SidebarItem :item="child" />
      </template>
    </div>
  </template>
</template>
<style>
.sidebar-item[data-active="true"] {
  background-color: #ECF3FF;
  color: #465FFF;
}
</style>

<script setup lang="ts">
import { ref } from 'vue';

const tabs = ['Overview', 'Sales', 'Revenue'];

const selectedTab = ref(tabs[0]);
</script>
<template>
  <div class="flex items-center gap-4 rounded-md gray-bg text-sm [&>*]:rounded-md [&>*]:p-2 [&>*[data-active=true]]:bg-white p-0.5">
    <button v-for="tab in tabs" :key="tab" type="button" @click="selectedTab = tab" :data-active="selectedTab === tab">
      {{ tab }}
    </button>
  </div>
</template>

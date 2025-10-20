<script setup lang="ts">
import { Icon } from '@iconify/vue';
const data = {
  percentage: 40,
  increased: 10,
  targetAmount: '$20K',
  revenueAmount: '$16K',
  todayAmount: '$1.5K',
  earnedToday: '$3287',
}
</script>
<template>
  <section class="border border-gray-200 rounded-2xl bg-[#F2F4F7] row-span-2">
    <div class="bg-white p-6 rounded-2xl">
      <div class="flex items-center mb-2 justify-between">
        <span class="black-text font-semibold text-lg">Monthly Target</span>
        <button type="button">
          <Icon icon="mdi:dots-vertical" class="size-5 float-right" />
        </button>
      </div>
      <p class="text-xs gray-text mb-4">Target you've set for each month</p>
      <div class="text-center relative">
        <svg viewBox="0 0 200 110" xmlns="http://www.w3.org/2000/svg">
          <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="#E4E7EC" stroke-width="7" stroke-linecap="round"
            cap-height="10" />
          <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="#465FFF" stroke-width="7" stroke-linecap="round"
            :stroke-dasharray="`${252 * data.percentage / 100} 252`" />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center flex-col mt-22">
          <p class="text-3xl md:text-4xl font bold">{{ data.percentage }}%</p>
          <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm mt-2">+{{ data.increased }}%</span>
        </div>

      </div>
      <p class="gray-text mt-4 text-center">
        You earn {{ data.earnedToday }} today, its higher than last month, Keep up your good work!
      </p>
    </div>
    <div class="grid grid-cols-3 gap-4 p-4">
      <div class="text-center">
        <span class="gray-text">Target</span>
        <div>
          <span class="text-lg font-semibold">{{ data.targetAmount }}</span>
          <Icon icon="mdi:arrow-down" class="size-4 inline-block ml-1 text-red-600" />
        </div>
      </div>
      <div class="text-center">
        <span class="gray-text">Revenue</span>
        <div>
          <span class="text-lg font-semibold">{{ data.revenueAmount }}</span>
          <Icon icon="mdi:arrow-up" class="size-4 inline-block ml-1 text-green-600" />
        </div>
      </div>
      <div class="text-center">
        <span class="gray-text">Today</span>
        <div>
          <span class="text-lg font-semibold">{{ data.todayAmount }}</span>
          <Icon icon="mdi:arrow-up" class="size-4 inline-block ml-1 text-green-600" />
        </div>
      </div>
    </div>
  </section>
</template>

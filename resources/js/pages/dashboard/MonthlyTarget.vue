<script setup lang="ts">
import { Icon } from '@iconify/vue';

const data = {
  percentage: 40.55,
  increased: 10,
  targetAmount: '$20K',
  revenueAmount: '$16K',
  todayAmount: '$1.5K',
  earnedToday: '$3287',
};
</script>
<template>
  <section>
    <div class="rounded-2xl bg-white p-5">
      <div class="mb-2 flex items-center justify-between">
        <span class="black-text text-lg font-semibold">Monthly Target</span>
        <button type="button">
          <Icon icon="mdi:dots-vertical" class="float-right size-5" />
        </button>
      </div>
      <p class="gray-text mb-4 text-xs">Target you've set for each month</p>
      <div class="relative text-center">
        <svg viewBox="0 0 200 110" xmlns="http://www.w3.org/2000/svg">
          <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="#E4E7EC" stroke-width="7" stroke-linecap="round" cap-height="10" />
          <path
            d="M 20 100 A 80 80 0 0 1 180 100"
            fill="none"
            stroke="#465FFF"
            stroke-width="7"
            stroke-linecap="round"
            :stroke-dasharray="`${(252 * data.percentage) / 100} 252`"
          />
        </svg>
        <div class="absolute inset-0 mt-22 flex flex-col items-center justify-center">
          <p class="text-3xl font-semibold md:text-4xl">{{ data.percentage }}%</p>
          <span class="mt-2 rounded-full bg-green-100 px-2 py-1 text-sm text-green-800">+{{ data.increased }}%</span>
        </div>
      </div>
      <p class="gray-text my-4 text-center">You earn {{ data.earnedToday }} today, its higher than last month, Keep up your good work!</p>
    </div>
    <div class="grid grid-cols-3 gap-4 px-4 py-4">
      <div class="text-center border-r gray-border">
        <span class="gray-text text-sm">Target</span>
        <div>
          <span class="text-lg font-semibold">{{ data.targetAmount }}</span>
          <Icon icon="mdi:arrow-down" class="ml-1 inline-block size-4 text-red-600" />
        </div>
      </div>
      <div class="text-center border-r gray-border">
        <span class="gray-text text-sm">Revenue</span>
        <div>
          <span class="text-lg font-semibold">{{ data.revenueAmount }}</span>
          <Icon icon="mdi:arrow-up" class="ml-1 inline-block size-4 text-green-600" />
        </div>
      </div>
      <div class="text-center">
        <span class="gray-text text-sm">Today</span>
        <div>
          <span class="text-lg font-semibold">{{ data.todayAmount }}</span>
          <Icon icon="mdi:arrow-up" class="ml-1 inline-block size-4 text-green-600" />
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Icon } from '@iconify/vue';
import BarChart from './dashboard/BarChart.vue';
import MonthlyTarget from './dashboard/MonthlyTarget.vue';
import Statistics from './dashboard/Statistics.vue';
import RecentOrders from './dashboard/RecentOrders.vue';
import map from '@/assets/map.png';
import us from '@/assets/us.svg';
import france from '@/assets/france.svg';


function handleSearch(q: string) {
  // placeholder: you can debounce and query server
  console.debug('search:', q)
}
</script>

<template>
  <AppLayout title="Dashboard" @search="handleSearch">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <!-- Customers -->
      <section class="p-6 border gray-border rounded-2xl bg-white">
        <div class="size-12 bg-[#F2F4F7] rounded-2xl flex items-center justify-center mb-4">
          <Icon icon="cuida:users-outline" class="size-6" />
        </div>
        <h2 class="mt-5 mb-4 gray-text text-sm">Customers</h2>
        <div class="flex justify-between items-end">
          <p class="text-3xl font-bold">3,782</p>
          <p class="text-xs bg-green-100 text-green-800 py-1 px-2 rounded-full flex items-center">
            <Icon icon="mdi:arrow-up" class="size-3 inline-block mr-1" />
            11.01%
          </p>
        </div>
      </section>
      <!-- Orders -->
      <section class="p-6 border gray-border rounded-2xl bg-white">
        <div class="size-12 bg-[#F2F4F7] rounded-2xl flex items-center justify-center mb-4">
          <Icon icon="prime:box" class="size-6" />
        </div>
        <h2 class="mt-5 mb-4 gray-text text-sm">Orders</h2>
        <div class="flex justify-between items-end">
          <p class="text-3xl font-bold">3,782</p>
          <p class="text-xs bg-red-100 text-red-800 py-1 px-2 rounded-full flex items-center">
            <Icon icon="mdi:arrow-down" class="size-3 inline-block mr-1" />
            11.01%
          </p>
        </div>
      </section>
      <!-- Monthly Target -->
      <MonthlyTarget />
      <!-- Monthly Sales -->
      <section class="md:col-span-2 p-6 border gray-border rounded-2xl bg-white">
        <div class="flex items-center mb-2 justify-between">
          <span class="black-text font-semibold text-lg">Monthly Sales</span>
          <button type="button">
            <Icon icon="mdi:dots-vertical" class="size-5 float-right" />
          </button>
        </div>

        <div class="mt-4">
          <BarChart />
        </div>
      </section>
    </div>
    <!-- Statistics -->
    <section class="md:col-span-2 p-6 border gray-border rounded-2xl bg-white mt-8">
      <div class="flex items-center mb-2 justify-between">
        <span class="black-text font-semibold text-lg">Statistics</span>
        <button type="button">
          <Icon icon="mdi:dots-vertical" class="size-5 float-right" />
        </button>
      </div>

      <div class="mt-4">
        <Statistics />
      </div>
    </section>
    <!-- end statistics -->

    <section class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-8">
      <div class="p-6 border gray-border rounded-2xl bg-white">
        <div class="flex items-center mb-2 justify-between">
          <span class="black-text font-semibold text-lg">Customers Demographic</span>
          <button type="button">
            <Icon icon="mdi:dots-vertical" class="size-5 float-right" />
          </button>
        </div>
        <p class="text-xs gray-text mb-4">Number of customer based on country</p>

        <div class="mt-4">
          <img :src="map" alt="world map" class="w-full h-auto" />
        </div>
        <div class="space-y-6 mt-6">
          <div class="flex items-center justify-between mt-4">
            <div class="flex items-center gap-3">
              <img :src="us" alt="USA" class="size-10 rounded-full inline-block" />
              <div class="flex flex-col">
                <span class="black-text font-semibold">USA</span>
                <span class="text-xs gray-text">2,379 Customers</span>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-26 h-2 bg-gray-200 rounded-full overflow-hidden mr-3" role="progressbar">
                <div class="h-full bg-blue-600 rounded-full" style="width:79%"></div>
              </div>
              <span class="font-medium black-text text-sm">79%</span>
            </div>
          </div>
          <div class="flex items-center justify-between mt-4">
            <div class="flex items-center gap-3">
              <img :src="france" alt="France" class="size-10 rounded-full inline-block" />
              <div class="flex flex-col">
                <span class="black-text font-semibold">France</span>
                <span class="text-xs gray-text">2,379 Customers</span>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-26 h-2 bg-gray-200 rounded-full overflow-hidden mr-3" role="progressbar">
                <div class="h-full bg-blue-600 rounded-full" style="width:21%"></div>
              </div>
              <span class="font-medium black-text text-sm">21%</span>
            </div>
          </div>
        </div>
      </div>
      <!-- Recent Orders -->
      <RecentOrders class="md:col-span-2" />
    </section>
    <!-- demographic -->
  </AppLayout>
</template>
<style></style>

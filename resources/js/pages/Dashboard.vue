<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Icon } from '@iconify/vue';
import BarChart from './dashboard/BarChart.vue';
import MonthlyTarget from './dashboard/MonthlyTarget.vue';
import Statistics from './dashboard/Statistics.vue';
import RecentOrders from './dashboard/RecentOrders.vue';
import map from '@/assets/map.png';
import us from '@/assets/us.svg';
import france from '@/assets/france.svg';
import TabSelector from '@/pages/TabSelector.vue';

defineProps<{
  can: {
    recent_orders: boolean;
    statistics: boolean;
    demographic: boolean;
  };
}>();

function handleSearch(q: string) {
  // placeholder: you can debounce and query server
  console.debug('search:', q);
}
</script>

<template>
  <AppLayout title="Dashboard" @search="handleSearch">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-7">
      <!-- Customers -->
      <section class="gray-border rounded-2xl border bg-white p-5 md:col-span-2">
        <div class="gray-bg mb-4 flex size-12 items-center justify-center rounded-2xl">
          <Icon icon="cuida:users-outline" class="size-6" />
        </div>
        <h2 class="gray-text mt-5 mb-4 text-sm">Customers</h2>
        <div class="flex items-end justify-between">
          <p class="text-3xl font-bold">3,782</p>
          <p class="flex items-center rounded-full bg-green-100 px-2 py-1 text-xs text-green-800">
            <Icon icon="mdi:arrow-up" class="mr-1 inline-block size-3" />
            11.01%
          </p>
        </div>
      </section>
      <!-- Orders -->
      <section class="gray-border rounded-2xl border bg-white p-5 md:col-span-2">
        <div class="gray-bg mb-4 flex size-12 items-center justify-center rounded-2xl">
          <Icon icon="prime:box" class="size-6" />
        </div>
        <h2 class="gray-text mt-5 mb-4 text-sm">Orders</h2>
        <div class="flex items-end justify-between">
          <p class="text-3xl font-bold">3,782</p>
          <p class="flex items-center rounded-full bg-red-100 px-2 py-1 text-xs text-red-800">
            <Icon icon="mdi:arrow-down" class="mr-1 inline-block size-3" />
            11.01%
          </p>
        </div>
      </section>
      <!-- Monthly Target -->
      <MonthlyTarget class="gray-border gray-bg row-span-2 rounded-2xl border md:col-span-3" />

      <!-- Monthly Sales start-->
      <section class="gray-border rounded-2xl border bg-white p-4 md:col-span-4">
        <div class="mb-2 flex items-center justify-between">
          <span class="black-text text-lg font-semibold">Monthly Sales</span>
          <button type="button">
            <Icon icon="mdi:dots-vertical" class="float-right size-5" />
          </button>
        </div>

        <div class="mt-4">
          <BarChart />
        </div>
      </section>
      <!-- Monthly Sales end-->
    </div>

    <!-- Statistics start -->
    <section v-if="can.statistics" class="gray-border mt-8 rounded-2xl border bg-white p-4 md:col-span-2">
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4 gap-4">
        <div>
          <span class="black-text text-lg font-semibold">Statistics</span>
          <p class="gray-text text-xs whitespace-nowrap">Target you’ve set for each month</p>
        </div>

        <div class="flex gap-4 justify-between md:justify-end w-full">
          <TabSelector />
          <button type="button" class="gray-border inline-flex items-center gap-2 rounded-lg border py-2 px-3 shadow-xs">
            <Icon icon="lucide:calendar" class="size-5" />
            <span class="hidden md:inline-block">05 Feb - 06 March</span>
          </button>
        </div>
      </div>


      <div class="mt-4">
        <Statistics />
      </div>
    </section>
    <!-- Statistics end -->

    <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-5">
      <!-- Demographic start -->
      <section v-if="can.demographic" class="gray-border rounded-2xl border bg-white p-5 md:col-span-2">
        <div class="mb-2 flex items-center justify-between">
          <span class="black-text text-lg font-semibold">Customers Demographic</span>
          <button type="button">
            <Icon icon="mdi:dots-vertical" class="float-right size-5" />
          </button>
        </div>
        <p class="gray-text mb-4 text-xs">Number of customer based on country</p>

        <div class="mt-4">
          <img :src="map" alt="world map" class="h-auto w-full" />
        </div>
        <div class="mt-6 space-y-6">
          <div class="mt-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <img :src="us" alt="USA" class="inline-block size-10 rounded-full" />
              <div class="flex flex-col">
                <span class="black-text font-semibold">USA</span>
                <span class="gray-text text-xs">2,379 Customers</span>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <div class="mr-3 h-2 w-26 overflow-hidden rounded-full bg-gray-200" role="progressbar">
                <div class="h-full rounded-full bg-blue-600" style="width: 79%"></div>
              </div>
              <span class="black-text text-sm font-medium">79%</span>
            </div>
          </div>
          <div class="mt-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <img :src="france" alt="France" class="inline-block size-10 rounded-full" />
              <div class="flex flex-col">
                <span class="black-text font-semibold">France</span>
                <span class="gray-text text-xs">2,379 Customers</span>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <div class="mr-3 h-2 w-26 overflow-hidden rounded-full bg-gray-200" role="progressbar">
                <div class="h-full rounded-full bg-blue-600" style="width: 21%"></div>
              </div>
              <span class="black-text text-sm font-medium">21%</span>
            </div>
          </div>
        </div>
      </section>
      <!-- Demographic end -->

      <!-- Recent Orders -->
      <RecentOrders v-if="can.recent_orders" class="md:col-span-3" />
    </div>
    <!-- demographic -->
  </AppLayout>
</template>

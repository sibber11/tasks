<script setup lang="ts">
import { Icon } from '@iconify/vue';
import { ref } from 'vue';
import mac from '@/assets/mac.jpg';
import phone from '@/assets/phone.jpg';
import earbud from '@/assets/earbud.jpg';
import laptop from '@/assets/laptop.jpg';
import watch from '@/assets/watch.jpg';


interface Order {
  id: number;
  product: {
    name: string;
    variants: number;
    image: string;
  };
  category: string;
  price: string;
  status: 'Delivered' | 'Pending' | 'Canceled';
}

const orders = ref<Order[]>([
  {
    id: 1,
    product: {
      name: 'Macbook pro 13"',
      variants: 2,
      image: mac,
    },
    category: 'Laptop',
    price: '$2399.00',
    status: 'Delivered',
  },
  {
    id: 2,
    product: {
      name: 'Apple Watch Ultra',
      variants: 1,
      image: watch
    },
    category: 'Watch',
    price: '$879.00',
    status: 'Pending',
  },
  {
    id: 3,
    product: {
      name: 'iPhone 15 Pro Max',
      variants: 2,
      image: phone
    },
    category: 'Smart Phone',
    price: '$1869.00',
    status: 'Delivered',
  },
  {
    id: 4,
    product: {
      name: 'iPad Pro 3rd Gen',
      variants: 2,
      image: laptop
    },
    category: 'Electronics',
    price: '$1699.00',
    status: 'Canceled',
  },
  {
    id: 5,
    product: {
      name: 'Airpods Pro 2nd Gen',
      variants: 1,
      image: earbud
    },
    category: 'Accessories',
    price: '$240.00',
    status: 'Delivered',
  },
]);

const getStatusClass = (status: Order['status']) => {
  switch (status) {
    case 'Delivered':
      return 'bg-[#ECFDF3] text-[#039855]';
    case 'Pending':
      return 'bg-[#FFFAEB] text-[#DC6803]';
    case 'Canceled':
      return 'bg-[#FEF3F2] text-[#D92D20]';
    default:
      return 'bg-gray-50 text-gray-700';
  }
};
</script>

<template>
  <section class="bg-white border gray-border rounded-2xl p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4 gap-4">
      <h2 class="text-lg font-semibold black-text">Recent Orders</h2>
      <div class="flex items-center gap-3">
        <button
          class="px-4 py-3 text-sm font-medium black-text bg-[#F9FAFB] border border-[#D0D5DD] rounded-lg hover:bg-gray-50 transition-colors flex items-center gap-2 shadow-xs"
        >
          <Icon icon="mdi:filter-variant" class="size-4 black-text" />
          Filter
        </button>
        <button
          class="px-4 py-3 text-sm font-medium black-text bg-white border gray-border rounded-lg hover:bg-gray-50 transition-colors shadow-xs"
        >
          See all
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="border-b gray-border">
            <th
              class="pb-3 text-left text-xs font-medium gray-text uppercase tracking-wider min-w-[260px]"
            >
              Products
            </th>
            <th
              class="pb-3 text-left text-xs font-medium gray-text uppercase tracking-wider"
            >
              Category
            </th>
            <th
              class="pb-3 text-left text-xs font-medium gray-text uppercase tracking-wider"
            >
              Price
            </th>
            <th
              class="pb-3 text-left text-xs font-medium gray-text uppercase tracking-wider"
            >
              Status
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#F2F4F7]">
          <tr
            v-for="order in orders"
            :key="order.id"
            class="hover:bg-gray-50 transition-colors"
          >
            <!-- Product -->
            <td class="py-2">
              <div class="flex items-center gap-3">
                <div
                  class="size-12 rounded-lg flex items-center justify-center flex-shrink-0"
                >
                  <img
                    :src="order.product.image"
                    :alt="order.product.name"
                    class="w-full object-cover rounded-md"
                  />
                </div>
                <div>
                  <div class="font-medium black-text whitespace-nowrap text-sm">
                    {{ order.product.name }}
                  </div>
                  <div class="text-xs gray-text">
                    {{ order.product.variants }} Variants
                  </div>
                </div>
              </div>
            </td>

            <!-- Category -->
            <td class="py-4">
              <span class="text-sm gray-text whitespace-nowrap">{{ order.category }}</span>
            </td>

            <!-- Price -->
            <td class="py-4">
              <span class="text-sm font-medium gray-text">{{
                order.price
              }}</span>
            </td>

            <!-- Status -->
            <td class="py-4">
              <span
                :class="getStatusClass(order.status)"
                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
              >
                {{ order.status }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>

<style scoped>

</style>

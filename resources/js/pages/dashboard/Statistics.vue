<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Line } from 'vue-chartjs'
import { Chart as ChartJS, Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement, Filler } from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement, Filler);

// Create background colors array with highlight for current month
const backgroundColors = Array(12).fill('#F2F4F7');
backgroundColors[2] = '#465FFF';

const chartData = ref<any>(null);

onMounted(() => {
  const canvas = document.getElementById('my-chart-id') as HTMLCanvasElement;
  if (canvas) {
    const ctx = canvas.getContext('2d');
    if (ctx) {
      // Create gradient for first dataset
      const gradient1 = ctx.createLinearGradient(0, 0, 0, 200);
      gradient1.addColorStop(0, 'rgba(70, 95, 255, 0.3)');
      gradient1.addColorStop(1, 'rgba(70, 95, 255, 0)');

      // Create gradient for second dataset
      const gradient2 = ctx.createLinearGradient(0, 0, 0, 200);
      gradient2.addColorStop(0, 'rgba(156, 185, 255, 0.3)');
      gradient2.addColorStop(1, 'rgba(156, 185, 255, 0)');

      chartData.value = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
          label: 'Statistics',
          data: [650, 590, 700, 610, 560, 550, 600, 620, 580, 600, 700, 750],
          fill: true,
          backgroundColor: gradient1,
          borderColor: '#465FFF',
          tension: 0.15,
          pointRadius: 0,
          pointHoverRadius: 4
        }, {
          label: 'Statistics',
          data: [580, 480, 400, 530, 600, 700, 800, 750, 700, 720, 800, 850],
          fill: true,
          backgroundColor: gradient2,
          borderColor: '#9CB9FF',
          tension: 0.15,
          pointRadius: 0,
          pointHoverRadius: 4
        }],
      };
    }
  }
});

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false,
    },
  },
  scales: {
    x: {
      grid: {
        display: false,
      },
      border: {
        display: false,
      },
    },
    y: {
      beginAtZero: true,
      grid: {
        display: true,
      },
      border: {
        display: false,
      },
      ticks: {
        stepSize: 200,
        padding: 15,
        color: '#344054',
      },
    },
  },
};

</script>

<template>
  <div class="h-[276px] 2xl:h-[350px]">
    <Line v-if="chartData" id="my-chart-id" :options="chartOptions" :data="chartData" />
  </div>
</template>

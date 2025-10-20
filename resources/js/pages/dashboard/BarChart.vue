<script setup lang="ts">
import { Bar } from 'vue-chartjs'
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale);

// Create background colors array with highlight for current month
const backgroundColors = Array(12).fill('#F2F4F7');
backgroundColors[2] = '#465FFF';

const chartData = {
  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
  datasets: [
    {
      label: 'Sales',
      backgroundColor: backgroundColors,
      data: [420, 720, 380, 590, 180, 320, 250, 100, 260, 130, 350, 200],
      borderRadius: 20,
      barPercentage: 0.7,
      categoryPercentage: 0.7,
    }
  ],
};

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
      grid: {
        display: true,
      },
      border: {
        display: false,
      },
      ticks: {
        stepSize: 200,
      },
    },
  },
};

</script>

<template>
  <div style="height: 200px;">
    <Bar id="my-chart-id" :options="chartOptions" :data="chartData" />
  </div>
</template>

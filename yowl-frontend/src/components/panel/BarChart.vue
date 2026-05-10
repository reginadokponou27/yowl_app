<script setup>
import {computed} from 'vue';
import {BarChart} from "@/components/ui/chart-bar";
import {useAdminUserStore} from "@/stores/user.js";

const adminStore = useAdminUserStore();

const chartData = computed(() => {
  if (!adminStore.kpis.newUsersPerMonth) {
    return [];
  }

  return adminStore.kpis.newUsersPerMonth.map(item => {
    const date = new Date(item.month + '-02');
    const monthName = date.toLocaleString('en-US', {month: 'short'});

    return {
      name: monthName,
      total: item.total
    };
  });
});
</script>

<template>
  <BarChart
    v-if="chartData.length > 0"
    index="name"
    :data="chartData"
    :colors="['#8224E3']"
    :categories="['total']"
    :rounded-corners="4"
  />
  <div v-else>
    Loading graph data...
  </div>
</template>

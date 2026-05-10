<script setup>
import {computed} from 'vue';
import {DonutChart} from "@/components/ui/chart-donut";
import {useAdminUserStore} from "@/stores/user.js";

const adminStore = useAdminUserStore();

const chartData = computed(() => {
  if (!adminStore.kpis.top5DomainsPerComments) {
    return [];
  }

  return adminStore.kpis.top5DomainsPerComments.map(domain => ({
    name: domain.domain,
    total: domain.comment_count
  }));
});
</script>

<template>
  <DonutChart
    v-if="chartData.length > 0"
    index="name"
    :colors="['#8224E3', '#E6E6FA', '#7B68EE', '#9370DB', '#483D8B']"
    :category="'total'"
    :data="chartData"
    :type="'pie'"
  />
  <div v-else>
    Loading graph data...
  </div>
</template>

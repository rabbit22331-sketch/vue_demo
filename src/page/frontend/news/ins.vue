<script setup lang="ts">
import { ref } from "vue";
import Banner from "@/components/frontend/general/banner_ins.vue";
const banner = ref({
  banner: "",
});
const newsData = ref([
  {
    title: "",
    date: "",
    content: "",
  },
]);
</script>
<template>
  <Bannner :banner-data="banner.banner" />
</template>

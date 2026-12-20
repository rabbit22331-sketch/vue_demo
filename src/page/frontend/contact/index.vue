<script setup lang="ts">
import Banner from "@/components/frontend/general/banner_ins.vue";
import Contact from "@/components/frontend/general/contact.vue";
import { ref } from "vue";
const bannerData = ref({
  banner: "http://127.0.0.1/vue_demo/src/assets/images/about/banner.jpg",
});
</script>
<template>
  <Banner :banner-data="bannerData.banner" />
  <Contact />
</template>

<script setup lang="ts">
import Header from "@/components/backend/general/header.vue";
import Footer from "@/components/backend/general/footer.vue";
</script>
<template>
  <Header />
  <main>
    <SideMenu />
    <router-view />
  </main>
  <Footer />
</template>

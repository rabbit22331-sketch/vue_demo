<script setup lang="ts">
import Header from "@/components/frontend/general/header.vue";
import Footer from "@/components/frontend/general/footer.vue";
</script>
<template>
  <div class="outerWrap">
    <Header />
    <main>
      <router-view />
    </main>
    <Footer />
  </div>
</template>

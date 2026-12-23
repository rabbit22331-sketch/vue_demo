<script setup lang="ts">
import Header from "@/components/backend/general/header.vue";
import SideMenu from "@/components/backend/general/side_menu.vue";
import Footer from "@/components/backend/general/footer.vue";
</script>
<template>
  <Header />
  <main>
    <div class="leftContent">
      <SideMenu />
    </div>
    <div class="rightContent">
      <router-view />
    </div>
  </main>
  <Footer />
</template>
<style scoped lang="scss">
main {
  display: flex;
  align-items: start;
  height: calc(100vh - 100px);
  border-bottom: 1px solid #ccc;
}
.leftContent {
  width: 200px;
  height: inherit;
  overflow-y: auto;
  overflow-x: hidden;
  border-right: 1px solid #ccc;
}
.rightContent {
  flex: 1;
  height: inherit;
  overflow-y: auto;
  overflow-x: hidden;
}
</style>

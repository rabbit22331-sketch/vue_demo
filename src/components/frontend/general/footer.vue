<script setup lang="ts">
const year = new Date().getFullYear();
</script>
<template>
  <div class="wrap">
    <figure class="logo">
      <img src="/images/logo.png" width="250" height="83" alt="logo" />
    </figure>
    <div class="copyright">© {{ year }} Vue Demo. All Rights Reserved.</div>
  </div>
</template>
<style scoped lang="scss">
.wrap {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: space-between;
  align-items: center;
}
.logo {
  width: 200px;
}
</style>

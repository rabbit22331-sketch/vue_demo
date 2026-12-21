<script setup lang="ts">
const year = new Date().getFullYear();
</script>
<template>
  <footer>
    <div class="copyright">© {{ year }} Vue Demo. All Rights Reserved.</div>
  </footer>
</template>
<style scoped lang="scss">
.copyright {
  font-size: $h6Size;
  text-align: center;
}
</style>

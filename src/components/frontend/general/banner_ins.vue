<script setup lang="ts">
defineProps<{ bannerData: string }>();
</script>
<template>
  <section class="bannerArea ins">
    <div class="wrap">
      <div class="bannerBox">
        <figure class="Img">
          <img :src="bannerData" alt="廣告橫幅" />
        </figure>
      </div>
    </div>
  </section>
</template>
<style scoped lang="scss">
.wrap {
  padding: 0;
  max-width: unset;
}
.Img {
  width: 100%;
}
</style>

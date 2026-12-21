<script setup lang="ts">
import { useRouter } from "vue-router"; //useRouter是vue的函式，取得目前專案的路由設定
import { ref, onMounted, onUnmounted } from "vue";
const router = useRouter();
const menuList = router.getRoutes().filter((router) => {
  //在路由裡篩選要印出來顯示的單元
  return router.meta.menu === true;
});
const isScrollDown = ref(false); //這是vue的立旗子寫法，ref裡面的值改變時畫面會更新
const handleScroll = () => {
  //監聽滾動距離超過100px
  isScrollDown.value = window.scrollY >= 10;
};
onMounted(() => {
  //元件載入時監聽滾動事件
  document.addEventListener("scroll", handleScroll);
});
onUnmounted(() => {
  //元件移除時監聽滾動事件，避免事件佔據記憶體，影響網速以及造成cpu負擔
  document.removeEventListener("scroll", handleScroll);
});
</script>
<template>
  <header :class="{ scrollDown: isScrollDown }">
    <div class="wrap">
      <figure class="logo">
        <RouterLink :to="{ name: 'Home' }">
          <img src="/images/logo.png" width="250" height="83" alt="logo" />
        </RouterLink>
      </figure>
      <nav class="menuList">
        <div class="menuItem" v-for="item in menuList" :key="item.menu">
          <RouterLink :to="{ name: item.name }">{{
            item.meta.title
          }}</RouterLink>
        </div>
      </nav>
    </div>
  </header>
</template>
<style scoped lang="scss">
header {
  position: fixed;
  top: 0;
  right: 0;
  z-index: 10;
  width: 100%;
  transition:
    background 0.6s,
    backdrop-filter 0.6s;
}
header.scrollDown {
  background-color: rgba(#fff, 0.5);
  backdrop-filter: blur(10px);
  .menuItem {
    color: #000;
  }
}
.wrap {
  padding: 10px 50px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.logo {
  width: 200px;
}
.menuList {
  max-width: calc(100% - 200px);
  display: flex;
  gap: 20px;
  .menuItem {
    color: #fff;
    transition: color 0.6s;
    @include hover {
      color: $mainColor;
    }
  }
}
</style>

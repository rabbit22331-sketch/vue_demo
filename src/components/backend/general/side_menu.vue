<script setup lang="ts">
import BackendRouter from "@/router/backend"; //引入一整個設定方便跑迴圈
import { ref } from "vue";
const backendRoute = BackendRouter.find((route) => route.path === "/admin"); //找出路徑是/admin的路由
const menuList = backendRoute?.children ?? [];
const openMenu = ref("");
function toggleMenu(path: string) {
  if (openMenu.value === path) {
    openMenu.value = "";
  } else {
    openMenu.value = path;
  }
}
</script>
<template>
  <section class="sideMenu">
    <div class="unitList">
      <div class="unitItem" v-for="unit in menuList" :key="unit.path">
        <RouterLink
          v-if="!unit.children?.length && unit.name"
          :to="{ name: unit.name }"
        >
          <div class="unitTitle">{{ unit.meta.title }}</div>
        </RouterLink>
        <div v-else class="unitTitle" @click="toggleMenu(unit.path)">
          {{ unit.meta?.title }}
        </div>
        <div
          class="childList"
          v-if="unit.children?.length && openMenu === unit.path"
        >
          <div
            class="childItem"
            v-for="child in unit.children"
            :key="child.path"
          >
            <RouterLink :to="{ name: child.name }">
              <div class="childTitle">{{ child.meta.title }}</div>
            </RouterLink>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
<style scoped lang="scss">
.sideMenu {
  text-align: center;
  .unitItem {
    padding: 5px;
    border-bottom: 1px solid #ccc;
  }
  .unitTitle {
    padding: 10px;
    border-radius: 5px;
    background: #eee;
    font-size: $h4Size;
    cursor: pointer;
    transition:
      background 0.5s,
      color 0.5s;
    @include hover {
      background: $mainColor;
      color: #fff;
    }
  }
  .childItem {
    padding: 5px 0;
    border-bottom: 1px solid #ccc;
    &:last-child {
      border-bottom: none;
    }
  }
  .childTitle {
    font-size: $h6Size;
    padding: 10px 0;
    transition: color 0.5s;
    @include hover {
      color: $mainColor;
    }
  }
}
</style>

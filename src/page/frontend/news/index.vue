<script setup lang="ts">
import { ref } from "vue";
import Banner from "@/components/frontend/general/banner_ins.vue";
import Newslist from "@/components/frontend/general/newslist.vue";
const banner = ref({
  banner: "http://127.0.0.1/vue_demo/src/assets/images/about/banner.jpg",
});
const newsClassData = ref([
  {
    id: 1,
    title: "分類1",
  },
  {
    id: 2,
    title: "分類2",
  },
]);
const newsClass = ref([
  {
    id: 0,
    title: "所有消息",
  },
  ...newsClassData.value,
]);
const newsData = ref([
  {
    id: 1,
    classId: 1,
    title: "最新消息1",
    date: "2026-04-05",
    desc: "執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
  {
    title: "最新消息12",
    date: "2025-03-04",
    desc: "2執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
  {
    id: 2,
    classId: 1,
    title: "最新消息123",
    date: "2024-04-03",
    desc: "2執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
  {
    id: 3,
    classId: 3,
    title: "最新消息1234",
    date: "2024-03-01",
    desc: "2執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
  {
    id: 4,
    classId: 2,
    title: "最新消息12345",
    date: "2024-03-01",
    desc: "2執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
  {
    id: 5,
    classId: 1,
    title: "最新消息123456",
    date: "2024-03-01",
    desc: "2執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
  {
    id: 6,
    classId: 2,
    title: "最新消息1234567營運策略回購供應需求效率回購定價分析定價。分析營運",
    date: "2024-03-01",
    desc: "2執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
]);
</script>
<template>
  <Banner :banner-data="banner.banner" />
  <section class="newsArea">
    <div class="wrap">
      <div class="classBox">
        <div class="classList">
          <div
            class="classItem"
            v-for="newsclass in newsClass"
            :key="newsclass.id"
          >
            <div class="item">
              <a href="#" class="classTitle"> {{ newsclass.title }}</a>
            </div>
          </div>
        </div>
      </div>
      <div class="newsBox">
        <Newslist :news-data="newsData" />
      </div>
    </div>
  </section>
</template>
<style scoped lang="scss">
.newsArea {
  padding: 120px 0;
}
</style>

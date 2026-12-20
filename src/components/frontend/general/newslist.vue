<script setup lang="ts">
defineProps<{
  newsData: {
    id: number;
    title: string;
    date: string;
    desc?: string;
  }[];
}>();
</script>
<template>
  <div class="newsList">
    <div class="newsItem" v-for="news in newsData">
      <a class="linkWrap" href="#"></a>
      <div class="item">
        <div class="dateBox">
          <div class="date">{{ news.date.split("-")[2] }}</div>
          <div class="ym">
            {{ news.date.split("-")[0] }} /
            {{ news.date.split("-")[1] }}
          </div>
        </div>
        <div class="title">{{ news.title }}</div>
        <div class="text">{{ news.desc }}</div>
      </div>
    </div>
  </div>
</template>
<style scoped lang="scss">
.newsList {
  .newsItem {
    margin: 10px 0;
    &:first-child {
      margin-top: 0;
    }
    &:last-child {
      margin-bottom: 0;
    }
    @include hover {
      .title {
        color: $mainColor;
      }
    }
    .item {
      display: flex;
      align-items: center;
      gap: 20px;
      border-bottom: 1px solid #555;
      padding: 5px 0;
    }
    .dateBox {
      width: 120px;
      display: flex;
      align-items: end;
      justify-content: center;
      gap: 5px;
      .date {
        font-size: $h3Size;
        color: $mainColor;
        width: 30px;
      }
      .ym {
        font-size: $h6Size;
      }
    }
    .title {
      width: 400px;
      transition: color 0.5s;
      @include oneLine;
    }
    .text {
      flex: 1;
      min-width: 0;
      @include oneLine;
    }
  }
}
</style>

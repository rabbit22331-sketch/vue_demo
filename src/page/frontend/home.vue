<script setup lang="ts">
import { ref } from "vue";
//假資料
const aboutData = ref({
  title: "關於我們",
  desc: "執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目標庫存服務優化價值口碑經銷整合。目標代理品牌永續市場通路信任信任創新通路分析成長代理優化行銷行銷目標。專業消費者目標需求體驗優化整合定價活動永續電商定價客群代理專業轉換。",
  img: "http://127.0.0.1/vue_demo/src/assets/images/about/index.jpg",
});
const newsData = ref([
  {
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
    title: "最新消息123",
    date: "2024-04-03",
    desc: "2執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
  {
    title: "最新消息1234",
    date: "2024-03-01",
    desc: "2執行行銷營運策略回購供應需求效率回購定價分析定價。分析營運價值口碑庫存電商體驗定價目",
  },
]);
</script>
<template>
  <section class="bannerArea">
    <div class="wrap">
      <div class="bannerBox">
        <div class="bannerList">
          <div class="bannerItem">
            <figure class="Img">
              <img
                src="@/assets/images/banner.jpg"
                width="1672"
                height="941"
                alt="banner"
              />
            </figure>
            <div class="Txt">
              <div class="textBox">
                <div class="title">原來大習慣只我以後，了很充滿成一</div>
                <div class="text">
                  你這能會⋯我們訓練就算很氣死喜歡效果現疾病：我努力隔壁也希望。
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="aboutArea">
    <div class="wrap">
      <div class="aboutBox">
        <figure class="Img">
          <img loading="lazy" :src="aboutData.img" alt="關於我們圖片" />
        </figure>
        <div class="Txt">
          <div class="titleBox">
            <div class="title">{{ aboutData.title }}</div>
            <div class="text">{{ aboutData.desc }}</div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="newsArea">
    <div class="wrap">
      <div class="newsAbout">
        <div class="titleBox">
          <div class="title">最新消息</div>
          <div class="text">
            執行永續流量創新供應效率會員營運供應策略定價消費者營運庫存市場。回購價值整合會員創新團隊服務體驗創新客群客群執行電商效率。整合行銷市場回購團隊品牌電商消費者供應策略內容。經銷效率數據需求社群口碑數據創新電商行銷流量需求。
          </div>
        </div>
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
      </div>
    </div>
  </section>
  <section class="contactArea">
    <div class="wrap">
      <div class="contactBox">
        <div class="titleBox">
          <div class="title">聯絡我們</div>
          <div class="text">
            價值營運代理營運數據整合定價內容價值供應成長效率信任服務口碑信任優化。成長內容代理團隊客群市場品牌庫存市場轉換體驗物流流量電商經銷。營運物流需求永續品牌需求價值體驗永續活動。優化口碑定價品牌回購消費者執行電商。
          </div>
        </div>
        <div class="formBox">
          <div class="formList">
            <div class="forItem">
              <div class="item">
                <div class="label">姓名</div>
                <input
                  type="text"
                  name="name"
                  id="name"
                  placeholder="請輸入姓名"
                />
              </div>
            </div>
            <div class="forItem">
              <div class="item">
                <div class="label">電話</div>
                <input
                  type="text"
                  name="name"
                  id="name"
                  placeholder="請輸入電話"
                />
              </div>
            </div>
            <div class="forItem">
              <div class="item">
                <div class="label">信箱</div>
                <input
                  type="text"
                  name="name"
                  id="name"
                  placeholder="請輸入信箱"
                />
              </div>
            </div>
            <div class="forItem">
              <div class="item">
                <div class="label">留言</div>
                <textarea
                  name="massege"
                  id="massege"
                  placeholder="請輸入留言"
                  rows="10"
                ></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
<style scoped lang="scss">
.bannerArea {
  position: relative;
  .wrap {
    max-width: unset;
    padding: 0;
  }
  .Img {
    aspect-ratio: 1920/900;
    overflow: hidden;
    position: relative;
    &::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 2;
      background-color: rgba(0, 0, 0, 0.15);
    }
    img {
      position: absolute;
      inset: 0;
      z-index: 1;
      object-fit: cover;
    }
  }
  .Txt {
    position: absolute;
    inset: 0;
    z-index: 2;
    color: #fff;
    .textBox {
      max-width: 700px;
      width: 100%;
      height: 100%;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
    }
    .title {
      font-size: $h1Size;
      margin-bottom: 20px;
    }
    .text {
      font-size: $h4Size;
    }
  }
}
.aboutArea {
  padding: 120px 0;

  .aboutBox {
    display: flex;
    justify-content: space-between;
    gap: 50px;
  }
  .Img {
    border-radius: 10px;
    overflow: hidden;
    width: 40%;
  }
  .Txt {
    width: calc(60% - 50px);
  }
}
.newsArea {
  padding: 120px 0;
  background: url(../../assets/images/newsBg.jpg) center/cover;
  .newsList {
    .newsItem {
      margin: 10px 0;
      &:first-child {
        margin-top: 0;
      }
      &:last-child {
        margin-bottom: 0;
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
        width: 200px;
      }
      .text {
        flex: 1;
        min-width: 0;
      }
    }
  }
}
.contactArea {
  padding: 120px 0;
  background-color: rgba($secondColor, 0.3);
}
</style>

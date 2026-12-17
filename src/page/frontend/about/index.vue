<script setup lang="ts">
import { ref } from "vue";
import Banner from "@/components/frontend/general/banner_ins.vue";
const aboutData = ref({
  title: "關於Veo_demo",
  desc: "<h2>用創新思維，打造更美好的未來</h2><p>我們相信，科技不只是工具，更是改變生活與創造價值的重要力量。自成立以來，始終秉持著專業、創新與誠信的核心理念，致力於提供高品質的產品與服務，協助客戶迎接每一次挑戰。</p><h3>我們的經營理念</h3><p>面對快速變化的市場環境，我們持續投入技術研發與服務優化，從客戶需求出發，提供兼具效率與品質的解決方案。</p><ul><li><strong>專業服務：</strong>以豐富經驗與專業能力，滿足不同客戶需求。</li><li><strong>持續創新：</strong>不斷探索新技術，提升產品與服務品質。</li><li><strong>誠信合作：</strong>建立長期穩定的合作關係，創造雙方價值。</li><li><strong>追求卓越：</strong>重視每個細節，持續提升整體服務品質。</li></ul><h3>以客戶需求為核心</h3><p>我們深知每個客戶都有不同的需求與期待，因此重視每一次溝通與合作，透過完整的規劃、專業的執行及完善的售後服務，讓每一項服務都能真正發揮價值。</p><blockquote><p>以專業累積信任，以創新創造價值，與客戶共同邁向更好的未來。</p></blockquote><h3>展望未來</h3><p>未來，我們將持續精進技術、拓展服務領域，並以更開放的態度迎接市場變化。我們期待與更多夥伴攜手合作，共同創造更多可能。</p>",
  banner: "http://127.0.0.1/vue_demo/src/assets/images/about/banner.jpg",
});
</script>
<template>
  <Banner :banner-data="aboutData.banner" />
  <section class="aboutArea">
    <div class="wrap">
      <div class="aboutBox">
        <div class="title">{{ aboutData.title }}</div>
        <div class="content" v-html="aboutData.desc"></div>
      </div>
    </div>
  </section>
</template>
<style scoped lang="scss">
.aboutArea {
  padding: 120px 0;
}
.title {
  font-size: $h1Size;
  font-weight: 500;
  position: relative;
  z-index: 1;
  margin-bottom: 2px;
  &::before,
  &::after {
    content: "";
    display: block;
  }
  &::before {
    position: absolute;
    z-index: 1;
    bottom: -1px;
    left: 0;
    height: 3px;
    width: 60px;
    background-color: $mainColor;
  }
  &:after {
    width: 100%;
    height: 1px;
    background-color: #ccc;
    margin: 20px 0 0;
  }
}
</style>

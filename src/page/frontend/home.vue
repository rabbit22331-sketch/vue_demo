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
</template>
<style scoped lang="scss">
.bannerArea {
  position: relative;
}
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
</style>

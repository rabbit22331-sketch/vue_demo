import backLayout from "@/layout/backendLayout.vue";
import type { RouteRecordRaw } from "vue-router";
const routers: RouteRecordRaw[] = [
  {
    path: "/admin",
    component: backLayout,
    children: [
      {
        path: "basic",
        name: "adminBasic",
        component: () => import("@/page/backend/basic/index.vue"),
        meta: {
          title: "基本資料",
        },
      },
      {
        path: "about",
        meta: {
          title: "關於我們",
        },
        children: [
          {
            path: "banner",
            name: "adminAboutBanner",
            component: () => import("@/page/backend/banner/index.vue"),
            meta: {
              title: "廣告橫幅管理",
              unit: "about",
            },
          },
          {
            path: "",
            name: "adminAbout",
            component: () => import("@/page/backend/about/index.vue"),
            meta: {
              title: "資料管理",
            },
          },
        ],
      },
      {
        path: "news",
        meta: {
          title: "最新消息",
        },
        children: [
          {
            path: "banner",
            name: "adminNewsBanner",
            component: () => import("@/page/backend/banner/index.vue"),
            meta: {
              title: "廣告橫幅管理",
              unit: "news",
            },
          },
          {
            path: "",
            name: "adminNews",
            component: () => import("@/page/backend/news/index.vue"),
            meta: {
              title: "資料管理",
            },
          },
        ],
      },
      {
        path: "contact",
        meta: {
          title: "聯絡我們",
        },
        children: [
          {
            path: "banner",
            name: "adminContactBanner",
            component: () => import("@/page/backend/banner/index.vue"),
            meta: {
              title: "廣告橫幅管理",
              unit: "contact",
            },
          },
          {
            path: "",
            name: "adminContact",
            component: () => import("@/page/backend/contact/index.vue"),
            meta: {
              title: "資料管理",
            },
          },
          {
            path: "success",
            name: "adminContactSuccess",
            component: () => import("@/page/backend/contact/success.vue"),
            meta: {
              title: "成功頁管理",
            },
          },
        ],
      },
    ],
  },
  {
    path: "/admin/login",
    name: "Login",
    component: () => import("@/page/backend/login/index.vue"),
  },
  {
    path: "/admin/forget",
    name: "Forget",
    component: () => import("@/page/backend/login/forget.vue"),
  },
];

export default routers;

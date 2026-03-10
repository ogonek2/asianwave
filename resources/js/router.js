import Vue from 'vue';
import VueRouter from 'vue-router';

import Home from './components/Home.vue';
import About from './components/About.vue';
import Schedule from './components/Schedule.vue';
import News from './components/News.vue';
import Contacts from './components/Contacts.vue'
import FeedForm from './components/FeedForm.vue'
import LectureSchedule from './components/LectureSchedule.vue'
import NewsItem from './components/NewsItem.vue';

Vue.use(VueRouter);

const routes = [
  { path: '/', component: Home },
  { path: '/about', component: About },
  { path: '/schedule', component: Schedule },
  { path: '/news', component: News },
  {
    path: '/news/:slug',
    name: 'news.show',
    component: NewsItem
  },
  { path: '/contacts', component: Contacts },
  { path: '/questionnaire', component: FeedForm },
  { path: '/lecture-schedule', component: LectureSchedule },
];

const router = new VueRouter({
  mode: 'history',
  routes,
  scrollBehavior(to, from, savedPosition) {
    // Предотвращаем автоматический скролл при навигации
    if (savedPosition) {
      return savedPosition;
    } else {
      return { x: 0, y: 0 };
    }
  }
});

export default router;

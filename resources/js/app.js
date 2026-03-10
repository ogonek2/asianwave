require('./bootstrap');

window.Vue = require('vue').default;

import router from './router';

Vue.component('header-section', require('./components/HeaderSection.vue').default);
Vue.component('navigator-section', require('./components/Navigator.vue').default);
Vue.component('home-section', require('./components/Home.vue').default);
Vue.component('about-section', require('./components/About.vue').default);
Vue.component('schedule-section', require('./components/Schedule.vue').default);
Vue.component('contacts-section', require('./components/Contacts.vue').default);
Vue.component('news-section', require('./components/News.vue').default);
Vue.component('questionnaire-section', require('./components/FeedForm.vue').default);
Vue.component('lectureschedule-section', require('./components/LectureSchedule.vue').default);
Vue.component('footer-section', require('./components/elements/Footer.vue').default);
Vue.component('preloader-section', require('./components/Preloader.vue').default);

// Делаем глобальные данные реактивными
Vue.prototype.$appData = Vue.observable(window.__APP_DATA__ || {});

// Глобальная директива для lazy loading изображений (fallback для старых браузеров)
Vue.directive('lazy', {
    inserted(el) {
        // Проверяем поддержку IntersectionObserver
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                            observer.unobserve(img);
                        }
                    }
                });
            }, {
                rootMargin: '50px'
            });
            observer.observe(el);
        } else {
            // Fallback для старых браузеров - загружаем сразу
            const img = el;
            if (img.dataset.src) {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
            }
        }
    }
});

const app = new Vue({
    el: '#app',
    router,
    data: {
        showPreloader: true
    },
    created() {
        // Блокируем скролл при показе прелоадера
        document.body.style.overflow = 'hidden';
    },
    mounted() {
        // Прелоадер скроется автоматически через компонент или через максимум 6 секунд
        setTimeout(() => {
            if (this.showPreloader) {
                this.hidePreloader();
            }
        }, 6000);
    },
    methods: {
        hidePreloader() {
            this.showPreloader = false;
            document.body.style.overflow = '';
        }
    }
});
<template>
    <div>
        <section class="News-page pf cyber-razor-top bg-dark fg-white p-3">
            <div class="container">
                <div class="content">
                    <div v-if="news.length === 0" class="text empty-page" style="text-align: left; padding: 25px 0">
                        <h1 class="t-t-h">
                            НАЖАЛЬ ІНФОРМАЦІЯ ПОКИ ВІДСУТНЯ
                        </h1>
                        <p>
                            *Стежте за новинами у нашому <a
                                href="https://www.instagram.com/nice_guys_party_kyiv?igsh=OXd4N2l1aTBsNWRt"
                                target="_blank">інстаграмі</a> чи на <a href="/news">сайті</a>
                        </p>
                    </div>
                    <div v-else class="news-list-grid">
                        <div class="news-item" :class="{ 'first-item': index === 0 }" v-for="(item, index) in news"
                            :key="item.id">
                            <router-link :to="`/news/${item.url}`">
                                <div class="backdrop">
                                    <img v-if="item.banner" 
                                         :src="`/storage/${item.banner}`" 
                                         :alt="item.name"
                                         loading="lazy"
                                         @error="handleImageError($event, item)"
                                         @load="handleImageLoad">
                                    <div v-else class="banner-placeholder">
                                        <div class="placeholder-content">
                                            <span class="placeholder-icon">📰</span>
                                            <span class="placeholder-text">ASIAN WAVE</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-content">
                                    <h1>{{ item.name }}</h1>
                                </div>
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script>
export default {
    name: 'News',
    data() {
        return {
            news: []
        }
    },
    created() {
        // Делаем данные реактивными
        this.news = (window.__APP_DATA__ && window.__APP_DATA__.news) 
            ? window.__APP_DATA__.news 
            : [];
    },
    methods: {
        handleImageError(event, item) {
            // Если изображение не загрузилось, показываем заглушку
            const backdrop = event.target.closest('.backdrop');
            if (backdrop) {
                event.target.style.display = 'none';
                backdrop.innerHTML = `
                    <div class="banner-placeholder">
                        <div class="placeholder-content">
                            <span class="placeholder-icon">📰</span>
                            <span class="placeholder-text">ASIAN WAVE</span>
                        </div>
                    </div>
                `;
            }
        },
        handleImageLoad(event) {
            // Изображение успешно загружено
            event.target.style.opacity = '1';
        }
    }
}
</script>
<template>
    <section class="News-page-item pf cyber-razor-top fg-white p-3">
        <div class="news-bg-effects">
            <div class="news-grid-overlay"></div>
            <div class="news-scan-line"></div>
        </div>
        <div class="container">
            <div class="content">
                <div v-if="!newsItem" class="empty-state">
                    <div class="empty-terminal">
                        <div class="terminal-line">
                            <span class="prompt">$</span>
                            <span class="error-text">ERROR: News not found</span>
                        </div>
                        <div class="terminal-line">
                            <span class="prompt">></span>
                            <span class="info-text">
                                <router-link to="/news">Повернутися до новин</router-link>
                            </span>
                        </div>
                    </div>
                </div>

                <article v-else class="news-article">
                    <div class="article-header">
                        <div class="breadcrumb">
                            <router-link to="/">ГОЛОВНА</router-link>
                            <span class="separator">/</span>
                            <router-link to="/news">НОВИНИ</router-link>
                            <span class="separator">/</span>
                            <span class="current">{{ newsItem.name }}</span>
                        </div>
                        
                        <div class="article-meta">
                            <span class="meta-tag">NEWS</span>
                            <span class="meta-date">{{ formatDate(newsItem.created_at) }}</span>
                        </div>
                    </div>

                    <div class="article-hero">
                        <div class="hero-image">
                            <img v-if="newsItem.banner" 
                                 :src="`/storage/${newsItem.banner}`" 
                                 :alt="newsItem.name"
                                 loading="eager"
                                 @error="handleImageError($event)"
                                 @load="handleImageLoad">
                            <div v-else class="banner-placeholder">
                                <div class="placeholder-content">
                                    <span class="placeholder-icon">📰</span>
                                    <span class="placeholder-text">ASIAN WAVE</span>
                                </div>
                            </div>
                            <div class="image-overlay"></div>
                        </div>

                        <div class="hero-content">
                            <h1 class="article-title">{{ newsItem.name }}</h1>
                            <p class="article-excerpt" v-if="newsItem.description">{{ newsItem.description }}</p>
                        </div>
                    </div>

                    <div class="article-body">
                        <div class="article-content" v-html="newsItem.content"></div>
                    </div>

                    <div class="article-footer">
                        <router-link to="/news" class="back-link">
                            <button class="cyber-button-small bg-blue fg-white">
                                ← ПОВЕРНУТИСЬ ДО НОВИН
                                <span class="glitchtext">BACK</span>
                                <span class="tag fg-white">AW</span>
                            </button>
                        </router-link>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>

<script>
export default {
    name: 'NewsItem',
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
    computed: {
        newsItem() {
            const slug = this.$route && this.$route.params ? this.$route.params.slug : null
            if (!slug || !this.news.length) return null
            return this.news.find(n => n && n.url === slug) || null
        },
        title() {
            return this.newsItem ? this.newsItem.name : 'Новина не знайдена'
        }
    },
    methods: {
        formatDate(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            const months = ['січня', 'лютого', 'березня', 'квітня', 'травня', 'червня', 
                           'липня', 'серпня', 'вересня', 'жовтня', 'листопада', 'грудня'];
            return `${day} ${months[date.getMonth()]} ${year}`;
        },
        handleImageError(event) {
            // Если изображение не загрузилось, показываем заглушку
            const container = event.target.closest('.hero-image');
            if (container) {
                event.target.style.display = 'none';
                const placeholder = container.querySelector('.banner-placeholder');
                if (placeholder) {
                    placeholder.style.display = 'flex';
                }
            }
        },
        handleImageLoad(event) {
            // Изображение успешно загружено
            event.target.style.opacity = '1';
        }
    }
}
</script>

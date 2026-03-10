<template>
    <section class="News pf cyber-razor-top fg-white p-3">
        <div class="news-bg-effects">
            <div class="news-grid-overlay"></div>
            <div class="news-scan-line"></div>
        </div>
        <div class="container">
            <div class="content">
                <div class="section-header">
                    <div class="terminal-header">
                        <span class="prompt-symbol">$</span>
                        <span class="terminal-text">./news --load --latest</span>
                        <span class="cursor-blink">_</span>
                    </div>
                    <h1 class="section-title">
                        <span class="title-accent">[</span>
                        НОВИНИ
                        <span class="title-accent">]</span>
                    </h1>
                    <div class="title-underline"></div>
                </div>

                <div v-if="news.length === 0" class="empty-state">
                    <div class="empty-terminal">
                        <div class="terminal-line">
                            <span class="prompt">$</span>
                            <span class="error-text">ERROR: News data not found</span>
                        </div>
                        <div class="terminal-line">
                            <span class="prompt">></span>
                            <span class="info-text">Стежте за новинами у нашому 
                                <a href="https://www.instagram.com/nice_guys_party_kyiv?igsh=OXd4N2l1aTBsNWRt" target="_blank">інстаграмі</a> 
                                чи на <a href="/news">сайті</a>
                            </span>
                        </div>
                    </div>
                </div>

                <template v-else>
                    <div class="news-swiper-wrapper">
                        <div class="swiper news-swiper">
                            <div class="swiper-wrapper">
                                <router-link 
                                    v-for="(item, index) in news" 
                                    :key="item.id"
                                    :to="`/news/${item.url}`"
                                    class="swiper-slide news-card">
                                    <div class="card-border"></div>
                                    <div class="card-glow"></div>
                                    <div class="card-number">#{{ String(index + 1).padStart(2, '0') }}</div>
                                    
                                    <div class="card-image">
                                        <img v-if="item.banner" 
                                             :src="`/storage/${item.banner}`" 
                                             :alt="item.name"
                                             loading="lazy"
                                             @error="handleImageError($event, item)"
                                             @load="handleImageLoad">
                                        <div v-else class="banner-placeholder">
                                            <div class="placeholder-content">
                                                <span class="placeholder-icon">📰</span>
                                                <span class="placeholder-text">AW</span>
                                            </div>
                                        </div>
                                        <div class="image-overlay"></div>
                                        <div class="image-scan-effect"></div>
                                    </div>

                                    <div class="card-content">
                                        <div class="card-header">
                                            <span class="card-tag">NEWS</span>
                                            <span class="card-date">{{ formatDate(item.created_at) }}</span>
                                        </div>
                                        <h2 class="card-title">{{ item.name }}</h2>
                                        <p class="card-description" v-if="item.description">{{ item.description }}</p>
                                        <div class="card-footer">
                                            <span class="read-more">
                                                ЧИТАТИ
                                                <span class="arrow">→</span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="card-tech-lines">
                                        <div class="tech-line line-top"></div>
                                        <div class="tech-line line-right"></div>
                                        <div class="tech-line line-bottom"></div>
                                        <div class="tech-line line-left"></div>
                                    </div>
                                </router-link>
                            </div>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                    </div>

                    <div class="section-footer">
                        <router-link to="/news" class="more-news-link">
                            <button class="cyber-button-small bg-red fg-white">
                                ВСІ НОВИНИ
                                <span class="glitchtext">LOAD</span>
                                <span class="tag fg-white">→</span>
                            </button>
                        </router-link>
                    </div>
                </template>
            </div>
        </div>
    </section>
</template>

<script>
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

export default {
    name: 'News',
    data() {
        return {
            news: [],
            swiper: null
        }
    },
    created() {
        // Делаем данные реактивными
        this.news = (window.__APP_DATA__ && window.__APP_DATA__.news) 
            ? window.__APP_DATA__.news 
            : [];
    },
    mounted() {
        this.$nextTick(() => {
            this.initSwiper();
        });
    },
    updated() {
        this.$nextTick(() => {
            if (this.news.length > 0 && !this.swiper) {
                this.initSwiper();
            }
        });
    },
    beforeDestroy() {
        if (this.swiper) {
            this.swiper.destroy();
            this.swiper = null;
        }
    },
    methods: {
        initSwiper() {
            const swiperContainer = this.$el.querySelector('.news-swiper');
            if (swiperContainer && !this.swiper && this.news.length > 0) {
                this.swiper = new Swiper(swiperContainer, {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    loop: false,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: swiperContainer.querySelector('.swiper-pagination'),
                        clickable: true,
                    },
                    navigation: {
                        nextEl: swiperContainer.querySelector('.swiper-button-next'),
                        prevEl: swiperContainer.querySelector('.swiper-button-prev'),
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                        },
                        1024: {
                            slidesPerView: 3,
                            spaceBetween: 30,
                        },
                        1440: {
                            slidesPerView: 4,
                            spaceBetween: 30,
                        },
                    },
                });
            }
        },
        formatDate(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            return `${day}.${month}.${date.getFullYear()}`;
        },
        handleImageError(event, item) {
            // Если изображение не загрузилось, показываем заглушку
            const cardImage = event.target.closest('.card-image');
            if (cardImage) {
                event.target.style.display = 'none';
                const placeholder = cardImage.querySelector('.banner-placeholder');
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

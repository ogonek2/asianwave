<template>
    <section class="Organizers pf cyber-razor-top bg-dark fg-white p-3">
        <div class="container">
            <div v-if="organizers.length === 0" class="content">
                <div class="text empty-page" style="text-align: left; padding: 25px 0">
                    <h1 class="t-t-h">
                        НАЖАЛЬ ІНФОРМАЦІЯ ПОКИ ВІДСУТНЯ
                    </h1>
                    <p>
                        *Стежте за новинами у нашому <a
                            href="https://www.instagram.com/nice_guys_party_kyiv?igsh=OXd4N2l1aTBsNWRt"
                            target="_blank">інстаграмі</a> чи на <a href="/news">сайті</a>
                    </p>
                </div>
            </div>
            <div v-else class="content swiper-container">
                <div class="text">
                    <h1 class="t-t-h">
                        Організатори
                    </h1>
                </div>
                <div class="swiper-wrapper group-items">
                    <div class="item swiper-slide" v-for="(item, index) in organizers" :key="item.id">
                        <div class="avatar">
                            <img :src="`/storage/${item.avatar || item.photo || item.image || 'source/organizers/default.jpg'}`" 
                                 :alt="item.name || 'Організатор'"
                                 loading="lazy"
                                 @error="handleImageError"
                                 @load="handleImageLoad">
                        </div>
                        <div class="author-info">
                            <small><b>{{ item.role || 'Організатор' }}</b></small>
                            <h1 v-if="item.name">{{ item.name }}</h1>
                            <div class="about-tt" v-if="item.description">
                                <p v-html="item.description"></p>
                            </div>
                            <div class="sl" v-if="hasSocialLinks(item)">
                                <a v-if="getSocialLink(item, 'instagram')" :href="getSocialLink(item, 'instagram')" target="_blank">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                                <a v-if="getSocialLink(item, 'facebook')" :href="getSocialLink(item, 'facebook')" target="_blank">
                                    <i class="fa-brands fa-facebook"></i>
                                </a>
                                <a v-if="getSocialLink(item, 'pinterest')" :href="getSocialLink(item, 'pinterest')" target="_blank">
                                    <i class="fa-brands fa-pinterest"></i>
                                </a>
                                <a v-if="getSocialLink(item, 'twitter')" :href="getSocialLink(item, 'twitter')" target="_blank">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                                <a v-if="getSocialLink(item, 'linkedin')" :href="getSocialLink(item, 'linkedin')" target="_blank">
                                    <i class="fa-brands fa-linkedin"></i>
                                </a>
                                <a v-if="getSocialLink(item, 'tiktok')" :href="getSocialLink(item, 'tiktok')" target="_blank">
                                    <i class="fa-brands fa-tiktok"></i>
                                </a>
                                <a v-if="getSocialLink(item, 'youtube')" :href="getSocialLink(item, 'youtube')" target="_blank">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>
</template>


<script>
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

export default {
    name: 'Organizers',
    data() {
        return {
            organizers: [],
            swiper: null
        }
    },
    created() {
        // Делаем данные реактивными
        this.organizers = (window.__APP_DATA__ && window.__APP_DATA__.Organizers) 
            ? window.__APP_DATA__.Organizers 
            : [];
    },
    mounted() {
        if (this.organizers.length > 0) {
            this.$nextTick(() => {
                this.initSwiper();
            });
        }
    },
    watch: {
        organizers() {
            if (this.organizers.length > 0) {
                this.$nextTick(() => {
                    this.initSwiper();
                });
            }
        }
    },
    beforeDestroy() {
        if (this.swiper) {
            this.swiper.destroy();
        }
    },
    methods: {
        initSwiper() {
            const swiperContainer = this.$el.querySelector('.swiper-container');
            if (swiperContainer && !this.swiper) {
                this.swiper = new Swiper(swiperContainer, {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    pagination: {
                        el: swiperContainer.querySelector('.swiper-pagination'),
                        clickable: true,
                    },
                });
            }
        },
        getSocialLink(item, platform) {
            if (!item) return null;
            return item[platform] || item[`social_${platform}`] || item[`${platform}_link`] || null;
        },
        hasSocialLinks(item) {
            if (!item) return false;
            const platforms = ['instagram', 'facebook', 'pinterest', 'twitter', 'linkedin', 'tiktok', 'youtube'];
            return platforms.some(platform => this.getSocialLink(item, platform));
        },
        handleImageError(event) {
            // Обработка ошибок загрузки изображений
            event.target.style.display = 'none';
        },
        handleImageLoad(event) {
            // Изображение успешно загружено
            event.target.style.opacity = '1';
        }
    }
}
</script>
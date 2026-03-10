<template>
    <section class="Partners pf cyber-razor-top bg-dark fg-white p-3">
        <div class="container">
            <div class="content">
                <div class="text">
                    <h1 class="t-t-h">
                        Наші партнери
                    </h1>
                </div>
                <div v-if="partners.length === 0" class="text empty-page" style="text-align: left; padding: 25px 0">
                    <h1 class="t-t-h">
                        НАЖАЛЬ ІНФОРМАЦІЯ ПОКИ ВІДСУТНЯ
                    </h1>
                    <p>
                        *Стежте за новинами у нашому <a
                            href="https://www.instagram.com/nice_guys_party_kyiv?igsh=OXd4N2l1aTBsNWRt"
                            target="_blank">інстаграмі</a> чи на <a href="/news">сайті</a>
                    </p>
                </div>
                <div v-else class="elements">
                    <div class="element" v-for="(item, index) in partners" :key="item.id">
                        <img :src="`/storage/${item.banner || item.logo || 'source/partners/default.png'}`" 
                             :alt="item.name"
                             loading="lazy"
                             @error="handleImageError"
                             @load="handleImageLoad">
                        <div class="tt">
                            <h1 v-if="item.name">{{ item.name }}</h1>
                            <p v-if="item.description" v-html="item.description"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>
</template>


<script>
export default {
    name: 'Partners',
    data() {
        return {
            partners: []
        }
    },
    created() {
        // Делаем данные реактивными
        this.partners = (window.__APP_DATA__ && window.__APP_DATA__.Partners) 
            ? window.__APP_DATA__.Partners 
            : [];
    },
    methods: {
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
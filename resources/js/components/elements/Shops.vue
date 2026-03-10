<template>
    <section class="Shops pf cyber-razor-top bg-dark fg-white p-3">
        <div class="container">
            <div class="content">
                <div class="text">
                    <h1 class="t-t-h">
                        Магазини
                    </h1>
                </div>
                <div v-if="shops.length === 0" class="text empty-page" style="text-align: left; padding: 25px 0">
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
                    <div class="element" v-for="(item, index) in shops" :key="item.id">
                        <img :src="`/storage/${item.banner || 'source/partners/default.png'}`" 
                             :alt="item.name"
                             loading="lazy"
                             @error="handleImageError"
                             @load="handleImageLoad">
                        <div class="tt">
                            <h1 v-if="item.name">{{ item.name }}</h1>
                            <p v-if="item.description" v-html="item.description"></p>
                            <a v-if="item.link" :href="item.link" target="_blank" style="margin-top: 10px;">
                                <button class="cyber-button-small bg-blue fg-white">
                                    Перейти
                                    <span class="glitchtext">Вперед</span>
                                    <span class="tag fg-white">AW</span>
                                </button>
                            </a>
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
    name: 'Shops',
    data() {
        return {
            shops: []
        }
    },
    created() {
        // Делаем данные реактивными
        this.shops = (window.__APP_DATA__ && window.__APP_DATA__.Shops) 
            ? window.__APP_DATA__.Shops 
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
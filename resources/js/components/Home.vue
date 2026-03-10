<template>
    <div class="home-page">
        <Header />
        <News />
        <CTABlock 
            title="Дізнайся більше про фестиваль"
            description="Ознайомся з інформацією про організаторів, журі, партнерів та магазини"
            button-text="Інформація"
            to="/about"
            icon="fa-solid fa-info-circle"
            variant="default"
        />
        <About />
        <CTABlock 
            title="Подивись розклад заходів"
            description="Заплануй свій візит на фестиваль та не пропусти улюблені події"
            button-text="Переглянути розклад"
            to="/schedule"
            icon="fa-solid fa-calendar-days"
            variant="variant-alt"
        />
        <FormsGroup />
        <Partners />
        <CTABlock 
            title="Переглянь новини"
            description="Стеж за останніми подіями та анонсами фестивалю"
            button-text="Всі новини"
            to="/news"
            icon="fa-solid fa-newspaper"
            variant="default"
        />
        <Organizers />
        <CTABlock 
            title="Зв'яжись з нами"
            description="Маєш питання? Ми завжди на зв'язку!"
            button-text="Контакти"
            to="/contacts"
            icon="fa-solid fa-map-location-dot"
            variant="variant-alt"
        />
        <contacts-section></contacts-section>
        <Footer />
    </div>
</template>

<script>
import Header from './elements/Header.vue'
import About from './elements/About.vue'
import FormsGroup from './elements/FormsGroup.vue'
import News from './elements/News.vue';
import Partners from './elements/Partners.vue';
import Organizers from './elements/Organizers.vue';
import CTABlock from './elements/CTABlock.vue';
import Footer from './elements/Footer.vue';

export default {
    name: 'Home',
    components: {
        Header,
        About,
        FormsGroup,
        News,
        Partners,
        Organizers,
        CTABlock,
        Footer,
    }
}
</script>

<style scoped>
.home-page {
    position: relative;
    overflow-x: hidden;
}
</style>
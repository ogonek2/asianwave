<template>
    <section class="FormsGroup pf cyber-razor-top bg-dark fg-white p-3">
        <div class="container">
            <div class="content ">
                <div class="text">
                    <h1>Заявки на участь</h1>
                    <p>
                        Ви можете подати свою заявку на виступ тут:
                    </p>
                </div>
                <div v-if="forms.length === 0" class="text empty-page" style="text-align: left; padding: 25px 0">
                    <h1 class="t-t-h">
                        НАЖАЛЬ ІНФОРМАЦІЯ ПОКИ ВІДСУТНЯ
                    </h1>
                    <p>
                        *Стежте за новинами у нашому <a
                            href="https://www.instagram.com/nice_guys_party_kyiv?igsh=OXd4N2l1aTBsNWRt"
                            target="_blank">інстаграмі</a> чи на <a href="/news">сайті</a>
                    </p>
                </div>
                <div v-else class="group-items">
                    <div class="item" v-for="(item, index) in forms" :key="item.id">
                        <div class="card-border"></div>
                        <div class="card-glow"></div>
                        <div class="backdrop"></div>
                        <div class="card-tech-lines"></div>
                        <div class="el-text">
                            <h1 v-html="formatText(item.title)"></h1>
                            <a :href="item.link" style="margin-top: 10px;" target="_blank">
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
            <img class="back_img" src="/storage/source/persone/Picsart_25-03-28_21-58-08-094.png" alt="">
        </div>
    </section>
</template>

<script>
export default {
    name: 'FormsGroup',
    data() {
        return {
            forms: []
        }
    },
    created() {
        // Делаем данные реактивными
        this.forms = (window.__APP_DATA__ && window.__APP_DATA__.FormsParticipantsCategory) 
            ? window.__APP_DATA__.FormsParticipantsCategory 
            : [];
    },
    methods: {
        formatText(text) {
            if (!text) return '';
            return text.trim().replace(/\s+/g, '<br>');
        }
    }
}
</script>

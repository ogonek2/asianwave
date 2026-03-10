<template>
    <section class="Contacts pf cyber-razor-top fg-white p-3">
        <div class="news-bg-effects">
            <div class="news-grid-overlay"></div>
            <div class="news-scan-line"></div>
        </div>
        <div class="container">
            <div class="content">
                <div class="section-header">
                    <div class="terminal-header">
                        <span class="prompt-symbol">$</span>
                        <span class="terminal-text">./contacts --location --info</span>
                        <span class="cursor-blink">_</span>
                    </div>
                    <h1 class="section-title">
                        <span class="title-accent">[</span>
                        КОНТАКТИ
                        <span class="title-accent">]</span>
                    </h1>
                    <div class="title-underline"></div>
                </div>

                <div class="contacts-content-wrapper">
                    <div class="location-card">
                        <div class="card-border"></div>
                        <div class="card-glow"></div>
                        <div class="card-number">#01</div>
                        <div class="card-header">
                            <div class="card-tag">LOCATION</div>
                            <h2 class="card-title">ДЕ МИ ЗНАХОДИМОСЬ</h2>
                        </div>
                        <div class="card-content">
                            <p class="description">
                                <b>VOLUME Club та ПК "Росток" (вул. Гарматна, 26/2)</b>
                            </p>
                            <div class="map">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158.792827830795!2d30.432016400000002!3d50.4469632!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40d4cc3d0aa7a229%3A0x406626502f5d716d!2sVolume%20Club!5e0!3m2!1suk!2sua!4v1748435263111!5m2!1suk!2sua"
                                    style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <a href="https://maps.app.goo.gl/Nhu5FXpwJd5qce3P9" target="_blank" class="card-action">
                                <button class="cyber-button-small bg-blue fg-white">
                                    Подивитись на карті
                                    <span class="glitchtext">Вперед</span>
                                    <span class="tag fg-white">AW</span>
                                </button>
                            </a>
                        </div>
                        <div class="card-tech-lines">
                            <div class="tech-line line-top"></div>
                            <div class="tech-line line-right"></div>
                            <div class="tech-line line-bottom"></div>
                            <div class="tech-line line-left"></div>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="card-border"></div>
                        <div class="card-glow"></div>
                        <div class="card-number">#02</div>
                        <div class="card-header">
                            <div class="card-tag">CONTACTS</div>
                            <h2 class="card-title">Контактна інформація</h2>
                        </div>
                        <div class="card-content">
                            <p class="description">
                                Якщо у Вас виникли питання, ми вам допоможемо!
                            </p>
                            <div class="contacts-list">
                                <div class="contact-item">
                                    <div class="contact-header">
                                        <span class="contact-icon">📞</span>
                                        <h5>Організатор</h5>
                                    </div>
                                    <div class="contact-links">
                                        <a href="tel:0931490996">
                                            <i class="fa-solid fa-phone"></i> +38 (093) 149-09-96
                                        </a>
                                        <a href="tel:0674445567">
                                            <i class="fa-solid fa-phone"></i> +38 (067) 444-55-67
                                        </a>
                                        <a href="https://t.me/LinaNiceGuys" target="_blank">
                                            <i class="fa-brands fa-telegram"></i> LinaNiceGuys
                                        </a>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <div class="contact-header">
                                        <span class="contact-icon">💃</span>
                                        <h5>Танці</h5>
                                    </div>
                                    <div class="contact-links">
                                        <a href="tel:0936651236">
                                            <i class="fa-solid fa-phone"></i> +38 (093) 665-12-36
                                        </a>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <div class="contact-header">
                                        <span class="contact-icon">🎤</span>
                                        <h5>Вокал</h5>
                                    </div>
                                    <div class="contact-links">
                                        <a href="tel:0990750403">
                                            <i class="fa-solid fa-phone"></i> +38 (099) 075-04-03
                                        </a>
                                        <a href="https://t.me/annie_sweety" target="_blank">
                                            <i class="fa-brands fa-telegram"></i> annie_sweety
                                        </a>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <div class="contact-header">
                                        <span class="contact-icon">🎭</span>
                                        <h5>Косплей</h5>
                                    </div>
                                    <div class="contact-links">
                                        <a href="tel:0979975256">
                                            <i class="fa-solid fa-phone"></i> 0979975256
                                        </a>
                                        <a href="https://t.me/FD_Luna_D" target="_blank">
                                            <i class="fa-brands fa-telegram"></i> FD_Luna_D
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-tech-lines">
                            <div class="tech-line line-top"></div>
                            <div class="tech-line line-right"></div>
                            <div class="tech-line line-bottom"></div>
                            <div class="tech-line line-left"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
export default {
    name: 'Contacts',
}
</script>
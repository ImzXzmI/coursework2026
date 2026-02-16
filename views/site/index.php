<?php

/** @var yii\web\View $this */

$this->title = '';
?>
<div class="site-index">

<div class="hero-banner">
    <div class="hero-content">
        <h1 class="hero-title">
            Украшения, которые <span class="hero-accent">подчеркнут</span> твою индивидуальность
        </h1>
        <a href="/catalog" class="hero-button">
            Смотреть коллекцию
            <svg class="button-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 1L14 8L8 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M14 8H2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </a>
    </div>
</div>

<div id="carouselExampleDark"
     class="carousel carousel-dark carousel-fade slide chainmail-carousel"
     data-bs-ride="carousel">

    <!-- Индикаторы -->
    <div class="carousel-indicators chainmail-indicators">
        <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0"
                class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
    </div>

    <!-- Слайды -->
    <div class="carousel-inner chainmail-inner">

        <!-- Слайд 1 -->
        <div class="carousel-item active chainmail-item" data-bs-interval="3000">
            <img src="/web/img/chain1.jpg"
                 class="d-block w-100 chainmail-img"
                 alt="Кольчужные украшения">
            <div class="carousel-caption d-none d-md-block chainmail-caption">
                <!-- Вместо h1 используем p с классом textCar -->
                <p class="textCar">Кольчужные украшения</p>
                <!-- Вместо пустого или другого заголовка используем p -->
                <p class="textCarSub">Украшения созданные с помощью множества маленьких соединительных колечек.</p>
            </div>
        </div>

        <!-- Слайд 2 -->
        <div class="carousel-item chainmail-item" data-bs-interval="2000">
            <img src="/web/img/chain2.jpg"
                 class="d-block w-100 chainmail-img"
                 alt="Позвольте быть собой">
            <div class="carousel-caption d-none d-md-block chainmail-caption">
                <p class="textCar">Позвольте быть себе кем угодно</p>
                <p class="textCarSub">Каждое украшение поможет почувствовать себя принцессой.</p>
            </div>
        </div>

        <!-- Слайд 3 -->
        <div class="carousel-item chainmail-item" data-bs-interval="2000">
            <img src="/web/img/chain3.jpg"
                 class="d-block w-100 chainmail-img"
                 alt="Украшения на заказ">
            <div class="carousel-caption d-none d-md-block chainmail-caption">
                <p class="textCar">Украшения на заказ</p>
                <p class="textCarSub">Вы можете заказать уникальное украшение, которое в полной мере будет отражать вас.</p>
            </div>
        </div>

    </div>

    <!-- Кнопки управления -->
    <button class="carousel-control-prev chainmail-control"
            type="button"
            data-bs-target="#carouselExampleDark"
            data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Назад</span>
    </button>

    <button class="carousel-control-next chainmail-control"
            type="button"
            data-bs-target="#carouselExampleDark"
            data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Вперед</span>
    </button>
</div>


<div class="works-gallery" role="region" aria-labelledby="gallery-heading">
    <div class="gallery-header">
        <h2 class="gallery-title menu blck" id="gallery-heading">Галерея работ</h2>
        <p class="gallery-subtitle">Украшения ручной работы</p>
    </div>
    
    <div class="gallery-grid-asymmetric" role="list" aria-label="Коллекция украшений">
        <!-- Большая фотография слева -->
        <div class="gallery-item-large left-large" role="listitem">
            <div class="image-container" role="img" aria-label="Колье с натуральным жемчугом и серебром">
                <div class="gallery-image work-1"></div>
                <div class="image-overlay">
                    <!-- ИСПРАВЛЕНО: button заменен на a с ссылкой -->
                    <a href="/catalog/view?id=21" class="view-item-btn" aria-label="Посмотреть колье с жемчугом">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Средние фотографии в центре (колонка) -->
        <div class="gallery-column-center">
            <!-- Средняя фотография 1 -->
            <div class="gallery-item-medium top-medium" role="listitem">
                <div class="image-container" role="img" aria-label="Серьги с бриллиантами и белым золотом">
                    <div class="gallery-image work-2"></div>
                    <div class="image-overlay">
                        <!-- ИСПРАВЛЕНО: button заменен на a с ссылкой -->
                        <a href="/catalog/view?id=24" class="view-item-btn" aria-label="Посмотреть серьги с бриллиантами">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Средняя фотография 2 -->
            <div class="gallery-item-medium middle-medium" role="listitem">
                <div class="image-container" role="img" aria-label="Браслет из желтого золота с гравировкой">
                    <div class="gallery-image work-3"></div>
                    <div class="image-overlay">
                        <!-- ИСПРАВЛЕНО: button заменен на a с ссылкой -->
                        <a href="/catalog/view?id=23" class="view-item-btn" aria-label="Посмотреть золотой браслет">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Средняя фотография 3 -->
            <div class="gallery-item-medium bottom-medium" role="listitem">
                <div class="image-container" role="img" aria-label="Кольцо с сапфиром и платиной">
                    <div class="gallery-image work-4"></div>
                    <div class="image-overlay">
                        <!-- ИСПРАВЛЕНО: button заменен на a с ссылкой -->
                        <a href="/catalog/view?id=16" class="view-item-btn" aria-label="Посмотреть кольцо с сапфиром">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Большая фотография справа -->
        <div class="gallery-item-large right-large" role="listitem">
            <div class="image-container" role="img" aria-label="Комплект украшений из серебра и камней">
                <div class="gallery-image work-5"></div>
                <div class="image-overlay">
                    <!-- ИСПРАВЛЕНО: button заменен на a с ссылкой -->
                    <a href="/catalog/view?id=22" class="view-item-btn" aria-label="Посмотреть комплект украшений">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<br>

<div class="delivery-showcase">
    <h2>Доставка украшений</h2>
    <p class="subtitle">Быстро и надежно по всей России</p>
    
    <div class="delivery-grid">
        <div class="delivery-item">

            <h3>1-2 дня</h3>
            <p>Курьером по Москве и СПб</p>
        </div>
        
        <div class="delivery-item">
            <h3>от 250 ₽</h3>
            <p>Почта России 5-14 дней</p>
        </div>
        
        <div class="delivery-item">
            <h3>от 350 ₽</h3>
            <p>СДЭК 2-7 дней</p>
        </div>
        
        <div class="delivery-item">
            <h3>14 дней</h3>
            <p>На возврат</p>
        </div>
    </div>
    
    <div class="delivery-footer">
        <div class="delivery-free">

            <span>Бесплатно при заказе от <strong>5000 ₽</strong></span>
        </div>
        <div class="delivery-methods">
            <div class="delivery-method">Курьер</div>
            <div class="delivery-method">Почта</div>
            <div class="delivery-method">СДЭК</div>
        </div>
    </div>
</div>

<div class="warranty-section" role="region" aria-labelledby="warranty-heading">
    <div class="warranty-container">
        <h2 class="warranty-title menu" id="warranty-heading">Гарантия и обслуживание украшений</h2>
        
        <div class="warranty-grid">
            <!-- Гарантия на изделия -->
            <div class="warranty-card" role="article" aria-labelledby="warranty-coverage-heading">
                <div class="warranty-header">
                    <h3 class="warranty-card-title" id="warranty-coverage-heading">Гарантия на изделия</h3>
                    <div class="warranty-period">30 дней</div>
                </div>
                
                <div class="warranty-content">
                    <p class="warranty-card-description">Мы предоставляем 30-дневную гарантию на все наши украшения ручной работы. Гарантия покрывает производственные дефекты, проблемы с качеством материалов и конструкционные недостатки.</p>
                    
                    <div class="warranty-benefits">
                        <div class="benefit-item">
                            <div class="benefit-title">Включает:</div>
                            <p>Бесплатную проверку качества изделия, консультацию по правильному уходу за украшением и возможность возврата при обнаружении заводского брака.</p>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-title">В течение гарантийного срока:</div>
                            <p>Мы берем на себя все расходы по ремонту и восстановлению украшения.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Ремонт и восстановление -->
            <div class="warranty-card" role="article" aria-labelledby="repair-service-heading">
                <div class="warranty-header">
                    <h3 class="warranty-card-title" id="repair-service-heading">Ремонт и восстановление</h3>
                    <div class="warranty-service">Обслуживание</div>
                </div>
                
                <div class="warranty-content">
                    <p class="warranty-card-description">Мастер может починить ваше украшение в зависимости от характера повреждений. Мы работаем с различными типами повреждений и предлагаем профессиональное восстановление.</p>
                    
                    <div class="warranty-benefits">
                        <div class="benefit-item">
                            <div class="benefit-title">Выполняем:</div>
                            <p>Восстановление поврежденных колец плетения, замену деформированных элементов, чистку и полировку украшений, а также реставрацию сложных узоров.</p>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-title">Для каждого случая:</div>
                            <p>Мастер проводит диагностику и предлагает оптимальное решение по восстановлению.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Условия гарантии -->
        <div class="warranty-conditions" role="complementary" aria-labelledby="conditions-heading">
            <h3 class="conditions-title" id="conditions-heading">Условия гарантийного обслуживания</h3>
            
            <div class="conditions-grid">
                <div class="condition-card">
                    <h4 class="condition-title">Что покрывается гарантией</h4>
                    <div class="condition-content">
                        <p>Разрыв плетения при нормальной эксплуатации, дефекты материалов, проблемы с застежками и креплениями, а также любые производственные недочеты.</p>
                        <p>Гарантия действует при соблюдении правил эксплуатации и хранения украшения.</p>
                    </div>
                </div>
                
                <div class="condition-card">
                    <h4 class="condition-title">Послегарантийное обслуживание</h4>
                    <div class="condition-content">
                        <p>После окончания гарантийного срока мы продолжаем обслуживать ваши украшения. Мастер оценивает степень повреждения и стоимость ремонта индивидуально.</p>
                        <p>Мы используем оригинальные материалы и сохраняем стиль авторского исполнения при всех видах ремонта.</p>
                    </div>
                </div>
            </div>
        </div>
        
<!-- Контактная информация -->
<div class="warranty-contact" role="complementary" aria-labelledby="contact-heading">
    <div class="contact-header">
        <h3 class="contact-title" id="contact-heading">Контактная информация</h3>
        <p class="contact-subtitle">По всем вопросам гарантии и ремонта обращайтесь к нашему мастеру</p>
    </div>
    
    <div class="contact-details">
        <div class="contact-method">
            <div class="contact-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                </svg>
            </div>
            <div class="contact-info">
                <div class="contact-label">Телефон</div>
                <a href="tel:+79991234567" class="contact-value">+7 (999) 123-45-67</a>
            </div>
        </div>
        
        <div class="contact-method">
            <div class="contact-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741zM1 11.105l4.708-2.897L1 5.383v5.722z"/>
                </svg>
            </div>
            <div class="contact-info">
                <div class="contact-label">Email</div>
                <a href="mailto:warranty@imxmi.ru" class="contact-value">warranty@imxmi.ru</a>
            </div>
        </div>
        
        <div class="contact-method">
            <div class="contact-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2z"/>
                    <path d="M8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/>
                </svg>
            </div>
            <div class="contact-info">
                <div class="contact-label">Telegram</div>
                <a href="https://t.me/imxmi_warranty" class="contact-value">@imxmi_warranty</a>
            </div>
        </div>
    </div>
    
    <div class="contact-hours">
        <div class="hours-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
            </svg>
        </div>
        <div class="hours-info">
            <div class="hours-label">Время работы мастера</div>
            <div class="hours-value">Пн-Пт: 10:00 - 20ы:00<br>Сб: 11:00 - 16:00<br>Вс: выходной</div>
        </div>
    </div>
    
    <div class="contact-note">
        <p class="note-text">Для оформления гарантийного случая или ремонта необходимо предоставить чек или номер заказа. Ответ на обращение поступает в течение 24 часов в рабочее время.</p>
    </div>
</div>
    </div>
</div>

 




</div>

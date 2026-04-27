<div class="about-task">
    <div class="about-task__content">
        <div class="about-task__loading-box">
            <img class="about-task__loading" src="{{ asset('/dist/images/loading.svg') }}" alt="loading" />
        </div>
        <div class="about-task__info">
            <div class="about-task__info-content">
                <h2 class="mb-2">О Сделке</h2>
                <div class="about-task__info-box">
                    <p class="about-task__info-name">Наименование</p>
                    <p id="about-task__name"></p>
                </div>
                <div class="about-task__info-box">
                    <p class="about-task__info-name">Сумма</p>
                    <p id="about-task__summa"></p>
                </div>
                <div class="about-task__info-box">
                    <p class="about-task__info-name">Статус</p>
                    <p class="about-task__info-status" id="about-task__status"></p>
                </div>
                <div class="about-task__info-box">
                    <p class="about-task__info-name">Клиент</p>
                    <p id="about-task__client"></p>
                </div>
                <div class="about-task__info-box">
                    <p class="about-task__info-name">Дата создания</p>
                    <p id="about-task__date"></p>
                </div>
            </div>
        </div>
        <div class="about-task__comments">
            <form class="form-default" method="POST" accept="" novalidate>
                <input class="" type="text" placeholder="Оставьте комментарий" disabled>
            </form>
        </div>
    </div>
</div>
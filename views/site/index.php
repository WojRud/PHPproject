<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Projekt PHP – Yii2';
?>
<div class="site-index">

    <div class="text-center text-white p-5 mb-5 rounded shadow"
         style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
        <h1 class="display-2 fw-bold mb-3" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.7);">
            Moja Aplikacja w Yii2 z mini formularzem
        </h1>
        <p class="lead fs-4 mb-4">
            Projekt Wojciech Rudol Informatyka semestr 6 - Aplikacje mobilne i platformy internetowe - Zaocznie
        </p>
        <?= Html::a(
            'Zobacz stronę Projekt',
            ['/site/project'],
            [
                'class' => 'btn btn-success btn-lg px-5 py-3 fw-bold',
                'style' => 'font-size:1.3rem; border-radius:50px; box-shadow:0 4px 12px rgba(0,0,0,0.5); transition:0.3s;'
            ]
        ) ?>
    </div>

    <style>
    .btn-success:hover {
        background-color: #198754 !important;
        transform: scale(1.08);
        box-shadow: 0 6px 18px rgba(0,0,0,0.6);
    }
    </style>


    <div class="body-content mt-5">
        <h2 class="text-center mb-4">Co zawiera aplikacja?</h2>
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">Framework Yii2</h5>
                        <p class="card-text">Projekt został oparty na Yii2 – nowoczesnym frameworku PHP, który pozwala szybko tworzyć aplikacje webowe.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">Nowa podstrona</h5>
                        <p class="card-text">Dodałem własną podstronę <b>Projekt</b> z formularzem, gdzie użytkownik może wpisać swoje imię i otrzymać powitanie.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">Personalizacja</h5>
                        <p class="card-text">Zmieniłem layout, treści i dodałem nowe widoki – aplikacja nie wygląda już jak domyślny szablon Yii.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

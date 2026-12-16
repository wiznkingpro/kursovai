<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\FashionModel;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@backstage.test'],
            [
                'name' => 'Admin Backstage',
                'password' => Hash::make('password123'),
            ]
        );

        $articles = [
            [
                'title' => 'Новый альбом 9mice снова взорвёт интернет',
                'slug' => '9mice-new-album-9mm',
                'category' => 'Мода',
                'image' => '/assets/img/photo_2025-10-10_01-58-27.jpg',
                'excerpt' => '9mice обожает ломать вещи. Он ломает границы жанров, языковые барьеры — и заодно свой компьютер. Его новый альбом «9mm» выходит совсем скоро.',
                'content' => "9MICE — Честно говоря, с этим проектом я действительно пытался избавиться ото всех своих страхов показаться пошлым, поэтому у меня тут куча разных жанров.\n\n.backstage — Это не рэп-альбом?\n\n9MICE — Это мой самый первый альбом, где у меня вообще нет определённого жанра. Там очень много личного. Я повзрослел — и хочу, чтобы мои фанаты росли вместе с ним.",
                'authors' => [
                    'Текст' => 'Иззи Капулонг',
                    'Фотография' => 'Леанда Хелер',
                    'Стилист' => 'Кортни МакУильямс',
                    'Визажист' => 'Венера Эрмитант',
                ],
                'is_featured' => true,
                'published_at' => now(),
            ],
            [
                'title' => '9mice: когда музыка становится стилем',
                'slug' => '9mice-music-becomes-style',
                'category' => 'Мода',
                'image' => '/assets/img/photo_2025-12-01_21-20-34.jpg',
                'excerpt' => 'Рэпер 9mice не только ломает музыкальные границы, но и формирует новый визуальный код поколения. Его образ — смесь хаотичного уличного стиля, винтажных принтов и DIY-эстетики.',
                'content' => 'В преддверии выхода альбома «9mm» мы разбираем, как его музыка влияет на моду от Москвы до Сеула. Винтажные вещи, кастомные детали и отказ от глянцевых клише стали новой базой.',
                'authors' => ['Текст' => 'Редакция .backstage'],
                'is_featured' => false,
                'published_at' => now()->subHours(2),
            ],
            [
                'title' => 'Balenciaga представляет коллекцию haute couture осень-2025',
                'slug' => 'balenciaga-haute-couture-2025',
                'category' => 'Мода',
                'image' => '/assets/img/00006-balenciaga-resort-2025-credit-gorunway.webp',
                'excerpt' => 'Демна Гвасалия удивила публику показом в заброшенном ангаре под Парижем. Коллекция сочетает архитектурные силуэты с технологичными тканями.',
                'content' => 'Коллекция подчёркивает тренд на «умную моду», объединяя жёсткую геометрию плеч с переработанными высокотехнологичными материалами.',
                'authors' => ['Текст' => 'Иззи Капулонг'],
                'is_featured' => false,
                'published_at' => now()->subHours(5),
            ],
            [
                'title' => 'Возвращение 2000-х: почему low-rise и логомания снова в тренде',
                'slug' => 'return-of-2000s-y2k',
                'category' => 'Мода',
                'image' => '/assets/img/LFW-mobile-street-style-.jpg',
                'excerpt' => 'Молодёжь возвращается к эстетике Y2K — но с осознанным подходом. Винтажные вещи и переработанные материалы делают ностальгию устойчивой.',
                'content' => 'Эстетика нулевых перестала быть просто копированием архивов: сегодня дизайнеры переосмысляют заниженную талию и деним через призму апсайклинга.',
                'authors' => ['Текст' => 'Редакция .backstage'],
                'is_featured' => false,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Стиль улиц Токио: от Harajuku до Shibuya в 2025 году',
                'slug' => 'tokyo-street-style-2025',
                'category' => 'Мода',
                'image' => '/assets/img/tokyo-fashion-vogue.webp',
                'excerpt' => 'Японская уличная культура продолжает влиять на мировую моду. Слои, контрастные текстуры и гендерно-нейтральные решения — главные маркеры нового сезона.',
                'content' => 'Многослойность и смешение авангардных локальных марок с архивным люксом определяют облик современного Токио.',
                'authors' => ['Фотография' => 'Леанда Хелер'],
                'is_featured' => false,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Очки как акцент: 5 брендов, которые стоит знать в этом сезоне',
                'slug' => 'glasses-as-accent-5-brands',
                'category' => 'Мода',
                'image' => '/assets/img/gettyimages-1696710643-2048x2048.jpg',
                'excerpt' => 'От авангардных форм до минималистичных оправ — аксессуары становятся центром образа. Особенно в коллаборациях с артистами.',
                'content' => 'Футуристичные оправы без диоптрий и узкие спортивные силуэты окончательно закрепились как главный аксессуар сезона.',
                'authors' => ['Стилист' => 'Кортни МакУильямс'],
                'is_featured' => false,
                'published_at' => now()->subDays(3),
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }

        $models = [
            ['name' => 'Ivan Volkov', 'height' => '6\'1"', 'weight' => '60kg', 'main_image' => '/assets/img/mdcselects_ivanvolkov03.jpg', 'gallery' => ['/assets/img/mdcselects_ivanvolkov03.jpg']],
            ['name' => 'Rosa Martinez', 'height' => '5\'11"', 'weight' => '54kg', 'main_image' => '/assets/img/main_rose_brianna_capozzi_2.jpg', 'gallery' => ['/assets/img/main_rose_brianna_capozzi_2.jpg']],
            ['name' => 'Alex Mercer', 'height' => '6\'2"', 'weight' => '64kg', 'main_image' => '/assets/img/alex-hm.jpg', 'gallery' => ['/assets/img/alex-hm.jpg']],
            ['name' => 'Luka Vance', 'height' => '6\'0"', 'weight' => '59kg', 'main_image' => '/assets/img/PFW-HP-.jpg', 'gallery' => ['/assets/img/PFW-HP-.jpg']],
        ];

        foreach ($models as $model) {
            FashionModel::firstOrCreate(['name' => $model['name']], $model);
        }

        $products = [
            [
                'name' => '.backstage Issue #1',
                'slug' => 'backstage-issue-1',
                'category' => 'magazines',
                'price' => 100,
                'image' => '/assets/img/Group23.png',
                'description' => 'Коллекционный печатный выпуск журнала .backstage magazine с эксклюзивными съёмками.',
                'specs' => ['Страниц' => '240', 'Бумага' => 'Мелованная матовая 170 г/м²'],
            ],
            [
                'name' => '.backstage Issue #2',
                'slug' => 'backstage-issue-2',
                'category' => 'magazines',
                'price' => 100,
                'image' => '/assets/img/Group24.png',
                'description' => 'Специальный выпуск, посвящённый независимой музыкальной сцене и новой волне моды.',
                'specs' => ['Страниц' => '260', 'Тираж' => '500 экземпляров'],
            ],
            [
                'name' => 'Paris let me die',
                'slug' => 'paris-let-me-die',
                'category' => 'clothes',
                'price' => 900,
                'image' => '/assets/img/A423.png',
                'description' => 'Футболка «Paris let me die» — не просто одежда, а артефакт эпохи. Созданная вручную в ателье на Монмартре.',
                'specs' => ['Хлопок' => '100% (GOTS-сертифицированный)', 'Сделано' => 'Вручную в Италии', 'Тираж' => '99 экземпляров'],
                'story' => 'Париж был моим убежищем, но и местом внутреннего кризиса. Эта фраза родилась на стене в Ле-Маре.',
            ],
            [
                'name' => 'Paris model',
                'slug' => 'paris-model',
                'category' => 'clothes',
                'price' => 900,
                'image' => '/assets/img/A425.png',
                'description' => 'Лимитированная футболка с архивным принтом бэкстейджа парижской недели моды.',
                'specs' => ['Хлопок' => '100% плотный джерси', 'Сделано' => 'Италия', 'Тираж' => '99 экземпляров'],
                'story' => 'Вдохновлено закулисьем закрытых показов в Париже.',
            ],
            [
                'name' => 'Love and hate',
                'slug' => 'love-and-hate',
                'category' => 'clothes',
                'price' => 900,
                'image' => '/assets/img/A428.png',
                'description' => 'Двухсторонняя ручная шелкография с эффектом состаривания ткани.',
                'specs' => ['Хлопок' => '100% органический', 'Сделано' => 'Италия', 'Тираж' => '99 экземпляров'],
                'story' => 'Контраст эмоций в современной уличной культуре.',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}

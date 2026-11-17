<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Developer;
use App\Models\Genre;
use App\Models\Game;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Разработчики
        $cdpr = Developer::create([
            'name' => 'CD Projekt RED',
            'slug' => 'cd-projekt-red',
            'country' => 'Польша',
            'founded_year' => 2002,
            'description' => 'Польская компания-разработчик компьютерных игр, известная сериями «Ведьмак» и «Cyberpunk 2077».',
        ]);

        $fromSoft = Developer::create([
            'name' => 'FromSoftware',
            'slug' => 'fromsoftware',
            'country' => 'Япония',
            'founded_year' => 1986,
            'description' => 'Японская студия, родоначальник жанра souls-like, создатели серии Dark Souls, Bloodborne и Elden Ring.',
        ]);

        $valve = Developer::create([
            'name' => 'Valve',
            'slug' => 'valve',
            'country' => 'США',
            'founded_year' => 1996,
            'description' => 'Американская компания, разработчик культовых игр Half-Life, Portal, Counter-Strike и создатель сервиса Steam.',
        ]);

        $larian = Developer::create([
            'name' => 'Larian Studios',
            'slug' => 'larian-studios',
            'country' => 'Бельгия',
            'founded_year' => 1996,
            'description' => 'Бельгийская студия, создавшая вселенную Divinity и триумфальную RPG Baldur’s Gate 3.',
        ]);

        $bethesda = Developer::create([
            'name' => 'Bethesda Game Studios',
            'slug' => 'bethesda',
            'country' => 'США',
            'founded_year' => 2001,
            'description' => 'Разработчик эпических ролевых игр серий The Elder Scrolls и Fallout.',
        ]);

        // 2. Жанры
        $rpg = Genre::create(['name' => 'RPG', 'slug' => 'rpg']);
        $action = Genre::create(['name' => 'Экшен', 'slug' => 'action']);
        $shooter = Genre::create(['name' => 'Шутер', 'slug' => 'shooter']);
        $openWorld = Genre::create(['name' => 'Открытый мир', 'slug' => 'open-world']);
        $souls = Genre::create(['name' => 'Соулслайк', 'slug' => 'souls-like']);
        $strategy = Genre::create(['name' => 'Пошаговая стратегия', 'slug' => 'turn-based']);
        $cyberpunk = Genre::create(['name' => 'Киберпанк', 'slug' => 'cyberpunk']);

        // 3. Игры
        // Ведьмак 3
        $witcher = Game::create([
            'developer_id' => $cdpr->id,
            'title' => 'Ведьмак 3: Дикая Охота',
            'slug' => 'the-witcher-3-wild-hunt',
            'description' => 'Грандиозная ролевая игра в открытом мире по мотивам вселенной Анджея Сапковского. Играйте за Геральта из Ривии, профессионального охотника на чудовищ.',
            'price' => 1199.00,
            'release_year' => 2015,
            'rating' => 4.95,
            'is_published' => true,
        ]);
        $witcher->genres()->attach([$rpg->id, $action->id, $openWorld->id]);
        $witcher->comments()->create([
            'author_name' => 'Алексей',
            'content' => 'Абсолютный шедевр игровой индустрии. Музыка, сюжет и атмосфера непревзойдённые.',
        ]);
        $witcher->comments()->create([
            'author_name' => 'Михаил',
            'content' => 'Дополнение «Кровь и Вино» вообще ощущается как отдельная полноценная игра!',
        ]);

        // Cyberpunk 2077
        $cyber = Game::create([
            'developer_id' => $cdpr->id,
            'title' => 'Cyberpunk 2077',
            'slug' => 'cyberpunk-2077',
            'description' => 'Приключенческая ролевая игра в мегаполисе Найт-Сити, где власть, роскошь и модификации тела ценятся выше всего.',
            'price' => 1999.00,
            'release_year' => 2020,
            'rating' => 4.70,
            'is_published' => true,
        ]);
        $cyber->genres()->attach([$rpg->id, $action->id, $openWorld->id, $cyberpunk->id]);
        $cyber->comments()->create([
            'author_name' => 'Виктор',
            'content' => 'После обновления 2.0 и выхода Phantom Liberty игра раскрылась на все 100%.',
        ]);

        // Elden Ring
        $elden = Game::create([
            'developer_id' => $fromSoft->id,
            'title' => 'Elden Ring',
            'slug' => 'elden-ring',
            'description' => 'Фэнтезийный экшен-RPG в грандиозном Междуземье от Хидэтаки Миядзаки и Джорджа Р. Р. Мартина.',
            'price' => 2499.00,
            'release_year' => 2022,
            'rating' => 4.90,
            'is_published' => true,
        ]);
        $elden->genres()->attach([$rpg->id, $action->id, $openWorld->id, $souls->id]);
        $elden->comments()->create([
            'author_name' => 'Дмитрий',
            'content' => 'Потрясающий масштаб исследований и безупречная боевая система.',
        ]);

        // Baldur's Gate 3
        $bg3 = Game::create([
            'developer_id' => $larian->id,
            'title' => 'Baldur’s Gate 3',
            'slug' => 'baldurs-gate-3',
            'description' => 'Партийная ролевая игра нового поколения по правилам Dungeons & Dragons с невероятной свободой выбора.',
            'price' => 1999.00,
            'release_year' => 2023,
            'rating' => 4.98,
            'is_published' => true,
        ]);
        $bg3->genres()->attach([$rpg->id, $strategy->id]);
        $bg3->comments()->create([
            'author_name' => 'Анна',
            'content' => 'Лучшая партийная RPG за последние 15 лет. Персонажи прописаны изумительно.',
        ]);

        // Half-Life: Alyx
        $alyx = Game::create([
            'developer_id' => $valve->id,
            'title' => 'Half-Life: Alyx',
            'slug' => 'half-life-alyx',
            'description' => 'Возвращение Valve во вселенную Half-Life. История невозможной борьбы с Альянсом в Сити 17.',
            'price' => 1900.00,
            'release_year' => 2020,
            'rating' => 4.88,
            'is_published' => true,
        ]);
        $alyx->genres()->attach([$shooter->id, $action->id]);
        $alyx->comments()->create([
            'author_name' => 'Сергей',
            'content' => 'Главный аргумент для покупки VR-шлема. Финал потряс до глубины души.',
        ]);

        // Черновик (для проверки scopePublished)
        $draft = Game::create([
            'developer_id' => $bethesda->id,
            'title' => 'The Elder Scrolls VI (В разработке)',
            'slug' => 'the-elder-scrolls-vi',
            'description' => 'Следующая глава легендарной ролевой саги от Bethesda Game Studios.',
            'price' => 0.00,
            'release_year' => 2027,
            'rating' => 5.0,
            'is_published' => false,
        ]);
        $draft->genres()->attach([$rpg->id, $openWorld->id]);

        // Комментарий к разработчику (демонстрация полиморфизма к разным моделям)
        $valve->comments()->create([
            'author_name' => 'ГейбФан',
            'content' => 'Спасибо за Steam и Half-Life!',
        ]);
    }
}

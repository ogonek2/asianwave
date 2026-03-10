<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Facades\Image;

class NewsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $newsItems = [
            [
                'name' => 'ASIAN WAVE 2025 - Великий анонс фестивалю!',
                'title' => 'ASIAN WAVE 2025 - Великий анонс фестивалю!',
                'description' => 'Перші подробиці про найбільший фестиваль аніме та косплею в Україні',
                'content' => '<p>Ми з гордістю анонсуємо ASIAN WAVE 2025 - дводенний фестиваль для поціновувачів аніме та косплею, азіатської культури та гік тусовок. На вас чекає незабутня подія з насиченою програмою, зірками та безліччю активностей!</p><p>Дата проведення: скоро стане відомою! Стежте за новинами на нашому сайті та в соціальних мережах.</p>',
                'banner' => 'https://images.unsplash.com/photo-1578632767115-351597cf2477?w=1200&h=600&fit=crop',
            ],
            [
                'name' => 'Оголошення конкурсів косплею та виступів',
                'title' => 'Оголошення конкурсів косплею та виступів',
                'description' => 'Реєстрація на участь у конкурсах та виступах вже відкрита!',
                'content' => '<p>ASIAN WAVE 2025 запрошує всіх охочих взяти участь у наших конкурсах та виступах!</p><p><strong>Косплей дефіле:</strong> покажи свій найкращий образ улюбленого персонажа!</p><p><strong>K-POP кавер денс:</strong> продемонструй свої танцювальні навички!</p><p><strong>Вокальні виступи:</strong> співай пісні з аніме та K-POP!</p><p>Подавай заявку вже зараз через форму на сайті!</p>',
                'banner' => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=1200&h=600&fit=crop',
            ],
            [
                'name' => 'Розкриваємо деталі програми фестивалю',
                'title' => 'Розкриваємо деталі програми фестивалю',
                'description' => 'Що чекає відвідувачів на ASIAN WAVE 2025?',
                'content' => '<p>ASIAN WAVE 2025 пропонує насичену програму для всіх гостей:</p><ul><li>🎭 Косплей дефіле та конкурси</li><li>🎤 K-POP виступи та танцювальні шоу</li><li>🎮 Аркадні автомати та ігри</li><li>📸 Фотозони в стилі улюблених аніме</li><li>🛍️ Ярмарок з аніме-мерчем</li><li>🎓 Лекції та майстер-класи</li><li>🎵 Жива музика та дискотека</li></ul><p>І це ще не все! Стеж за оновленнями!</p>',
                'banner' => 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=1200&h=600&fit=crop',
            ],
            [
                'name' => 'Партнери та спонсори фестивалю',
                'title' => 'Партнери та спонсори фестивалю',
                'description' => 'Хто допомагає зробити ASIAN WAVE 2025 незабутнім',
                'content' => '<p>Ми вдячні нашим партнерам та спонсорам, які підтримують ASIAN WAVE 2025!</p><p>Завдяки їх підтримці ми можемо організувати такий масштабний та якісний фестиваль для всіх поціновувачів аніме культури в Україні.</p><p>Якщо ви хочете стати партнером або спонсором нашого фестивалю, зв\'яжіться з нами через контактну форму!</p>',
                'banner' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1200&h=600&fit=crop',
            ],
            [
                'name' => 'Як дістатися до фестивалю: детальна інструкція',
                'title' => 'Як дістатися до фестивалю: детальна інструкція',
                'description' => 'Всі способи дістатися до VOLUME Club та ПК "Росток"',
                'content' => '<p><strong>Адреса:</strong> VOLUME Club та ПК "Росток" (вул. Гарматна, 26/2, Київ)</p><p><strong>Як дістатися:</strong></p><ul><li>🚇 Найближча станція метро: Арсенальна (5 хвилин пішки)</li><li>🚌 Автобуси: 24, 55, 114</li><li>🚗 Автомобілем: є парковка біля клубу</li></ul><p>Переглянь локацію на Google Maps прямо з сайту або скористайся навігатором!</p>',
                'banner' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1200&h=600&fit=crop',
            ],
            [
                'name' => 'Програма лекцій та майстер-класів',
                'title' => 'Програма лекцій та майстер-класів',
                'description' => 'Навчись чомусь новому на ASIAN WAVE 2025',
                'content' => '<p>ASIAN WAVE 2025 - це не тільки розваги, а й можливість навчитися чомусь новому!</p><p><strong>Лекції та майстер-класи:</strong></p><ul><li>🎨 Майстер-клас з косплею та створення костюмів</li><li>💄 Грим у стилі аніме персонажів</li><li>📸 Фотосесії та портретна зйомка</li><li>🎵 Вокальні майстер-класи</li><li>💃 Танцювальні воркшопи</li></ul><p>Розклад лекцій буде опублікований ближче до дати фестивалю!</p>',
                'banner' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1200&h=600&fit=crop',
            ],
            [
                'name' => 'Ярмарок аніме-мерчу: що буде на продаж',
                'title' => 'Ярмарок аніме-мерчу: що буде на продаж',
                'description' => 'Знайдіть улюблений мерч на ярмарку ASIAN WAVE 2025',
                'content' => '<p>Ярмарок ASIAN WAVE 2025 об\'єднує найкращі магазини та майстрів, які пропонують якісний аніме-мерч!</p><p><strong>Що можна знайти:</strong></p><ul><li>🎭 Косплей костюми та аксесуари</li><li>🎁 Фігурки та іграшки</li><li>👕 Футболки та одяг з принтами</li><li>📚 Манга та комікси</li><li>🎨 Арт-принти та постеры</li><li>🔑 Ключники та аксесуари</li><li>🎮 Ігрові аксесуари</li></ul><p>Приготуй бюджет для ярмарку! 😉</p>',
                'banner' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?w=1200&h=600&fit=crop',
            ],
            [
                'name' => 'Правила та рекомендації для відвідувачів',
                'title' => 'Правила та рекомендації для відвідувачів',
                'description' => 'Що потрібно знати перед відвідуванням ASIAN WAVE 2025',
                'content' => '<p>Щоб ваше відвідування фестивалю було максимально комфортним, ознайомтеся з правилами:</p><p><strong>Для косплеерів:</strong></p><ul><li>✅ Будьте обережні з великими реквізитами</li><li>✅ Перевірте, що ваш костюм зручний для довгого перебування</li><li>✅ Дотримуйтесь правил безпеки</li></ul><p><strong>Загальні рекомендації:</strong></p><ul><li>📸 Поважайте приватність інших</li><li>🤝 Будьте ввічливі та дружні</li><li>💰 Не забудьте готівку для ярмарку</li><li>📱 Зарядте телефон для фото</li></ul>',
                'banner' => 'https://images.unsplash.com/photo-1478147427282-58a87a120781?w=1200&h=600&fit=crop',
            ],
        ];

        foreach ($newsItems as $item) {
            $url = News::generateHref($item['title']);
            
            // Загружаем баннер с Unsplash
            $bannerPath = $this->downloadBanner($item['banner']);
            
            News::create([
                'name' => $item['name'],
                'title' => $item['title'],
                'url' => $url,
                'description' => $item['description'],
                'banner' => $bannerPath,
                'content' => $item['content'],
            ]);
        }
    }

    /**
     * Загрузить и сохранить баннер с URL
     *
     * @param string $imageUrl
     * @return string|null
     */
    private function downloadBanner($imageUrl)
    {
        try {
            // Скачиваем изображение
            $response = Http::timeout(30)->get($imageUrl);
            
            if (!$response->successful()) {
                return null;
            }

            $imageData = $response->body();
            
            // Создаем директорию если её нет
            $fullDir = storage_path('app/public/news');
            if (!file_exists($fullDir)) {
                mkdir($fullDir, 0755, true);
            }

            // Обрабатываем изображение через Intervention Image
            $img = Image::make($imageData);
            
            $img->resize(1920, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $fileName = uniqid() . '.webp';
            $compressedPath = 'news/' . $fileName;
            
            // Сохраняем в формате WebP
            $img->encode('webp', 80)->save(storage_path('app/public/' . $compressedPath));
            
            return $compressedPath;
        } catch (\Exception $e) {
            // Если не удалось загрузить, возвращаем null
            \Log::warning("Failed to download banner: {$e->getMessage()}");
            return null;
        }
    }
}
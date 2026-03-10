<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'banner',
        'title',
        'description',
        'content',
        'url',
        'published_at', // Добавляем для автоматической установки текущего времени
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($News) {
            if (empty($News->url)) {
                $News->url = self::generateHref($News->title);
            }
            
            // Автоматически устанавливаем published_at на текущее время при сохранении
            // чтобы новость публиковалась сразу, без таймера планирования
            // Проверяем наличие поля published_at в таблице
            if (Schema::hasColumn($News->getTable(), 'published_at')) {
                // Если published_at установлено на будущее, устанавливаем на текущее время
                if (isset($News->published_at) && $News->published_at) {
                    try {
                        $publishedTime = is_string($News->published_at) 
                            ? strtotime($News->published_at) 
                            : $News->published_at->timestamp;
                        
                        if ($publishedTime > time()) {
                            $News->published_at = now();
                        }
                    } catch (\Exception $e) {
                        // Если ошибка, просто устанавливаем текущее время
                        $News->published_at = now();
                    }
                } else {
                    // Если не установлено, устанавливаем текущее время
                    $News->published_at = now();
                }
            }
        });
    }

    // Метод для генерации href
    public static function generateHref($text)
    {
        $text = mb_strtolower($text);

        $text = str_replace(
            ['а', 'б', 'в', 'г', 'ґ', 'д', 'е', 'є', 'ж', 'з', 'и', 'і', 'ї', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ь', 'ю', 'я'],
            ['a', 'b', 'v', 'g', 'g', 'd', 'e', 'ye', 'zh', 'z', 'y', 'i', 'yi', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'kh', 'ts', 'ch', 'sh', 'shch', '', 'yu', 'ya'],
            $text
        );

        $text = preg_replace('/[^\w\-]+/', '-', $text);
        $text = trim($text, '-');

        return $text;
    }
}

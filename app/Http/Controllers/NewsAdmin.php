<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

use App\Models\News;
use App\Models\NewsGroup;

class NewsAdmin extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.News', [
            'News' => News::all(),
            'Group' => NewsGroup::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $req)
    {
        $validator = $req->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'banner' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240', // Максимум 10MB
        ]);

        $compressedPath = null;

        if ($req->hasFile('banner')) {
            try {
                // Увеличиваем лимит памяти для обработки больших изображений
                ini_set('memory_limit', '256M');
                
                $image = $req->file('banner');
                
                // Проверяем, что файл действительно является изображением
                if (!$image->isValid()) {
                    return redirect()->back()->withErrors(['banner' => 'Невірний файл зображення'])->withInput();
                }

                $img = Image::make($image->getRealPath());
                
                // Ограничиваем максимальный размер изображения перед обработкой
                $maxDimension = 4000; // Максимальная ширина или высота
                
                if ($img->width() > $maxDimension || $img->height() > $maxDimension) {
                    $img->resize($maxDimension, $maxDimension, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                }

                // Ресайзим до 1920px по ширине
                $img->resize(1920, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

                $fileName = uniqid() . '.webp';
                $compressedPath = 'news/' . $fileName;

                $fullDir = storage_path('app/public/news');

                if (!file_exists($fullDir)) {
                    mkdir($fullDir, 0755, true);
                }

                // Сохраняем в формате WebP
                $img->encode('webp', 80)->save(storage_path('app/public/' . $compressedPath));
                
                // Проверяем, что файл действительно сохранен
                if (!file_exists(storage_path('app/public/' . $compressedPath))) {
                    throw new \Exception('Не вдалося зберегти файл');
                }
            } catch (\Exception $e) {
                \Log::error('News banner upload error: ' . $e->getMessage());
                return redirect()->back()->withErrors(['banner' => 'Помилка завантаження зображення: ' . $e->getMessage()])->withInput();
            }
        }

        News::create([
            'name' => $req->name,
            'title' => $req->title,
            'description' => $req->sub_description ?? null,
            'content' => $req->content ?? null,
            'banner' => $compressedPath,
        ]);

        return redirect()->back()->with('success', 'Успішно створено!');
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $req, $id)
    {
        $getPost = News::findOrFail($id);

        if ($getPost) {
            $validator = $req->validate([
                'name' => 'required|string|max:255',
                'title' => 'required|string|max:255',
                'banner' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240', // Максимум 10MB
            ]);

            if ($req->hasFile('banner')) {
                try {
                    // Увеличиваем лимит памяти для обработки больших изображений
                    ini_set('memory_limit', '256M');
                    
                    $image = $req->file('banner');
                    
                    // Проверяем, что файл действительно является изображением
                    if (!$image->isValid()) {
                        return redirect()->back()->withErrors(['banner' => 'Невірний файл зображення'])->withInput();
                    }

                    // Удаляем старый баннер, если он существует
                    if ($getPost->banner && file_exists(storage_path('app/public/' . $getPost->banner))) {
                        @unlink(storage_path('app/public/' . $getPost->banner));
                    }

                    $img = Image::make($image->getRealPath());
                    
                    // Ограничиваем максимальный размер изображения перед обработкой
                    $maxDimension = 4000; // Максимальная ширина или высота
                    
                    if ($img->width() > $maxDimension || $img->height() > $maxDimension) {
                        $img->resize($maxDimension, $maxDimension, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });
                    }

                    // Ресайзим до 1920px по ширине
                    $img->resize(1920, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });

                    $fileName = uniqid() . '.webp';
                    $compressedPath = 'news/' . $fileName;

                    $fullDir = storage_path('app/public/news');

                    if (!file_exists($fullDir)) {
                        mkdir($fullDir, 0755, true);
                    }

                    // Сохраняем в формате WebP
                    $img->encode('webp', 80)->save(storage_path('app/public/' . $compressedPath));
                    
                    // Проверяем, что файл действительно сохранен
                    if (!file_exists(storage_path('app/public/' . $compressedPath))) {
                        throw new \Exception('Не вдалося зберегти файл');
                    }

                    $getPost->update([
                        'banner' => $compressedPath,
                    ]);
                } catch (\Exception $e) {
                    \Log::error('News banner update error: ' . $e->getMessage());
                    return redirect()->back()->withErrors(['banner' => 'Помилка завантаження зображення: ' . $e->getMessage()])->withInput();
                }
            }

            $getPost->update([
                'name' => $req->name,
                'title' => $req->title,
                'description' => $req->sub_description ?? null,
                'content' => $req->content ?? null,
            ]);

            return redirect()->back()->with('success', 'Успішно!');
        }

        return '404 - Not find is: #' . $id;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        News::findOrFail($id)->delete();

        return redirect()->back();
    }
}

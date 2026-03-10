<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\News;
use App\Models\Schedule;
use App\Models\LectureSchedule;
use App\Models\Organizers;
use App\Models\Partners;
use App\Models\Shops;
use App\Models\Jury;
use App\FormsParticipantsCategory;

class Navigator extends Controller
{
    public function index()
    {
        return view('welcome', [
            'appData' => [
                'news' => News::latest()->take(5)->get(),
                'Schedule' => Schedule::all(),
                'LectureSchedule' => LectureSchedule::all(),
                'FormsParticipantsCategory' => FormsParticipantsCategory::all(),
                'Organizers' => Organizers::all(),
                'Partners' => Partners::all(),
                'Shops' => Shops::all(),
                'Jury' => Jury::all(),
            ],
        ]);
    }
}

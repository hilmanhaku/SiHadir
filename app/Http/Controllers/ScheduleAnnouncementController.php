<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Classroom;
use App\Models\ClassSchedule;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleAnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'day_of_week' => ['nullable', 'integer', 'between:1,7'],
        ]);
        $day = $filters['day_of_week'] ?? now()->dayOfWeekIso;
        $classroomId = $filters['classroom_id'] ?? Classroom::value('id');

        return view('schedules.index', [
            'schedules' => ClassSchedule::with(['classroom', 'subject', 'user'])
                ->when($classroomId, fn ($query) => $query->where('classroom_id', $classroomId))
                ->where('day_of_week', $day)->orderBy('start_time')->get(),
            'announcements' => Announcement::with('user')->latest('published_at')->get(),
            'classrooms' => Classroom::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'teachers' => \App\Models\User::where('role', 'guru')->orderBy('name')->get(),
            'filters' => ['classroom_id' => $classroomId, 'day_of_week' => $day],
        ]);
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'late_after' => ['required', 'date_format:H:i', 'after_or_equal:start_time', 'before_or_equal:end_time'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);
        ClassSchedule::create($data);

        return back()->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function destroySchedule(ClassSchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return back()->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
            'published_at' => ['required', 'date'],
            'expires_at' => ['nullable', 'date', 'after:published_at'],
            'is_published' => ['nullable', Rule::in(['0', '1'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cropped_image' => ['nullable', 'string', 'starts_with:data:image/jpeg;base64,', 'max:5000000'],
            'link' => ['nullable', 'url', 'max:2048'],
        ]);
        $data['user_id'] = $request->user()->id;
        $data['is_published'] = $request->boolean('is_published');
        $croppedImage = $data['cropped_image'] ?? null;
        unset($data['image'], $data['cropped_image']);
        if ($croppedImage) {
            $encodedImage = Str::after($croppedImage, 'base64,');
            $decodedImage = base64_decode($encodedImage, true);
            if ($decodedImage === false) {
                return back()->withErrors(['image' => 'Gambar hasil potongan tidak valid.'])->withInput();
            }
            $imageName = 'announcements/'.Str::uuid().'.jpg';
            Storage::disk('public')->put($imageName, $decodedImage);
            $data['image_path'] = $imageName;
        } elseif ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('announcements', 'public');
        }
        Announcement::create($data);

        return back()->with('success', 'Pengumuman sekolah & berita berhasil diterbitkan.');
    }

    public function destroyAnnouncement(Announcement $announcement): RedirectResponse
    {
        if ($announcement->image_path) {
            Storage::disk('public')->delete($announcement->image_path);
        }
        $announcement->delete();

        return back()->with('success', 'Pengumuman sekolah & berita berhasil dihapus.');
    }
}

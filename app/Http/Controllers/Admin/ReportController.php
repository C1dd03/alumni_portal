<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\AlumniProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function alumniByCourse(Request $request)
    {
        $query = AlumniProfile::with('user')
            ->whereNotNull('course')
            ->select('course', DB::raw('count(*) as count'))
            ->groupBy('course')
            ->orderBy('count', 'desc');

        if ($request->filled('course')) {
            $query->where('course', 'like', "%{$request->course}%");
        }

        $courses = $query->get();
        $totalAlumni = AlumniProfile::whereNotNull('course')->count();

        if ($request->has('export') && $request->export === 'csv') {
            return $this->exportAlumniByCourseCSV($courses, $totalAlumni);
        }

        return view('admin.reports.alumni-by-course', compact('courses', 'totalAlumni'));
    }

    public function alumniByBatch(Request $request)
    {
        $query = AlumniProfile::with('user')
            ->whereNotNull('batch')
            ->select('batch', DB::raw('count(*) as count'))
            ->groupBy('batch')
            ->orderBy('batch', 'desc');

        if ($request->filled('batch')) {
            $query->where('batch', 'like', "%{$request->batch}%");
        }

        $batches = $query->get();
        $totalAlumni = AlumniProfile::whereNotNull('batch')->count();

        if ($request->has('export') && $request->export === 'csv') {
            return $this->exportAlumniByBatchCSV($batches, $totalAlumni);
        }

        return view('admin.reports.alumni-by-batch', compact('batches', 'totalAlumni'));
    }

    public function eventParticipation(Request $request)
    {
        $query = Event::approved()
            ->withCount('registrations')
            ->with('organization', 'creator');

        if ($request->filled('event')) {
            $query->where('title', 'like', "%{$request->event}%");
        }

        if ($request->filled('status')) {
            if ($request->status === 'upcoming') {
                $query->upcoming();
            } elseif ($request->status === 'past') {
                $query->where('start_date', '<', now());
            }
        }

        $events = $query->latest('start_date')->paginate(20);

        $summary = [
            'total_events' => Event::approved()->count(),
            'total_registrations' => EventRegistration::where('status', 'registered')->count(),
            'upcoming_events' => Event::approved()->upcoming()->count(),
            'past_events' => Event::approved()->where('start_date', '<', now())->count(),
        ];

        if ($request->has('export') && $request->export === 'csv') {
            return $this->exportEventParticipationCSV($events, $summary);
        }

        return view('admin.reports.event-participation', compact('events', 'summary'));
    }

    private function exportAlumniByCourseCSV($courses, $totalAlumni)
    {
        $filename = 'alumni_by_course_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($courses, $totalAlumni) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Course', 'Number of Alumni', 'Percentage']);
            
            foreach ($courses as $course) {
                $percentage = $totalAlumni > 0 ? round(($course->count / $totalAlumni) * 100, 2) : 0;
                fputcsv($file, [$course->course, $course->count, $percentage . '%']);
            }
            
            fputcsv($file, ['Total', $totalAlumni, '100%']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportAlumniByBatchCSV($batches, $totalAlumni)
    {
        $filename = 'alumni_by_batch_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($batches, $totalAlumni) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Batch', 'Number of Alumni', 'Percentage']);
            
            foreach ($batches as $batch) {
                $percentage = $totalAlumni > 0 ? round(($batch->count / $totalAlumni) * 100, 2) : 0;
                fputcsv($file, [$batch->batch, $batch->count, $percentage . '%']);
            }
            
            fputcsv($file, ['Total', $totalAlumni, '100%']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportEventParticipationCSV($events, $summary)
    {
        $filename = 'event_participation_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($events, $summary) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Event Title', 'Start Date', 'Venue', 'Registrations', 'Capacity', 'Status']);
            
            foreach ($events as $event) {
                $status = $event->start_date > now() ? 'Upcoming' : 'Past';
                fputcsv($file, [
                    $event->title,
                    $event->start_date->format('Y-m-d H:i'),
                    $event->venue,
                    $event->registrations_count,
                    $event->capacity ?? 'Unlimited',
                    $status,
                ]);
            }
            
            fputcsv($file, []);
            fputcsv($file, ['Summary']);
            fputcsv($file, ['Total Events', $summary['total_events']]);
            fputcsv($file, ['Total Registrations', $summary['total_registrations']]);
            fputcsv($file, ['Upcoming Events', $summary['upcoming_events']]);
            fputcsv($file, ['Past Events', $summary['past_events']]);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}


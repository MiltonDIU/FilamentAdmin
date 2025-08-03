<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Helpers\GoogleDriveHelper;
class CourseApiController extends Controller
{
    public function uploadFiles(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'file' => 'required|file',
            'title' => 'required|string|max:255',
//            'version' => 'required|regex:/^\d+(\.\d{1,2})?$/',
//            'is_active' => 'required|in:active,inactive,archive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $course = Course::with([
            'faculties:id,name',
            'departments:id,name',
            'programs:id,name'
        ])->findOrFail($request->course_id);

        // Store uploaded file temporarily
        $uploadedFile = $request->file('file');
        $filePath = $uploadedFile->store('temp_api_uploads');
        $localPath = storage_path("app/{$filePath}");
        $fileName = $uploadedFile->getClientOriginalName();

        // Upload to Google Drive
        $uploadResult = GoogleDriveHelper::uploadFileToGoogleDrive($localPath, $fileName, $course->toArray());

        // Save folder ID to course if not already saved
        if (empty($course->google_drive_folder_id) && !empty($uploadResult['parent_folder_id'])) {
            $course->google_drive_folder_id = $uploadResult['parent_folder_id'];
            $course->save();
        }

        // Save file info to DB
        $courseFile = CourseFile::create([
            'course_id' => $course->id,
            'title' => $request->title,
            'version' => 1.0,
            'is_active' => 'active',
            'file_type' => mime_content_type($localPath),
            'google_drive_file_id' => $uploadResult['file_id'],
            'shareable_link' => $uploadResult['shareable_link'],
            'user_id' => auth()->id() ?? 1, // default to 1 if unauthenticated
        ]);

        return response()->json([
            'success' => true,
            'message' => 'File uploaded and saved successfully.',
            'data' => $courseFile,
        ]);
    }

    public function search(Request $request)
    {
        $searchTerm = $request->get('course_code');

        if (!$searchTerm) {
            return response()->json(['message' => 'Course code is required.'], 422);
        }

        // 1. Search internal courses
        $courses = Course::where('code', 'LIKE', '%'.$searchTerm.'%')
            ->orWhere('name', 'LIKE', '%'.$searchTerm.'%')
            ->select('id', 'name', 'code')
            ->with(['files' => function($query) {
                $query->where('is_active', 'active')
                    ->select('course_id', 'title', 'shareable_link');
            }])
            ->get();

        if ($courses->isEmpty()) {
            return response()->json(['message' => 'No matching course found in our system.'], 404);
        }

        // 2. Get external courses with debugging
        $erpCourses = $this->fetchExternalCourses(211, 710000367);

        $erpCourseCodes = collect($erpCourses)
            ->pluck('courseCode')
            ->map(function($code) {
                // More aggressive normalization
                return strtoupper(trim(preg_replace('/[^A-Z0-9]/', '', $code)));
            })
            ->unique()
            ->values();

        // 3. Improved matching with debugging
        $matchedCourses = $courses->filter(function($course) use ($erpCourseCodes) {
            $normalizedCode = strtoupper(trim(preg_replace('/[^A-Z0-9]/', '', $course->code)));

            return $erpCourseCodes->contains($normalizedCode);
        });

        if ($matchedCourses->isEmpty()) {
            return response()->json([
                'message' => 'No matching courses found in ERP system.',
                'debug' => [
                    'searched_courses' => $courses->pluck('code'),
                    'erp_courses' => $erpCourseCodes
                ]
            ], 403);
        }

        // Prepare response
        $result = $matchedCourses->map(function($course) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'files' => $course->files->map(function($file) {
                    return [
                        'title' => $file->title,
                        'shareable_link' => $file->shareable_link
                    ];
                })
            ];
        });

        return response()->json(['data' => $result]);
    }

    private function fetchExternalCourses($semesterId, $teacherId)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://apps.diu.edu.bd:8021/rest/v1/teacher/course-list/semester/212/teacher/710000367',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);

        curl_close($curl);
       return json_decode($response, true);

    }
}

<?php

use App\Http\Controllers\ChapterController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ImageCourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\MyCourseController;
use App\Http\Controllers\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//API Mentor
Route::get('mentors', [MentorController::class, 'index']);
Route::get('mentors/{id}', [MentorController::class, 'show']);
Route::post('mentors', [MentorController::class, 'store']);
Route::put('mentors/{id}', [MentorController::class, 'update']);
Route::delete('mentors/{id}', [MentorController::class, 'destroy']);

//API Courses
Route::post('courses', [CourseController::class, 'store']);
Route::put('courses/{id}', [CourseController::class, 'update']);
Route::get('courses', [CourseController::class, 'index']);
Route::get('courses/{id}', [CourseController::class, 'show']);
Route::delete('courses/{id}', [CourseController::class, 'destroy']);

//API Chapter
Route::post('chapter', [ChapterController::class, 'store']);
Route::put('chapter/{id}', [ChapterController::class, 'update']);
Route::get('chapter', [ChapterController::class, 'index']);
Route::get('chapter/{id}', [ChapterController::class, 'show']);
Route::delete('chapter/{id}', [ChapterController::class, 'destroy']);

//API Lesson
Route::post('lessons', [LessonController::class, 'store']);
Route::put('lessons/{id}', [LessonController::class, 'update']);
Route::get('lessons', [LessonController::class, 'index']);
Route::get('lessons/{id}', [LessonController::class, 'show']);
Route::delete('lessons/{id}', [LessonController::class, 'destroy']);

//API Image
Route::post('image-courses', [ImageCourseController::class, 'store']);
Route::delete('image-courses/{id}', [ImageCourseController::class, 'destroy']);

//API Mycourses
Route::post('my-courses', [MyCourseController::class, 'store']);
Route::get('my-courses', [MyCourseController::class, 'index']);

//API Review
Route::post('reviews', [ReviewController::class, 'store']);
Route::put('reviews/{id}', [ReviewController::class, 'update']);
Route::delete('reviews/{id}', [ReviewController::class, 'destroy']);

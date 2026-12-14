<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PortfolioApiController extends Controller
{
    public function getProfile()
    {
        $profile = \App\Models\Profile::first();
        if($profile && $profile->hero_image) {
            $profile->hero_image = asset('storage/' . $profile->hero_image);
        }
        return response()->json($profile);
    }

    public function getProjects()
    {
        $projects = \App\Models\Project::whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);
            
        $projects->getCollection()->transform(function ($project) {
            if($project->thumbnail) {
                $project->thumbnail = asset('storage/' . $project->thumbnail);
            }
            return $project;
        });
            
        return response()->json($projects);
    }

    public function getProject($slug)
    {
        $project = \App\Models\Project::where('slug', $slug)
            ->whereNotNull('published_at')
            ->firstOrFail();
            
        if($project->thumbnail) {
            $project->thumbnail = asset('storage/' . $project->thumbnail);
        }
            
        return response()->json($project);
    }

    public function getSkills()
    {
        $skills = \App\Models\Skill::all()->groupBy('category');
        
        $skills = $skills->map(function($categorySkills) {
            return $categorySkills->map(function($skill) {
                if($skill->icon) {
                     $skill->icon = asset('storage/' . $skill->icon);
                }
                return $skill;
            });
        });

        return response()->json($skills);
    }

    public function getExperiences()
    {
        $experiences = \App\Models\Experience::orderBy('start_date', 'desc')->get();
        return response()->json($experiences);
    }

    public function getPosts()
    {
        $posts = Post::publiclyVisible()
            ->with('media')
            ->when(request('format'), fn ($query, $format) => $query->where('format', $format))
            ->when(request('tag'), fn ($query, $tag) => $query->whereJsonContains('tags', $tag))
            ->latest('published_at')
            ->paginate(10);

        return PostResource::collection($posts);
    }

    public function getPost($slug)
    {
        $post = Post::publiclyVisible()
            ->with('media')
            ->where('slug', $slug)
            ->firstOrFail();

        return new PostResource($post);
    }

    public function getAbout()
    {
        $about = \App\Models\About::first();
        
        $data = [
            'about_photo' => $about && $about->photo ? asset('storage/' . $about->photo) : null,
            'about_deskripsi' => $about ? $about->description : null,
            'about_univ' => $about ? $about->university : null,
            'GPA' => $about ? $about->gpa : null,
        ];

        return response()->json($data);
    }

    public function getCertificates()
    {
        $certificates = \App\Models\Certificate::query()
            ->orderByDesc('issue_date')
            ->orderByDesc('id')
            ->get()
            ->map(function ($certificate) {
                return [
                    'id' => $certificate->id,
                    'title' => $certificate->title,
                    'issuer' => $certificate->issuer,
                    'issue_date' => $certificate->issue_date === null ? null : (string) $certificate->issue_date,
                    'credential_id' => $certificate->credential_id,
                    'credential_url' => $certificate->credential_url,
                    'image' => $certificate->image ? asset('storage/' . $certificate->image) : null,
                ];
            })
            ->values();

        return response()->json($certificates);
    }
}

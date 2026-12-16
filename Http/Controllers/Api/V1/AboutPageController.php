<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\AboutPageResource;
use App\Http\Resources\MessageCEOResource;
use App\Http\Resources\TeamResource;
use App\Models\AboutPage;
use App\Models\MessageCeo;
use App\Models\Team;

class AboutPageController extends Controller
{
    public function index()
    {
        $data = AboutPage::first();
        if (! $data) {
            return response()->json([
                'message' => 'Not Found',
                'data' => [],
            ]);
        }

        return new AboutPageResource($data);
    }

    public function messageFromCeo()
    {
        $message = MessageCeo::first();

        return new MessageCEOResource($message);
    }

    public function team()
    {
        $team = Team::orderBy('position_order', 'asc')->get();

        return TeamResource::collection($team);
    }

    // fetch latest youtube videos from youtube rss
    public function latestYoutubeVideos()
    {
        $youtubeRss = 'https://www.youtube.com/feeds/videos.xml?channel_id=UCGjujxIZ6Xg27RMcIABD9pg';
        $youtubeVideos = simplexml_load_file($youtubeRss);
        $videos = [];
        foreach ($youtubeVideos->entry as $video) {
            $videoId = str_replace('yt:video:', '', $video->id);
            $videos[] = [
                'videoId' => $videoId,
                'title' => (string)$video->title,
                'description' => (string)$video->content,
                'publishedAt' => (string)$video->published,
            ];
        }
        return response()->json($videos);
    }
}

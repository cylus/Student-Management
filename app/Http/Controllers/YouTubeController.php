<?php
namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Google\Client;
use Google\Service\YouTube;
use Google\Service\YouTube\LiveBroadcast;
use Google\Service\YouTube\LiveBroadcastSnippet;
use Google\Service\YouTube\LiveBroadcastStatus;
use Google\Service\YouTube\LiveStream;
use Google\Service\YouTube\LiveStreamSnippet;
use Google\Service\YouTube\CdnSettings;

class YouTubeController extends Controller
{
    private function getGoogleClient()
    {
        $client = new Client();

        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

        $client->addScope(
            'https://www.googleapis.com/auth/youtube'
        );

        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return $client;
    }

    // Redirect teacher to Google
    public function redirectToGoogle()
    {
        $client = $this->getGoogleClient();

        return redirect()->away($client->createAuthUrl());
    }

    // Handle Google callback
    public function handleGoogleCallback(Request $request)
    {
        if (!$request->has('code')) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Imeshindikana kuunganisha YouTube.');
        }

        $client = $this->getGoogleClient();

        $token = $client->fetchAccessTokenWithAuthCode(
            $request->code
        );

        if (isset($token['error'])) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Google authorization imeshindwa.');
        }

        $client->setAccessToken($token);

        // Temporary token storage
        session(['youtube_token' => $token]);

        $youtube = new YouTube($client);

        // 1. Create Live Broadcast
        $broadcastSnippet = new LiveBroadcastSnippet();

        $broadcastSnippet->setTitle(
            'Darasa Letu ' . now()->format('d M Y H:i')
        );

        $broadcastSnippet->setScheduledStartTime(
            now()->addMinutes(2)->toRfc3339String()
        );

        $status = new LiveBroadcastStatus();
        $status->setPrivacyStatus('unlisted');

        $broadcast = new LiveBroadcast();
        $broadcast->setSnippet($broadcastSnippet);
        $broadcast->setStatus($status);

        $createdBroadcast = $youtube->liveBroadcasts->insert(
            'snippet,status',
            $broadcast
        );

        $videoId = $createdBroadcast->getId();

        // 2. Create Live Stream
        $streamSnippet = new LiveStreamSnippet();
        $streamSnippet->setTitle('Darasa Letu Stream');

        $cdn = new CdnSettings();
        $cdn->setIngestionType('rtmp');
        $cdn->setResolution('variable');
        $cdn->setFrameRate('variable');

        $liveStream = new LiveStream();
        $liveStream->setSnippet($streamSnippet);
        $liveStream->setCdn($cdn);

        $createdStream = $youtube->liveStreams->insert(
            'snippet,cdn',
            $liveStream
        );

        $streamId = $createdStream->getId();

        // 3. Connect Broadcast with Live Stream
        $youtube->liveBroadcasts->bind(
            $videoId,
            'id',
            ['streamId' => $streamId]
        );

        // 4. Get RTMP connection details
        $ingestionInfo = $createdStream->getCdn()->getIngestionInfo();

        session([
            'youtube_video_id' => $videoId,
            'youtube_stream_id' => $streamId,
            'youtube_rtmp_url' => $ingestionInfo->getIngestionAddress(),
            'youtube_stream_key' => $ingestionInfo->getStreamName(),
        ]);

        // 5. Redirect to YouTube Studio
        return redirect()->away(
            "https://studio.youtube.com/video/{$videoId}/livestreaming"
        );
    }
}

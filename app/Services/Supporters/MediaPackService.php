<?php

namespace App\Services\Supporters;

use App\Models\ActivityLog;
use App\Models\Campaign;
use App\Models\CaseRequest;
use App\Models\Supporter;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class MediaPackService
{
    public function build(Supporter $supporter, ?Campaign $campaign = null, ?CaseRequest $request = null, ?User $actor = null): string
    {
        $zipName = 'media-packs/supporter-'.$supporter->ref_code.'-'.now()->format('YmdHis').'.zip';
        Storage::disk('local')->makeDirectory('media-packs');
        $absolute = Storage::disk('local')->path($zipName);
        @mkdir(dirname($absolute), 0775, true);

        $zip = new ZipArchive;
        if ($zip->open($absolute, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('cannot create zip at '.$absolute);
        }

        $readme = "بسته رسانه‌ای پشتیبان {$supporter->name}\nلینک اختصاصی: ?ref={$supporter->ref_code}\n";
        if ($campaign) {
            $readme .= "کمپین: {$campaign->title}\n";
        }
        if ($request) {
            $readme .= "پرونده: {$request->code} — {$request->title}\n{$request->story_summary}\n";
            foreach ($request->media ?? [] as $media) {
                if (! empty($media->path) && Storage::disk('public')->exists($media->path) && ! $media->blurred) {
                    $zip->addFile(Storage::disk('public')->path($media->path), basename($media->path));
                }
            }
        }
        $zip->addFromString('README.txt', $readme);
        $zip->close();

        ActivityLog::query()->create([
            'user_id' => $actor?->id,
            'category' => 'supporter',
            'subject_type' => 'supporter',
            'subject_id' => $supporter->id,
            'description' => 'ساخت بسته رسانه‌ای '.$zipName,
            'created_at' => now(),
        ]);

        return $zipName;
    }
}

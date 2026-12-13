<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CreditPack;
use App\Models\Feature;
use App\Models\Plan;
use Illuminate\Database\Seeder;

/** Example numbers from the build spec. The owner edits all of them in the admin panel (Phase 2). */
class PlanSeeder extends Seeder
{
    /** key => [name, group, description] */
    private const FEATURES = [
        'photo_studio' => ['Photo studio', 'Photo studio', 'Edit and restyle product photos.'],
        'background_remover' => ['Background remover', 'Photo studio', 'Clean transparent cut-outs.'],
        'scene_maker' => ['Scene maker', 'Photo studio', 'Place the product in a styled scene.'],
        'enhance' => ['Photo enhance', 'Photo studio', 'Fix lighting and clean up clutter.'],
        'flyer_maker' => ['Flyer and ad maker', 'Photo studio', 'Flyers with exact price and phone text.'],
        'size_pack' => ['Size pack export', 'Photo studio', 'WhatsApp, Instagram, Facebook and marketplace sizes.'],
        'batch_mode' => ['Batch mode', 'Photo studio', 'Process many photos at once.'],
        'brand_kit' => ['Brand kits', 'Photo studio', 'Logo, colours, fonts and contact details.'],
        'photo_to_video' => ['Photo to video', 'Video studio', 'Turn photos into short videos.'],
        'script_to_video' => ['Script to video', 'Video studio', 'Scenes, voice and captions from a script.'],
        'avatars' => ['Stock avatars and voices', 'Video studio', 'Talking presenters.'],
        'custom_avatars' => ['Personal avatars', 'Video studio', 'An avatar made from your own photo or video.'],
        'voice_clone' => ['Voice cloning', 'Video studio', 'A voice that sounds like you.'],
        'launch_video_maker' => ['Launch video maker', 'Video studio', 'Guided product launch videos.'],
        'audio_to_video' => ['Audio to video', 'Video studio', 'Turn a podcast, voice note or track into a captioned video.'],
        'video_remix' => ['Video remix', 'Video studio', 'A similar original video from a reference.'],
        'recorder' => ['Browser recorder', 'Record and clip', 'Record camera and screen.'],
        'ai_edit' => ['AI edit', 'Record and clip', 'Captions, filler and silence removal, reframing.'],
        'demo_recorder' => ['Website demo recorder', 'Record and clip', 'Polished product demos.'],
        'clipper' => ['Video clipper', 'Record and clip', 'Cut long videos and podcasts into short captioned clips.'],
        'watermark_removal' => ['No watermark', 'Account', 'Exports without the Pagezo watermark.'],
        'referrals' => ['Referral program', 'Account', 'Earn credits for friends who join.'],
        'team_seats' => ['Team seats', 'Account', 'Invite teammates and clients.'],
        'api_access' => ['API access', 'Account', 'Use Pagezo from your own tools.'],
    ];

    /** plan slug => [feature key => limit or true]. Missing = not included. */
    private const MATRIX = [
        'free' => ['photo_studio' => true, 'background_remover' => true, 'scene_maker' => true, 'enhance' => true, 'flyer_maker' => true, 'size_pack' => true, 'brand_kit' => 1, 'photo_to_video' => true, 'recorder' => true, 'referrals' => true],
        'starter' => ['photo_studio' => true, 'background_remover' => true, 'scene_maker' => true, 'enhance' => true, 'flyer_maker' => true, 'size_pack' => true, 'batch_mode' => 20, 'brand_kit' => 1, 'photo_to_video' => true, 'script_to_video' => true, 'avatars' => true, 'launch_video_maker' => true, 'audio_to_video' => true, 'recorder' => true, 'ai_edit' => true, 'clipper' => 20, 'watermark_removal' => true, 'referrals' => true],
        'pro' => ['photo_studio' => true, 'background_remover' => true, 'scene_maker' => true, 'enhance' => true, 'flyer_maker' => true, 'size_pack' => true, 'batch_mode' => 20, 'brand_kit' => 3, 'photo_to_video' => true, 'script_to_video' => true, 'avatars' => true, 'custom_avatars' => 3, 'voice_clone' => true, 'launch_video_maker' => true, 'audio_to_video' => true, 'video_remix' => true, 'recorder' => true, 'ai_edit' => true, 'demo_recorder' => true, 'clipper' => 100, 'watermark_removal' => true, 'referrals' => true],
        'business' => ['photo_studio' => true, 'background_remover' => true, 'scene_maker' => true, 'enhance' => true, 'flyer_maker' => true, 'size_pack' => true, 'batch_mode' => 20, 'brand_kit' => 10, 'photo_to_video' => true, 'script_to_video' => true, 'avatars' => true, 'custom_avatars' => 10, 'voice_clone' => true, 'launch_video_maker' => true, 'audio_to_video' => true, 'video_remix' => true, 'recorder' => true, 'ai_edit' => true, 'demo_recorder' => true, 'clipper' => 500, 'watermark_removal' => true, 'referrals' => true, 'team_seats' => 5, 'api_access' => true],
    ];

    public function run(): void
    {
        $featureIds = [];
        $sort = 0;
        foreach (self::FEATURES as $key => [$name, $group, $description]) {
            $feature = Feature::query()->firstOrCreate(['key' => $key], ['name' => $name, 'group' => $group, 'description' => $description, 'status' => 'active', 'sort' => $sort++]);
            $featureIds[$key] = $feature->getKey();
        }

        $plans = [
            ['free', 'Free', 'Try Pagezo with free credits.', null, 0, 15, true, 'none', null, 0, ['watermark' => true, 'max_video_seconds' => 10, 'max_resolution' => 720, 'concurrent_jobs' => 1, 'storage_gb' => 1]],
            ['starter', 'Starter', 'For sellers and creators getting going.', null, 900, 300, false, 'none', null, 0, ['watermark' => false, 'max_video_seconds' => 30, 'max_resolution' => 1080, 'concurrent_jobs' => 2, 'storage_gb' => 10]],
            ['pro', 'Pro', 'For founders and busy creators.', 'Most popular', 2900, 1200, false, 'partial', 50, 7, ['watermark' => false, 'max_video_seconds' => 90, 'max_resolution' => 1080, 'concurrent_jobs' => 3, 'storage_gb' => 50]],
            ['business', 'Business', 'For agencies and teams.', null, 7900, 4000, false, 'full', 100, 0, ['watermark' => false, 'max_video_seconds' => 300, 'max_resolution' => 1080, 'concurrent_jobs' => 5, 'storage_gb' => 200]],
        ];

        foreach ($plans as $i => [$slug, $name, $description, $badge, $cents, $credits, $oneTime, $rollover, $rolloverPct, $trial, $limits]) {
            $plan = Plan::query()->firstOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $description, 'badge' => $badge, 'usd_monthly_cents' => $cents,
                'yearly_discount_percent' => 20, 'credits_per_period' => $credits, 'credits_one_time' => $oneTime,
                'rollover' => $rollover, 'rollover_percent' => $rolloverPct, 'trial_days' => $trial, 'limits' => $limits,
                'status' => 'active', 'sort' => $i,
            ]);

            if ($plan->wasRecentlyCreated) {
                foreach (self::MATRIX[$slug] as $key => $value) {
                    $plan->features()->attach($featureIds[$key], ['id' => (string) \Illuminate\Support\Str::orderedUuid(), 'enabled' => true, 'limit_value' => is_int($value) ? $value : null]);
                }
            }
        }

        $packs = [['Starter pack', 100, 0, 500, null], ['Creator pack', 300, 30, 1200, null], ['Studio pack', 1000, 150, 3500, 'Best value'], ['Agency pack', 3000, 600, 9000, null]];
        foreach ($packs as $i => [$name, $credits, $bonus, $cents, $badge]) {
            CreditPack::query()->firstOrCreate(['name' => $name], ['credits' => $credits, 'bonus_credits' => $bonus, 'usd_cents' => $cents, 'badge' => $badge, 'active' => true, 'sort' => $i]);
        }
    }
}

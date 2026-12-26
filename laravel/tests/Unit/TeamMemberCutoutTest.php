<?php

namespace Tests\Unit;

use App\Models\TeamMember;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamMemberCutoutTest extends TestCase
{
    public function test_cutout_photo_url_prefers_png_sibling_without_changing_cms_path(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cms/imported/demo.jpg', 'jpg');
        Storage::disk('public')->put('cms/imported/demo.png', 'png');

        $member = new TeamMember([
            'photo' => 'cms/imported/demo.jpg',
        ]);

        $this->assertSame('cms/imported/demo.jpg', $member->photo);
        $this->assertSame('/storage/cms/imported/demo.jpg', $member->photoUrl());
        $this->assertSame('/storage/cms/imported/demo.png', $member->cutoutPhotoUrl());
    }

    public function test_cutout_photo_url_falls_back_when_png_missing(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cms/imported/only.jpg', 'jpg');

        $member = new TeamMember([
            'photo' => 'cms/imported/only.jpg',
        ]);

        $this->assertSame('/storage/cms/imported/only.jpg', $member->cutoutPhotoUrl());
    }
}

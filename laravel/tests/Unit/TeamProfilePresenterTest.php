<?php

namespace Tests\Unit;

use App\Models\TeamMember;
use App\Support\TeamProfilePresenter;
use Tests\TestCase;

class TeamProfilePresenterTest extends TestCase
{
    public function test_placeholder_short_bio_uses_translated_introduction(): void
    {
        $member = new TeamMember([
            'slug' => 'andrii-kortaev',
            'name' => 'Andrii Kortaev',
            'role' => 'FULL-STACK DEV',
            'short_bio' => 'Andrii Kortaev — FULL-STACK DEV at MEOWMATRIX.',
            'bio' => null,
            'technologies' => [
                'Laravel', 'Yii2', 'Symfony', 'PHP', 'PostgreSQL', 'MySQL',
                'TimescaleDB', 'Redis', 'DynamoDB', 'Elasticsearch', 'React', 'Vue.js',
            ],
            'experience_years' => 8,
            'seniority_level' => 'middle',
            'location' => 'MEOWMATRIX Studio',
        ]);

        $profile = TeamProfilePresenter::present($member);

        $this->assertStringContainsString('full-stack developer', strtolower((string) $profile['introduction']));
        $this->assertStringContainsString('industrial systems', strip_tags((string) $profile['bio_html']));
        $this->assertCount(18, $profile['technologies']);
        $this->assertContains('AWS', $profile['technologies']);
        $this->assertContains('REST API', $profile['technologies']);
        $this->assertSame('hybrid', $profile['work_format']);
        $this->assertSame('B1', $profile['english_level']);
        $this->assertStringContainsString('full-stack developer', strtolower($profile['seo_description']));
    }

    public function test_cms_bio_and_custom_short_bio_win_over_fallback(): void
    {
        $member = new TeamMember([
            'slug' => 'andrii-kortaev',
            'name' => 'Andrii Kortaev',
            'role' => 'FULL-STACK DEV',
            'short_bio' => 'Custom intro written in the EU CMS.',
            'bio' => '<p>Custom CMS biography.</p>',
            'technologies' => ['Laravel', 'Go'],
        ]);

        $profile = TeamProfilePresenter::present($member);

        $this->assertSame('Custom intro written in the EU CMS.', $profile['introduction']);
        $this->assertSame('<p>Custom CMS biography.</p>', $profile['bio_html']);
        $this->assertSame(['Laravel', 'Go'], $profile['technologies']);
    }

    public function test_members_without_public_detail_are_not_invented(): void
    {
        $member = new TeamMember([
            'slug' => 'viktor-lieskov',
            'name' => 'Viktor Lieskov',
            'role' => 'Senior Developer',
            'short_bio' => 'Viktor Lieskov — Senior Developer at MEOWMATRIX.',
            'bio' => null,
            'technologies' => [],
            'location' => 'MEOWMATRIX Studio',
        ]);

        $profile = TeamProfilePresenter::present($member);

        $this->assertNull($profile['introduction']);
        $this->assertNull($profile['bio_html']);
        $this->assertSame([], $profile['technologies']);
        $this->assertNull($profile['work_format']);
        $this->assertNull($profile['english_level']);
        $this->assertGreaterThan(2.0, $profile['photo_focus']['zoom']);
    }

    public function test_artem_instagram_comes_from_fallback(): void
    {
        $member = new TeamMember([
            'slug' => 'artem-havriliuk',
            'name' => 'Artem Havriliuk',
            'role' => 'DIGITAL STRATEGIST',
            'short_bio' => 'Artem Havriliuk — DIGITAL STRATEGIST at MEOWMATRIX.',
            'technologies' => [
                'Laravel', 'Vue.js', 'Tailwind CSS', 'Python', 'JavaScript',
                'SEO', 'Native.js', 'PHP', 'UI/UX Design',
            ],
        ]);

        $profile = TeamProfilePresenter::present($member);

        $this->assertTrue(collect($profile['socials'])->contains(
            fn ($item) => $item['label'] === 'Instagram'
                && $item['url'] === 'https://www.instagram.com/artem.havriliuk'
        ));
        $this->assertSame('office', $profile['work_format']);
    }
}

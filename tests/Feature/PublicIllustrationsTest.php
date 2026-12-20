<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicIllustrationsTest extends TestCase
{
    public function test_the_asset_catalog_is_complete_and_available(): void
    {
        $assets = config('patrozen-motion.assets');

        $this->assertGreaterThanOrEqual(50, count($assets));

        $hashes = [];
        foreach ($assets as $slug => $label) {
            $this->assertFileExists(public_path('images/motion/'.$slug.'.gif'));
            $this->assertFileExists(public_path('images/motion/'.$slug.'.webp'));
            $this->assertSame(IMAGETYPE_GIF, getimagesize(public_path('images/motion/'.$slug.'.gif'))[2]);
            $this->assertSame(IMAGETYPE_WEBP, getimagesize(public_path('images/motion/'.$slug.'.webp'))[2]);
            $hashes[] = hash_file('sha256', public_path('images/motion/'.$slug.'.gif'));
        }
        $this->assertCount(count($assets), array_unique($hashes));
    }

    public function test_each_editorial_service_has_a_motion_illustration(): void
    {
        foreach (['services','groups','industries','blogs','pages'] as $group) {
            foreach (array_keys(config('patrozen-seo.'.$group, [])) as $slug) {
                $this->assertArrayHasKey($slug, config('patrozen-motion.assets'));
            }
        }
    }
    public function test_additional_scene_catalog_and_hero_rotation_are_complete(): void
    {
        $scenes = config('patrozen-motion.scenes');
        $this->assertCount(49, $scenes);
        $hashes = [];

        foreach ($scenes as $scene) {
            $poster = public_path('images/scenes/'.$scene['slug'].'.webp');
            $this->assertFileExists($poster);
            $this->assertSame(IMAGETYPE_WEBP, getimagesize($poster)[2]);
            $hashes[] = hash_file('sha256', $poster);

            if ($scene['animated']) {
                $this->assertFileExists(public_path('images/scenes/'.$scene['slug'].'.gif'));
            }
        }

        $this->assertCount(49, array_unique($hashes));
        $this->assertCount(5, config('patrozen-motion.hero_rotation'));
        foreach (config('patrozen-motion.hero_rotation') as $slide) {
            $this->assertFileExists(public_path($slide['poster']));
            $this->assertFileExists(public_path($slide['gif']));
        }
    }
}

<?php

use Toneflix\SocialInteractions\Exception\InvalidInteractionException;
use Toneflix\SocialInteractions\Tests\Models\Post;
use Toneflix\SocialInteractions\Tests\Models\User;

it('throws exception when attempting to interact with an invalid model', function () {

    $user = User::factory()->create();

    config(['social-interactions.enable_reactions' => false]);

    $user->leaveReaction($user, true);
})->throws(InvalidInteractionException::class);

it('throws exception if saving to list when saving to list is disabled', function () {

    $user = User::factory()->create();
    $post = Post::factory()->create();

    $post->toggleSaveToList($user, true, 'default');
})->throws(InvalidInteractionException::class, 'Saving to lists is disabled.');

it('throws exception if disliking when dislikes are disabled', function () {

    $user = User::factory()->create();

    $user->leaveReaction(Post::factory()->create(), 'dislike');
})->throws(InvalidInteractionException::class, 'Dislike are disabled.');

it('throws exception if reacting when reactions are disabled', function () {

    $user = User::factory()->create();

    $user->leaveReaction(Post::factory()->create(), 'love');
})->throws(InvalidInteractionException::class, 'Reactions are disabled.');

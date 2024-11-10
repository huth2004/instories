<a href="/story/<?= $story['story_id'] ?>">
    <div class="story-card">
        <img class="story__img" src="<?= WEB_ROOT . $story['media_url'] ?>" alt="">
        <div class="story__avt 
                <?= !in_array(
                    $story['story_id'],
                    $_SESSION["story_recent"]
                )
                    ? "story__avt--new" : ""; ?>">
            <img class="rounded-circle" src="<?= WEB_ROOT . $story['author_avatar'] ?>" alt="">
        </div>
        <div class="story__txt"><?= e($story['author_name']) ?></div>
    </div>
</a>
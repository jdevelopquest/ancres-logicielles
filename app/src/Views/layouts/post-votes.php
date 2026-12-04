<?php
$idPost = $idPost ?? null;
$votes = $votes ?? ["upVotes" => 0, "downVotes" => 0, "userVote" => 0];
$canVote = $canVote ?? false;
$isVoteable = $isVoteable ?? false;
$userVote = (int) ($votes["userVote"] ?? 0);
?>

<?php if (isset($idPost, $votes)): ?>
    <div class="post-votes" data-post-votes data-id-post="<?= htmlspecialchars(
        (string) $idPost,
    ) ?>">
        <?php foreach (["up" => "Pour", "down" => "Contre"] as $vote => $label): ?>
            <?php $voteValue = $vote === "up" ? 1 : -1; ?>
            <?php if ($canVote): ?>
                <button class="post-votes__button<?= $userVote === $voteValue
                    ? " post-votes__button-active"
                    : "" ?>"
                        type="button"
                        data-vote-action="<?= htmlspecialchars($vote) ?>"
                        aria-label="Voter <?= htmlspecialchars(
                            strtolower($label),
                        ) ?>"
                        aria-pressed="<?= $userVote === $voteValue
                            ? "true"
                            : "false" ?>">
                    <span><?= htmlspecialchars($label) ?></span>
                    <span data-vote-count="<?= htmlspecialchars(
                        $vote,
                    ) ?>"><?= htmlspecialchars(
                            (string) ($votes[$vote . "Votes"] ?? 0),
                        ) ?></span>
                </button>
            <?php else: ?>
                <span class="post-votes__result">
                    <span><?= htmlspecialchars($label) ?></span>
                    <span data-vote-count="<?= htmlspecialchars(
                        $vote,
                    ) ?>"><?= htmlspecialchars(
                            (string) ($votes[$vote . "Votes"] ?? 0),
                        ) ?></span>
                </span>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($isVoteable && !$canVote): ?>
            <a class="post-votes__login" href="/accounts/login">Connectez-vous pour voter</a>
        <?php endif; ?>

        <span class="post-votes__status" data-vote-status aria-live="polite"></span>
    </div>
<?php endif; ?>

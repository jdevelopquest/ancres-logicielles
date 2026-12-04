<?php
$softwareModTools = $softwareModTools ?? null;
$software = $software ?? null;
$anchors = $anchors ?? null;
?>

<section class="content">
    <div class="content__subcontent prominent">
        <h2 class="prominent__text">Logiciel</h2>
    </div>

    <article class="content__subcontent">

        <?php if (isset($software)): ?>

            <div class="prominent">
                <h3 class="prominent__text">
                    <span class="prominent__text"><?= htmlspecialchars(
                        $software["softwareName"],
                    ) ?></span>
                </h3>

                <div class="postbox postbox-status postbox-status-<?= htmlspecialchars(
                    $software["idPost"],
                ) ?>">
                    <?= $this->renderComponent("layouts/postbox-status", [
                        "postStatus" => $software["status"],
                    ]) ?>
                </div>
            </div>

            <div class="regular">
                <?php foreach ($software["summary"] as $summaryPart): ?>
                    <p class="regular__text"><?= htmlspecialchars(
                        $summaryPart,
                    ) ?></p>
                <?php endforeach; ?>
            </div>

            <?= $this->renderComponent("layouts/post-votes", [
                "idPost" => $software["idPost"],
                "votes" => $software["votes"],
                "canVote" => $software["canVote"],
                "isVoteable" => $software["isVoteable"],
            ]) ?>

            <?php if (isset($softwareModTools)): ?>
                <aside class="menu">
                    <div class="menu__submenu menu__submenu-h menu__submenu-r postbox postbox-mod-tools-<?= htmlspecialchars(
                        $software["idPost"],
                    ) ?>">
                        <?= $this->renderComponent(
                            "layouts/postbox-mod-tools",
                            [
                                "idPost" => $software["idPost"],
                                "modTools" => $softwareModTools,
                            ],
                        ) ?>
                    </div>
                </aside>
            <?php endif; ?>

        <?php else: ?>
            <div class="regular">
                <p class="regular__text">Fiche vide !</p>
            </div>
        <?php endif; ?>

    </article>

    <div class="content__subcontent prominent">
        <h2 class="prominent__text">Ancres</h2>
    </div>

    {{ notification }}

    <?php if (isset($anchors)): ?>

        <?php foreach ($anchors as $anchor): ?>

            <article class="content__subcontent">

                <div class="prominent">
                    <h3 class="prominent__text">
                        <a class="anchor" href="<?= htmlspecialchars(
                            $anchor["anchorUrl"],
                        ) ?>"
                           target="_blank"><?= htmlspecialchars(
                               $anchor["anchorUrl"],
                           ) ?></a>
                    </h3>

                    <div class="postbox postbox-status postbox-status-<?= htmlspecialchars(
                        $anchor["idPost"],
                    ) ?>">
                        <?= $this?->renderComponent("layouts/postbox-status", [
                            "postStatus" => $anchor["status"],
                        ]) ?>
                    </div>
                </div>

                <div class="regular">
                    <p class="regular__text"><?= htmlspecialchars(
                        $anchor["anchorContent"],
                    ) ?></p>
                </div>

                <?= $this->renderComponent("layouts/post-votes", [
                    "idPost" => $anchor["idPost"],
                    "votes" => $anchor["votes"],
                    "canVote" => $anchor["canVote"],
                    "isVoteable" => $anchor["isVoteable"],
                ]) ?>

                <?php if (isset($anchor["anchorModTools"])): ?>
                    <aside class="menu">
                        <div class="menu__submenu menu__submenu-h menu__submenu-r postbox postbox-mod-tools-<?= htmlspecialchars(
                            $anchor["idPost"],
                        ) ?>">
                            <?= $this?->renderComponent(
                                "layouts/postbox-mod-tools",
                                [
                                    "idPost" => $anchor["idPost"],
                                    "modTools" => $anchor["anchorModTools"],
                                ],
                            ) ?>
                        </div>
                    </aside>
                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    <?php else: ?>

        <article class="content__subcontent">

            <div class="regular">
                <p class="regular__text">Aucunes ancres associées.</p>
            </div>

        </article>

    <?php endif; ?>

</section>

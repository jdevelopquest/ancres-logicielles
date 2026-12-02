<?php
$accounts = $accounts ?? [];
$currentAccountId = $currentAccountId ?? 0;
?>

<section class="content">
    <div class="content__subcontent prominent">
        <h2 class="prominent__text">Administration des comptes</h2>
    </div>

    {{ notification }}

    <div class="content__subcontent admin-accounts">
        <p class="regular__text">
            Gérez les rôles et l'accès des comptes. Votre propre compte ne peut pas être modifié ici.
        </p>

        <?php if ($accounts === []): ?>
            <p class="regular__text">Aucun compte à afficher.</p>
        <?php else: ?>
            <div class="admin-accounts__scroll">
                <table class="admin-accounts__table">
                    <caption class="regular__text">Comptes utilisateurs</caption>
                    <thead>
                    <tr>
                        <th scope="col">Identifiant</th>
                        <th scope="col">Pseudo</th>
                        <th scope="col">Rôles</th>
                        <th scope="col">État</th>
                        <th scope="col">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($accounts as $account): ?>
                        <?php
                        $idAccount = (int) $account["idAccount"];
                        $isCurrentAccount = $idAccount === $currentAccountId;
                        $actions = [
                            [
                                "action" => $account["accountIsAdmin"]
                                    ? "revokeAdmin"
                                    : "grantAdmin",
                                "label" => $account["accountIsAdmin"]
                                    ? "Retirer admin"
                                    : "Rendre admin",
                            ],
                            [
                                "action" => $account["accountIsModerator"]
                                    ? "revokeModerator"
                                    : "grantModerator",
                                "label" => $account["accountIsModerator"]
                                    ? "Retirer modérateur"
                                    : "Rendre modérateur",
                            ],
                            [
                                "action" => $account["accountIsBanned"]
                                    ? "unban"
                                    : "ban",
                                "label" => $account["accountIsBanned"]
                                    ? "Débannir"
                                    : "Bannir",
                            ],
                            [
                                "action" => $account["accountIsSuspended"]
                                    ? "unsuspend"
                                    : "suspend",
                                "label" => $account["accountIsSuspended"]
                                    ? "Lever suspension"
                                    : "Suspendre",
                            ],
                            [
                                "action" => "delete",
                                "label" => "Supprimer",
                            ],
                        ];
                        ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $idAccount) ?></td>
                            <td><?= htmlspecialchars(
                                $account["accountUsername"],
                            ) ?></td>
                            <td>
                                <?php if ($account["accountIsAdmin"]): ?>
                                    Administrateur
                                <?php elseif ($account["accountIsModerator"]): ?>
                                    Modérateur
                                <?php else: ?>
                                    Utilisateur
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($account["accountIsBanned"]): ?>
                                    Banni
                                <?php elseif ($account["accountIsSuspended"]): ?>
                                    Suspendu
                                <?php else: ?>
                                    Actif
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isCurrentAccount): ?>
                                    Compte courant
                                <?php else: ?>
                                    <div class="admin-accounts__actions">
                                        <?php foreach ($actions as $accountAction): ?>
                                            <form
                                                class="admin-accounts__action"
                                                action="/admins/updateAccount"
                                                method="post"
                                                <?php if ($accountAction["action"] === "delete"): ?>
                                                    onsubmit="return confirm('Supprimer définitivement ce compte ?');"
                                                <?php endif; ?>
                                            >
                                                <input
                                                    type="hidden"
                                                    name="idAccount"
                                                    value="<?= htmlspecialchars(
                                                        (string) $idAccount,
                                                    ) ?>"
                                                />
                                                <button
                                                    type="submit"
                                                    name="action"
                                                    value="<?= htmlspecialchars(
                                                        $accountAction["action"],
                                                    ) ?>"
                                                    title="<?= htmlspecialchars(
                                                        $accountAction["label"],
                                                    ) ?>"
                                                ><?= htmlspecialchars(
                                                    $accountAction["label"],
                                                ) ?></button>
                                            </form>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

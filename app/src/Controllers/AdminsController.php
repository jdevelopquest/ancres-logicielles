<?php
declare(strict_types=1);

namespace App\Src\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\CoreUtils\Logger\Logger;
use App\CoreUtils\Session\SessionManager;
use App\Src\Models\AccountModel;
use Exception;

class AdminsController extends Controller
{
    use SessionManager;

    private const ACCOUNT_ACTIONS = [
        "grantAdmin" => [
            "method" => "grantAdminAccount",
            "success" => "Les droits administrateur ont été accordés.",
        ],
        "revokeAdmin" => [
            "method" => "revokeAdminAccount",
            "success" => "Les droits administrateur ont été retirés.",
        ],
        "grantModerator" => [
            "method" => "grantModeratorAccount",
            "success" => "Les droits modérateur ont été accordés.",
        ],
        "revokeModerator" => [
            "method" => "revokeModeratorAccount",
            "success" => "Les droits modérateur ont été retirés.",
        ],
        "ban" => [
            "method" => "banAccount",
            "success" => "Le compte a été banni.",
        ],
        "unban" => [
            "method" => "unbanAccount",
            "success" => "Le compte a été débanni.",
        ],
        "suspend" => [
            "method" => "suspendAccount",
            "success" => "Le compte a été suspendu.",
        ],
        "unsuspend" => [
            "method" => "cancelSuspendAccount",
            "success" => "La suspension du compte a été levée.",
        ],
        "delete" => [
            "method" => "deleteAccount",
            "success" => "Le compte a été supprimé.",
        ],
    ];

    private const ADMIN_ACCESS_REMOVING_ACTIONS = [
        "revokeAdmin",
        "ban",
        "suspend",
        "delete",
    ];

    /**
     * Displays the account administration page.
     *
     * @return Response
     */
    public function index(): Response
    {
        $notificationParams = $_SESSION["adminNotification"] ?? [];
        unset($_SESSION["adminNotification"]);

        try {
            $accounts = (new AccountModel())->getAllAccounts();
        } catch (Exception $exception) {
            $log = new Logger();
            $log->debug("Fail to get accounts for administration.", [
                "exception message" => $exception->getMessage(),
            ]);

            $errorsController = new ErrorsController(
                $this->request,
                $this->response,
            );
            return $errorsController->error503();
        }

        $this->setPageParam("title", "Ancres Logicielles : Administration");
        $this->setViewComponent(
            "notification",
            "layouts/notification",
            $notificationParams,
            "content",
        );
        $this->setViewComponent(
            "content",
            "admins/index",
            [
                "accounts" => $accounts,
                "currentAccountId" => $this->getUserId(),
            ],
            "page",
        );

        return $this->getHtmlResponse($this->renderHtmlPage());
    }

    /**
     * Applies an administrator-selected action to an account.
     *
     * @return Response
     */
    public function updateAccount(): Response
    {
        $idValue = $this->request->params["idAccount"] ?? "";
        $action = $this->request->params["action"] ?? null;
        $idAccount =
            is_string($idValue) && ctype_digit($idValue)
                ? (int) $idValue
                : 0;

        if (
            $idAccount < 1 ||
            !is_string($action) ||
            !isset(self::ACCOUNT_ACTIONS[$action])
        ) {
            $this->setAdminNotification(
                "error",
                "L'action demandée est invalide.",
            );
            return $this->redirectToIndex();
        }

        if ($idAccount === $this->getUserId()) {
            $this->setAdminNotification(
                "error",
                "Vous ne pouvez pas modifier votre propre compte depuis cette page.",
            );
            return $this->redirectToIndex();
        }

        $accountModel = new AccountModel();

        try {
            $accountStatus = $accountModel->getAccountStatus(
                (string) $idAccount,
            );

            if ($accountStatus === []) {
                $this->setAdminNotification(
                    "error",
                    "Ce compte n'existe pas.",
                );
                return $this->redirectToIndex();
            }

            $isActiveAdmin =
                (bool) $accountStatus["accountIsAdmin"] &&
                !(bool) $accountStatus["accountIsBanned"] &&
                !(bool) $accountStatus["accountIsSuspended"];

            if (
                $isActiveAdmin &&
                in_array($action, self::ADMIN_ACCESS_REMOVING_ACTIONS, true) &&
                $accountModel->countActiveAdminAccounts() <= 1
            ) {
                $this->setAdminNotification(
                    "error",
                    "Impossible de retirer l'accès au dernier administrateur actif.",
                );
                return $this->redirectToIndex();
            }

            $actionDetails = self::ACCOUNT_ACTIONS[$action];
            $success = $accountModel->{$actionDetails["method"]}($idAccount);

            $this->setAdminNotification(
                $success ? "success" : "error",
                $success
                    ? $actionDetails["success"]
                    : "L'opération n'a pas pu être effectuée.",
            );
        } catch (Exception $exception) {
            $log = new Logger();
            $log->debug("Fail to update an account.", [
                "id account" => $idAccount,
                "action" => $action,
                "exception message" => $exception->getMessage(),
            ]);

            $errorsController = new ErrorsController(
                $this->request,
                $this->response,
            );
            return $errorsController->error503();
        }

        return $this->redirectToIndex();
    }

    private function setAdminNotification(string $type, string $message): void
    {
        $_SESSION["adminNotification"] = [$type => [$message]];
    }

    private function redirectToIndex(): Response
    {
        return $this->response
            ->addHeader("Location: /admins/index")
            ->setCode(303);
    }
}

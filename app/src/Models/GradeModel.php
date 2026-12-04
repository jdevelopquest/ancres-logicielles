<?php
declare(strict_types=1);

namespace App\Src\Models;

use App\Core\Model;
use Exception;

/**
 *
 */
final class GradeModel extends Model
{
    /**
     * Casts or toggles a user's vote for a post.
     *
     * @param int $idPost
     * @param int $idAccount
     * @param string $vote
     * @return bool
     * @throws Exception
     */
    public function castVote(int $idPost, int $idAccount, string $vote): bool
    {
        if (!in_array($vote, ["up", "down"], true)) {
            return false;
        }

        $gradeUp = $vote === "up" ? 1 : 0;
        $gradeDown = $vote === "down" ? 1 : 0;
        $request = "INSERT INTO Grades(
                idPost,
                idAccount,
                gradeUp,
                gradeDown,
                gradeReported
            )
            VALUES (
                :idPost,
                :idAccount,
                :gradeUp,
                :gradeDown,
                0
            )
            ON DUPLICATE KEY UPDATE
                gradeUp = IF(gradeUp = VALUES(gradeUp), 0, VALUES(gradeUp)),
                gradeDown = IF(gradeDown = VALUES(gradeDown), 0, VALUES(gradeDown)),
                gradeReported = 0";

        return $this->db->execute($request, [
            ":idPost" => $idPost,
            ":idAccount" => $idAccount,
            ":gradeUp" => $gradeUp,
            ":gradeDown" => $gradeDown,
        ]);
    }

    /**
     * Retrieves vote totals and the current user's vote for a set of posts.
     *
     * @param int[] $idPosts
     * @param int $idAccount
     * @return array
     * @throws Exception
     */
    public function getVoteSummaries(array $idPosts, int $idAccount): array
    {
        $idPosts = array_values(
            array_unique(
                array_filter(
                    array_map(static fn($idPost): int => (int) $idPost, $idPosts),
                    static fn(int $idPost): bool => $idPost > 0,
                ),
            ),
        );

        if ($idPosts === []) {
            return [];
        }

        $placeholders = [];
        $params = [":idAccount" => $idAccount];
        foreach ($idPosts as $index => $idPost) {
            $placeholder = ":idPost" . $index;
            $placeholders[] = $placeholder;
            $params[$placeholder] = $idPost;
        }

        $request = "SELECT
                idPost,
                SUM(gradeUp) AS upVotes,
                SUM(gradeDown) AS downVotes,
                MAX(
                    CASE
                        WHEN idAccount = :idAccount THEN gradeUp - gradeDown
                        ELSE 0
                    END
                ) AS userVote
            FROM Grades
            WHERE idPost IN (" . implode(", ", $placeholders) . ")
            GROUP BY idPost";

        $summaries = [];
        foreach ($this->db->fetchAll($request, $params) as $summary) {
            $idPost = (int) $summary["idPost"];
            $summaries[$idPost] = [
                "upVotes" => (int) $summary["upVotes"],
                "downVotes" => (int) $summary["downVotes"],
                "userVote" => (int) $summary["userVote"],
            ];
        }

        return $summaries;
    }

    /**
     * @param int $idPost
     * @param int $idAccount
     * @return bool
     * @throws Exception
     */
    public function registerGrade(int $idPost, int $idAccount): bool
    {
        $request = "INSERT INTO Grades(idPost, idAccount)
            VALUES (:idPost, :idAccount)
            ON DUPLICATE KEY UPDATE idGrade = idGrade";
        $params = ["idPost" => $idPost, "idAccount" => $idAccount];
        return $this->db->execute($request, $params);
    }

    /**
     * @param int $idPost
     * @param int $idAccount
     * @return mixed
     * @throws Exception
     */
    public function getGrade(int $idPost, int $idAccount): mixed
    {
        $request =
            "SELECT * FROM Grades WHERE idPost = :idPost AND idAccount = :idAccount";
        $params = ["idPost" => $idPost, "idAccount" => $idAccount];
        return $this->db->fetch($request, $params);
    }

    /**
     * @param int $idGrade
     * @return bool
     * @throws Exception
     */
    public function upGrade(int $idGrade): bool
    {
        $request =
            "UPDATE Grades SET gradeUp = 1, gradeDown = 0, gradeReported = 0 WHERE idGrade = :idGrade";
        $params = ["idGrade" => $idGrade];
        return $this->db->execute($request, $params);
    }

    /**
     * @param int $idGrade
     * @return bool
     * @throws Exception
     */
    public function downGrade(int $idGrade): bool
    {
        $request =
            "UPDATE Grades SET gradeUp = 0, gradeDown = 1, gradeReported = 0 WHERE idGrade = :idGrade";
        $params = ["idGrade" => $idGrade];
        return $this->db->execute($request, $params);
    }

    /**
     * @param int $idGrade
     * @return bool
     * @throws Exception
     */
    public function reportGrade(int $idGrade): bool
    {
        $request =
            "UPDATE Grades SET gradeUp = 0, gradeDown = 0, gradeReported = 1 WHERE idGrade = :idGrade";
        $params = ["idGrade" => $idGrade];
        return $this->db->execute($request, $params);
    }
}

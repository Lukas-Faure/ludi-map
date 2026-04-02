<?php
require_once(__DIR__.'/dao.class.php');
require_once(__DIR__.'/gamemode.class.php');

abstract class User{
    // Attributes
    protected float $totalScore; // Score total de l'utilisateur
    protected int $level; // Niveau de l'utilisateur
    protected GameMode $gameMode; // Mode de jeu de l'utilisateur

    /**
     * Constructeur
     */
    public function __construct() {
        $this->totalScore = 0.0;
        $this->level = 0;
        $this->gameMode = new GameMode();
    }

    // Getters

    public abstract function getId();

    public function getTotalScore(): float {
        return $this->totalScore;
    }

    /**
     * Récupère le niveau de l'utilisateur en fonction de son score total.
     *
     * @return int Le niveau actuel de l'utilisateur.
     */
    public function getLevel(): int {
        $xp = 0;
        $level = 0;
        while ($this->getTotalScore() - $xp >= User::xpToNextLevel($level)) {
            $xp += User::xpToNextLevel($level);
            $level ++;
        }   
        $this->level = $level;
        return $this->level;
    }

    /**
     * Calcule le niveau d'un utilisateur en fonction de son score total.
     *
     * @param int $totalScore Le score total de l'utilisateur.
     * @return int Le niveau calculé de l'utilisateur.
     */
    public static function calculateLevel(int $totalScore): int {
        $xp = 0;
        $level = 0;
        while ($totalScore - $xp >= User::xpToNextLevel($level)) {
            $xp += User::xpToNextLevel($level);
            $level ++;
        }   
        return $level;
    }


    // Setters
    public function setScore(float $score): void {
        $this->totalScore = $score;
        $this->getLevel();
    }

    public function addScore(float $score): void {
        $this->totalScore += $score;
        $this->getLevel();
    }

    public function getGameMode(): GameMode{
        return $this->gameMode;
    }

    /**
     * Calcule l'expérience nécessaire pour atteindre le niveau suivant.
     *
     * @param int $level Le niveau actuel de l'utilisateur.
     * @return int L'expérience nécessaire pour atteindre le niveau suivant.
     */
    public static function xpToNextLevel($level) {
        return 500 * floor(10 * log10($level + 1) + 2);
    }
}

?>

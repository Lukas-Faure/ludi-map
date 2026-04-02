<?php

enum DifficultyPoint: int {
    case easy = 5;
    case normal = 10;
    case hard = 15;
    case maxPoint = 25;
    case minPoint = 1;
}

enum DifficultyTimer: int {
    case easy = 120;
    case normal = 60;
    case hard = 30;
    case maxTimer = 5*60 + 10; // PENSER A RAJOUTER +stepTimer en hardCode comme c'est fait ici (Merci d'avance !)
    case minTimer = 20;
    case stepTimer = 10;
}

enum DifficultyUnit: string {
    case timer = 'sec';
    case location = 'lieux';
}


enum DifficultyDetail: int {
    case easy = 2;
    case normal = 1;
    case hard = 0;
}

?>

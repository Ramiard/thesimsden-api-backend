<?php

namespace App\Enum;

enum GameType: string {
    case PC = "pc";
    case CONSOLE = "console";
    case SMARTPHONE = "smartphone";
}
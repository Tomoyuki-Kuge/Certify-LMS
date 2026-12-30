<?php

/** 質問掲示板の解決状態を定義する。 */

declare(strict_types=1);

namespace App\Enums;

enum QaThreadStatus: string
{
    case Open = 'unresolved';
    case Resolved = 'resolved';
}

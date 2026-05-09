<?php

namespace App;

enum TIcketStatus: int
{
    case Open = 0;
    case Closed = 1;
    case Attended = 2;
    case InAttention = 3;
    case NotSolved = 4;

}

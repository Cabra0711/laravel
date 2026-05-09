<?php

namespace App;

enum DeviceStatus: int
{
    case Available = 0;
    case Unavailable = 1;
}

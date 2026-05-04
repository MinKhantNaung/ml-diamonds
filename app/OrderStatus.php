<?php

namespace App;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case SUCCESS = 'success';
    case REJECTED = 'rejected';
}

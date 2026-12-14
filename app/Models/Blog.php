<?php

namespace App\Models;

/** @deprecated Use Post. Kept temporarily for legacy integrations. */
class Blog extends Post
{
    protected $table = 'posts';
}

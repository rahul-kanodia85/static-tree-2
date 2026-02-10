<?php

namespace App\Models;

use App\Services\Traits\HasUploads;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasUploads;

    /**
     * @var string
     */
    protected $table = 'bank_accounts';

    /**
     * @var string[]
     */
    protected $fillable = [
        'name_en',
        'name_ar',
        'icon',
        'account_number',
    ];

    /**
     * @var string[]
     */
    protected static $uploads = [
        'icon'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalDraft extends Model
{
    protected $table = 'proposal_drafts';

    protected $fillable = ['client', 'offer', 'price', 'sent'];

    protected $casts = ['price' => 'decimal:2', 'sent' => 'boolean'];
}

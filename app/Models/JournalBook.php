<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Concerns\HasUlids;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class JournalBook extends Model
    {
        use HasUlids, HasFactory;

        protected $fillable
            = [
                'journal_id',
                'name',
                'volume',
                'issue_id'
            ];

        public function issues()
        : BelongsTo
        {
            return $this->belongsTo(JournalIssue::class);
        }

        public function issues_years()
        : BelongsTo
        {
            return $this->belongsTo(JournalIssue::class,'issues_id','id');
        }
    }

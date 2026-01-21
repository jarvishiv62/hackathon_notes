<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OpenAI\Laravel\Facades\OpenAI;

class Note extends Model
{
    protected $fillable = ['title', 'content', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a summary of the note content using OpenAI
     * @return string
     */
    public function getSummaryAttribute()
    {
        try {
            $response = OpenAI::chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful assistant that summarizes text.'],
                    ['role' => 'user', 'content' => "Please summarize the following note in 2-3 sentences: \n\n" . $this->content]
                ],
                'max_tokens' => 150,
            ]);

            return $response->choices[0]->message->content;
        } catch (\Exception $e) {
            // Fallback to a simple truncation if API call fails
            return substr($this->content, 0, 100) . (strlen($this->content) > 100 ? '...' : '');
        }
    }
}

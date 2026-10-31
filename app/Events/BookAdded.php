<?php

namespace App\Events;

use App\Models\Book;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Menggunakan ShouldBroadcastNow agar langsung dikirim tanpa antrean (queue)
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookAdded implements ShouldBroadcastNow // Langsung broadcast ke Reverb tanpa nunggu queue:work
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $book;

    /**
     * Create a new event instance.
     */
    public function __construct(Book $book)
    {
        $this->book = $book;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('books-channel'),
        ];
    }

    /**
     * Perbaikan typo: broadcastAs (sebelumnya brodcastAs)
     */
    public function broadcastAs(): string 
    {
        return 'book.added';
    }

    /**
     * Data yang dikirimkan ke frontend
     */
    public function broadcastWith(): array 
    {
        return [
            'id'          => $this->book->id,
            'title'       => $this->book->title,
            'description' => $this->book->description,
            'status'      => $this->book->status,
            'cover_image' => $this->book->cover_image ? asset('storage/' . $this->book->cover_image) : null,
            'created_at'  => $this->book->created_at ? $this->book->created_at->diffForHumans() : null, // Perbaikan typo: diffForHumans
        ];
    }
}
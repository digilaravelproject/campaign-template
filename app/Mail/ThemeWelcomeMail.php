<?php

namespace App\Mail;

use App\Models\User;
use App\Support\ThemeRegistry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ThemeWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $themeMeta;

    public array $palette;

    public function __construct(
        public User $user,
        public string $themeSlug,
    ) {
        $themes = ThemeRegistry::themes();
        $this->themeMeta = $themes[$themeSlug] ?? [
            'slug' => $themeSlug,
            'name' => ucfirst($themeSlug),
            'live_url' => url('/'.$themeSlug),
        ];

        $this->palette = match ($themeSlug) {
            'veena-new' => [
                'bg' => '#fdf5f5',
                'header_bg' => 'linear-gradient(135deg, #18181b 0%, #7f1d1d 100%)',
                'accent' => '#c9252c',
                'accent_soft' => '#fee2e2',
                'card_border' => '#f3d4d6',
                'tagline' => 'Editorial Fashion & Style',
            ],
            'hyper' => [
                'bg' => '#eef4f0',
                'header_bg' => 'linear-gradient(135deg, #1c2925 0%, #2f4b42 100%)',
                'accent' => '#1c2925',
                'accent_soft' => '#dce8e1',
                'card_border' => '#cfded6',
                'tagline' => 'Scandinavian Living & Design',
            ],
            'precious' => [
                'bg' => '#f8f4ed',
                'header_bg' => 'linear-gradient(135deg, #3b2a14 0%, #75562c 100%)',
                'accent' => '#75562c',
                'accent_soft' => '#efe5d4',
                'card_border' => '#e6dac4',
                'tagline' => 'Fine Jewelry & Craftsmanship',
            ],
            default => [
                'bg' => '#f4f4f1',
                'header_bg' => 'linear-gradient(135deg, #15181a 0%, #374151 100%)',
                'accent' => '#15181a',
                'accent_soft' => '#e7e7e2',
                'card_border' => '#deded8',
                'tagline' => 'Minimalist Apparel & Essentials',
            ],
        };
    }

    public function envelope(): Envelope
    {
        $storeName = $this->themeMeta['name'] ?? 'Storefront';

        return new Envelope(
            subject: "Welcome to {$storeName}, {$this->user->name}!",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.theme-welcome',
        );
    }
}

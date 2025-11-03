<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\News;
use App\Models\FootballMatch;

class NewsDraftAlert extends Notification
{
    use Queueable;

    protected $item;   // Pode ser News ou FootballMatch
    protected $type;   // Tipo do conteúdo (news ou match)
    protected $author; // Usuário que realizou a ação

    public function __construct($item)
    {
        $this->author = auth()->user();
        $this->item = $item;
        $this->type = $item instanceof News ? 'news' : ($item instanceof FootballMatch ? 'match' : 'unknown');
    }

    // Canal de entrega
    public function via($notifiable)
    {
        return ['database'];
    }

    // Dados que serão salvos no banco
    public function toDatabase($notifiable)
    {
        if ($this->type === 'news') {
            return [
                'id' => $this->item->id,
                'type' => 'news',
                'title' => $this->item->title,
                'user_id' => $this->item->user_id ?? 'Desconhecido',
                'message' => "O '<b>{$this->author->name}</b>' colocou a notícia '<b>{$this->item->title}</b>' em rascunho.",
            ];
        }

        if ($this->type === 'match') {
            return [
                'id' => $this->item->id,
                'type' => 'match',
                'title' => $this->item->home_team . ' vs ' . $this->item->away_team,
                'season' => $this->item->season ?? null,
                'user_id' => $this->item->user_id ?? 'Desconhecido',
                'message' => "O '<b>{$this->author->name}</b>' colocou o jogo '<b>{$this->item->home_team}</b> vs <b>{$this->item->away_team}</b> em rascunho.",
            ];
        }

        return [
            'type' => 'unknown',
            'message' => 'Um item desconhecido está em Rascunho.',
        ];
    }
}

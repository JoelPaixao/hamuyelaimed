<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\User;

class dashController extends Controller
{
    //
    public function management()
    {
        $publicNews = count(News::where('status', 'publicado')->get());//número de noticias publicadas
        $filedNews = count(News::where('status', 'arquivado')->get());//número de notícias arquivadas
        $draftNews = count(News::where('status', 'rascunho')->get());//número de notícias em rascunho
        $premiumNews = count(News::where('detach', 'premium')->get());//número de notícias premium

        $qtdNews = count(News::all());//número total de notícias

        $publicNewsPrecent = number_format((100 * $publicNews)/$qtdNews,1);//porcentagem de notícias publicadas
        $filedNewsPrecent = number_format((100 * $filedNews)/$qtdNews,1);//porcentagem de notícias arquivadas
        $draftNewsPrecent = number_format((100 * $draftNews)/$qtdNews,1);//porcentagem de notícias em rascunho
        $premiumNewsPrecent = number_format((100 * $premiumNews)/$qtdNews,1);//porcentagem de notícias premium

        $users = User::paginate(5);//bucando ustilizadores

        //número de notícias por categoria
        $economicNews = count( News::whereHas('category', function ($query) {
            $query->where('name', ['Política', 'Políticas']);
        })->orderByDesc('id')->get());

        $economicNewsPercent = number_format((100 * $economicNews)/$qtdNews,1);//porcentagem de notícias econômicas
        $politicsNews = count(News::whereHas('category', function ($query) {
            $query->where('name', 'Política');
        })->get());

        $politicsNewsPercent = number_format((100 * $politicsNews)/$qtdNews,1);//porcentagem de notícias políticas
        $cultureNews = count(News::whereHas('category', function ($query) {
            $query->where('name', 'Cultura');
        })->get());

        $cultureNewsPercent = number_format((100 * $cultureNews)/$qtdNews,1);//porcentagem de notícias culturais
        $technologyNews = count(News::whereHas('category', function ($query) {
            $query->where('name', 'Tecnologia');
        })->get());

        $technologyNewsPercent = number_format((100 * $technologyNews)/$qtdNews,1);//porcentagem de notícias tecnológicas
        $socialNews = count(News::whereHas('category', function ($query) {
            $query->where('name', 'Sociedade');
        })->get());

        $socialNewsPercent = number_format((100 * $socialNews)/$qtdNews,1);//porcentagem de notícias sociais
        //fim número de notícias por categoria

        /* Alerts */
        $admin = Auth::user();
       $notifications = auth()->user()->notifications()->latest()->get();

        // Adiciona o usuário autor de cada notificação
        $notifications->each(function ($notif) {
            if (isset($notif->data['user_id'])) {
                $notif->user = User::find($notif->data['user_id']);
            } else {
             $notif->user = null;
            }
        });          // todas
        $unreadNotifications = $admin->unreadNotifications; // não lidas
        $unreadCount = auth()->user()->unreadNotifications->count();



        return view('_admin.dashboard.crm.index',compact(
            'qtdNews',
            'publicNews',
            'publicNewsPrecent',
            'filedNews',
            'filedNewsPrecent',
            'draftNews',
            'premiumNews',
            'draftNewsPrecent',
            'premiumNewsPrecent',
            'economicNews',
            'economicNewsPercent',
            'politicsNews',
            'politicsNewsPercent',
            'cultureNews',
            'cultureNewsPercent',
            'technologyNews',
            'technologyNewsPercent',
            'socialNews',
            'socialNewsPercent',
            'users',
            'notifications',
            'unreadNotifications',
            'unreadCount'
        ));
    }
}
